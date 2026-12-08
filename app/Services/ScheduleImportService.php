<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\DosenAlias;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\MkSynonym;
use App\Models\Prodi;
use App\Models\Ruangan;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class ScheduleImportService
{
    protected array $dosenCache = [];

    protected array $ruanganCache = [];

    protected array $mkCache = [];

    protected array $synonymCache = [];

    protected array $aliasCache = [];

    public function __construct()
    {
        $this->loadCaches();
    }

    protected function loadCaches(): void
    {
        $this->dosenCache = Dosen::all()->keyBy('id')->all();
        $this->ruanganCache = Ruangan::all()->keyBy('kode_siakad')->all();
        $this->aliasCache = DosenAlias::all()->keyBy('clean_alias')->all();
    }

    /**
     * Import schedules from Excel file for given prodi or all prodis
     */
    public function importFromFile(string $filePath, ?string $targetProdiKode = null): array
    {
        if (! file_exists($filePath)) {
            throw new \Exception("File jadwal tidak ditemukan di: {$filePath}");
        }

        $reader = new Xlsx;
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);

        $prodisToProcess = $targetProdiKode
            ? Prodi::where('kode', strtoupper($targetProdiKode))->get()
            : Prodi::all();

        $results = [];

        foreach ($prodisToProcess as $prodi) {
            $sheetName = $prodi->kode;
            $sheet = $spreadsheet->getSheetByName($sheetName);
            if (! $sheet) {
                continue;
            }

            // Clear existing schedules for this prodi before re-importing
            Jadwal::where('prodi_id', $prodi->id)->delete();

            $rows = $sheet->toArray();
            $curSem = '';
            $curKls = '';
            $curCap = 20;
            $curHari = '';
            $curKurikulum = null;  // tracks current kurikulum block (e.g. "2020", "2022")
            $importedCount = 0;

            // Load MK and synonyms for this specific prodi
            $prodiMks = MataKuliah::where('prodi_id', $prodi->id)->get();
            $prodiSynonyms = MkSynonym::where('prodi_id', $prodi->id)->get();

            // Check if this prodi has multiple kurikulum in master data
            $hasMultiKurikulum = $prodiMks->pluck('kurikulum')->filter()->unique()->count() > 1;

            foreach ($rows as $index => $r) {
                $col0 = trim((string) ($r[0] ?? ''));

                if ($col0 === 'Semester') {
                    $curSem = trim((string) ($r[1] ?? ''));
                }
                if ($col0 === 'Kelas') {
                    $curKls = trim((string) ($r[1] ?? ''));
                    // Scan row for capacity number
                    for ($c = 2; $c < count($r); $c++) {
                        $num = (int) ($r[$c] ?? 0);
                        if ($num >= 5 && $num <= 100) {
                            $curCap = $num;
                            break;
                        }
                    }
                }

                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', "Jum'at", 'Sabtu', 'Minggu'];
                foreach ($days as $day) {
                    if (str_starts_with($col0, $day)) {
                        $curHari = $col0;
                        break;
                    }
                }

                // Ignore header / subheader rows
                if (in_array($col0, ['Semester', 'Kelas', 'Jurusan', 'NO', 'WAKTU', 'HARI'])) {
                    continue;
                }

                // Detect kurikulum block header: "Kurikulum 2020", "Kurikulum 2022", etc.
                if (str_starts_with(mb_strtolower($col0), 'kurikulum')) {
                    // Extract year/identifier: "Kurikulum 2022" → "2022"
                    preg_match('/\b(\d{4})\b/', $col0, $kurikulumMatch);
                    $curKurikulum = $kurikulumMatch[1] ?? trim(str_ireplace('kurikulum', '', $col0)) ?: null;

                    continue;
                }

                // Stop at footer recap table (e.g. MRI "DOSEN LB")
                $rowText = implode(' ', array_filter(array_map('strval', $r)));
                if (str_contains($rowText, 'DOSEN LB')) {
                    break;
                }

                // Extract fields based on prodi column structure
                $waktu = '';
                $mkRaw = '';
                $dosenRaw = '';
                $ruangRaw = '';
                $directCode = '';

                // Extract fields based on uniform schedule column structure
                $waktu = trim((string) ($r[1] ?? ''));
                $mkRaw = trim((string) ($r[2] ?? ''));
                $dosenRaw = trim((string) ($r[6] ?? ''));
                $ruangRaw = trim((string) ($r[7] ?? ''));

                // Check if any cell in the row mentions "gabung" (joint class)
                $gabungNote = '';
                foreach ($r as $cellVal) {
                    $cellStr = trim((string) $cellVal);
                    if (str_contains(mb_strtolower($cellStr), 'gabung')) {
                        $gabungNote = $cellStr;
                        break;
                    }
                }
                if ($gabungNote && ! str_contains(mb_strtolower($ruangRaw), 'gabung')) {
                    $ruangRaw = $ruangRaw ? "{$ruangRaw} ({$gabungNote})" : $gabungNote;
                }

                // Filter invalid MK names (headers, totals, empty)
                $ignoredMk = ['MATA KULIAH', 'Teori', 'Praktikum', 'jumlah', 'Jumlah SKS', 'TOTAL SKS', 'Total SKS', 'WAKTU', 'HARI'];
                if (empty($mkRaw) || is_numeric($mkRaw) || in_array($mkRaw, $ignoredMk)) {
                    continue;
                }
                if (str_starts_with(mb_strtolower($mkRaw), 'kurikulum') || str_contains(mb_strtolower($mkRaw), 'kurikulum lama')) {
                    continue;
                }

                // 1. Resolve Mata Kuliah — kurikulum-aware
                $targetMk = $this->resolveMataKuliah($mkRaw, $directCode, $prodiMks, $prodiSynonyms, $curKurikulum, $hasMultiKurikulum);

                // 2. Resolve Dosen
                $targetDosen = $this->resolveDosen($dosenRaw);

                // 3. Resolve Ruangan
                $targetRuang = $this->resolveRuangan($ruangRaw);

                // 4. Resolve Time Slot & Hari
                $timeSlot = TextHelper::parseTimeSlot($waktu);
                $hariNum = TextHelper::getHariNumber($curHari);

                // 5. System & Class identity
                $sistemKuliah = 1;
                $klsLow = mb_strtolower($curKls);
                if (str_contains($klsLow, 'malam') || str_contains($klsLow, 'sore')) {
                    $sistemKuliah = 2;
                } elseif (str_contains($klsLow, 'hybrid')) {
                    $sistemKuliah = 3;
                }

                $semMatch = [];
                preg_match('/(\d+)/', $curSem, $semMatch);
                $semNum = $semMatch[1] ?? '1';

                $subClass = 'A';
                if (str_contains($curSem, 'A') || str_contains($curKls, 'A')) {
                    $subClass = 'A';
                } elseif (str_contains($curSem, 'B') || str_contains($curKls, 'B')) {
                    $subClass = 'B';
                }
                $prefix = ($sistemKuliah === 2) ? 'R2' : (($sistemKuliah === 3) ? 'R3' : 'R1');
                $classSuffix = ($subClass === 'B') ? 'B' : 'A';
                $namaKelas = "{$prefix}-{$semNum}{$classSuffix}";
                $idKelasMhs = ($sistemKuliah === 2)
                    ? ($classSuffix === 'B' ? 'BS' : 'AS')
                    : ($classSuffix === 'B' ? 'BP' : 'AP');

                $isComplete = ($targetMk !== null && $targetDosen !== null && $targetRuang !== null && $timeSlot['start'] !== '' && $timeSlot['end'] !== '');

                Jadwal::create([
                    'prodi_id' => $prodi->id,
                    'mata_kuliah_id' => $targetMk?->id,
                    'dosen_id' => $targetDosen?->id,
                    'ruangan_id' => $targetRuang?->id,
                    'hari' => $hariNum,
                    'jam_mulai' => $timeSlot['start'],
                    'jam_selesai' => $timeSlot['end'],
                    'nama_kelas' => $namaKelas,
                    'id_kelas_mhs' => $idKelasMhs,
                    'sebaran_kelas' => $idKelasMhs,
                    'sistem_kuliah' => $sistemKuliah,
                    'kapasitas' => $curCap,
                    'kurikulum' => $curKurikulum ?: $targetMk?->kurikulum,
                    'raw_mk' => $mkRaw,
                    'raw_dosen' => $dosenRaw,
                    'raw_ruang' => $ruangRaw,
                    'raw_waktu' => $waktu,
                    'is_complete' => $isComplete,
                    'has_conflict' => false,
                ]);

                $importedCount++;
            }

            $results[$sheetName] = $importedCount;
        }

        // Run conflict detector across newly imported schedules
        app(ConflictDetectorService::class)->detectAll();

        return $results;
    }

    /**
     * Resolve MataKuliah with kurikulum-awareness.
     * If prodi has multiple kurikulum, first try matching within the current kurikulum block.
     * Falls back to cross-kurikulum search so nothing gets lost.
     */
    protected function resolveMataKuliah(
        string $rawMk,
        string $directCode,
        $prodiMks,
        $prodiSynonyms,
        ?string $curKurikulum = null,
        bool $hasMultiKurikulum = false
    ): ?MataKuliah {
        if ($directCode !== '') {
            $found = $prodiMks->firstWhere('kode_mk', $directCode);
            if ($found) {
                return $found;
            }
        }

        $clean = TextHelper::clean($rawMk);

        // When prodi has multiple kurikulum and we know which one we're in,
        // try kurikulum-scoped match first to avoid wrong cross-kurikulum matches.
        if ($hasMultiKurikulum && $curKurikulum !== null) {
            $scopedMks = $prodiMks->filter(fn ($m) => $m->kurikulum === $curKurikulum);

            $found = $scopedMks->firstWhere('clean_nama', $clean);
            if ($found) {
                return $found;
            }

            $found = $scopedMks->first(fn ($m) => str_contains($m->clean_nama, $clean) || str_contains($clean, $m->clean_nama)
            );
            if ($found) {
                return $found;
            }
        }

        // 1. Direct clean match (full pool fallback or single-kurikulum prodi)
        $found = $prodiMks->firstWhere('clean_nama', $clean);
        if ($found) {
            return $found;
        }

        // 2. Substring match
        $found = $prodiMks->first(function ($m) use ($clean) {
            return str_contains($m->clean_nama, $clean) || str_contains($clean, $m->clean_nama);
        });
        if ($found) {
            return $found;
        }

        // 3. Synonym check from DB
        $synonym = $prodiSynonyms->firstWhere('clean_name', $clean);
        if ($synonym && $synonym->target_mk_id) {
            return $prodiMks->firstWhere('id', $synonym->target_mk_id);
        }

        // Partial match against synonyms
        $synonym = $prodiSynonyms->first(function ($s) use ($clean) {
            return str_contains($clean, $s->clean_name) || str_contains($s->clean_name, $clean);
        });
        if ($synonym && $synonym->target_mk_id) {
            return $prodiMks->firstWhere('id', $synonym->target_mk_id);
        }

        return null;
    }

    protected function resolveDosen(string $rawDosen): ?Dosen
    {
        if (trim($rawDosen) === '') {
            return null;
        }
        $clean = TextHelper::clean($rawDosen);
        if ($clean === '') {
            return null;
        }

        // 1. Alias lookup
        if (isset($this->aliasCache[$clean])) {
            $alias = $this->aliasCache[$clean];

            return $this->dosenCache[$alias->target_dosen_id] ?? null;
        }

        foreach ($this->aliasCache as $aliasClean => $aliasObj) {
            if (str_contains($clean, $aliasClean)) {
                return $this->dosenCache[$aliasObj->target_dosen_id] ?? null;
            }
        }

        // 2. Direct clean match
        foreach ($this->dosenCache as $dosen) {
            if ($dosen->clean_nama === $clean || str_contains($dosen->clean_nama, $clean) || str_contains($clean, $dosen->clean_nama)) {
                return $dosen;
            }
        }

        // 3. Word token matching
        $words = array_filter(preg_split('/[\s,\.]+/', mb_strtolower($rawDosen)), fn ($w) => strlen($w) > 2);
        foreach ($words as $w) {
            $cleanW = TextHelper::clean($w);
            if ($cleanW === '') {
                continue;
            }
            foreach ($this->dosenCache as $dosen) {
                if (str_contains($dosen->clean_nama, $cleanW)) {
                    return $dosen;
                }
            }
        }

        return null;
    }

    protected function resolveRuangan(string $rawRuang): ?Ruangan
    {
        if (trim($rawRuang) === '') {
            return null;
        }
        $clean = preg_replace('/[^a-z0-9]/', '', mb_strtolower($rawRuang));

        $map = [
            'baja10' => '10', 'baja1' => '1', 'baja2' => '2', 'baja3' => '3',
            'baja4' => '4', 'baja5' => '5', 'baja6' => '6', 'baja7' => '7',
            'baja8' => '8', 'baja9' => '9', 'lab' => '11', 'online' => '13',
            'daring' => '13', 'workshop' => '14', 'gabung' => '20',
        ];

        foreach ($map as $key => $kodeSiakad) {
            if (str_contains($clean, $key)) {
                return $this->ruanganCache[$kodeSiakad] ?? null;
            }
        }

        return null;
    }
}
