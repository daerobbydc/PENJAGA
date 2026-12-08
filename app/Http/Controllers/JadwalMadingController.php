<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\PeriodeAkademik;
use App\Models\Prodi;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JadwalMadingController extends Controller
{
    /**
     * Display printable A4 Landscape weekly class schedules for campus bulletin boards (Mading).
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $prodis = Prodi::orderBy('id')->get();

        // Determine active prodi filter
        $activeProdiId = $request->input('prodi_id', 'all');
        if ($user && $user->isAdminProdi() && $user->prodi_id) {
            $activeProdiId = (string) $user->prodi_id;
        }

        $activeSemester = $request->input('semester', 'all');
        $activeKelas = $request->input('kelas', 'all');
        $activeSistem = $request->input('sistem_kuliah', 'all');

        // Active Academic Period
        $periode = PeriodeAkademik::active()->first();
        if (! $periode) {
            $periode = PeriodeAkademik::orderByDesc('id')->first();
        }

        $periodeInfo = [
            'nama' => $periode?->nama ?? 'Tahun Akademik 2025/2026',
            'tahun_ajaran' => $periode?->tahun_ajaran ?? '2025/2026',
            'semester' => $periode?->semester ?? 'Genap',
        ];

        // Standard Days
        $days = [
            1 => 'SENIN',
            2 => 'SELASA',
            3 => 'RABU',
            4 => 'KAMIS',
            5 => "JUM'AT",
            6 => 'SABTU',
        ];

        // Master Time Slots
        $timeSlots = TimeSlot::where('is_active', true)->orderBy('urutan')->get();
        if ($timeSlots->isEmpty()) {
            // Fallback to standard 5 sessions if table is empty
            $timeSlots = collect([
                (object) ['nama' => 'Sesi 1', 'jam_mulai' => '08:00', 'jam_selesai' => '09:40', 'urutan' => 1],
                (object) ['nama' => 'Sesi 2', 'jam_mulai' => '09:50', 'jam_selesai' => '11:30', 'urutan' => 2],
                (object) ['nama' => 'Sesi 3', 'jam_mulai' => '13:00', 'jam_selesai' => '14:40', 'urutan' => 3],
                (object) ['nama' => 'Sesi 4', 'jam_mulai' => '14:50', 'jam_selesai' => '16:30', 'urutan' => 4],
                (object) ['nama' => 'Sesi 5', 'jam_mulai' => '16:40', 'jam_selesai' => '18:20', 'urutan' => 5],
                (object) ['nama' => 'Sesi 6', 'jam_mulai' => '18:30', 'jam_selesai' => '20:10', 'urutan' => 6],
            ]);
        }

        // Query active schedules
        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->orderBy('hari')
            ->orderBy('jam_mulai');

        if ($activeProdiId !== 'all') {
            $query->where('prodi_id', (int) $activeProdiId);
        }

        $allJadwals = $query->get();

        // Group schedules by Prodi -> Kelas/Rombel
        $classSheets = [];
        $uniqueClasses = [];
        $uniqueSemesters = [];

        // Build list of distinct class sheets
        foreach ($allJadwals as $j) {
            $prodi = $j->prodi;
            $namaKelas = trim((string) ($j->nama_kelas ?: 'Umum'));
            $semester = $j->mataKuliah?->semester ?? 1;

            if ($namaKelas !== '') {
                $uniqueClasses[$namaKelas] = $namaKelas;
            }
            $uniqueSemesters[$semester] = $semester;

            // Determine accurate sistem kuliah (1: Reguler (Pagi), 2: Reguler Sore, 3: Hybrid)
            $rawSistem = (int) $j->sistem_kuliah;
            if (str_starts_with($namaKelas, 'R2-')) {
                $sistemId = 2;
            } elseif (str_starts_with($namaKelas, 'R3-')) {
                $sistemId = 3;
            } elseif (str_starts_with($namaKelas, 'R1-')) {
                $sistemId = 1;
            } else {
                $sistemId = $rawSistem ?: 1;
            }

            // Apply filters for display
            if ($activeSistem !== 'all' && (int) $activeSistem !== $sistemId) {
                continue;
            }
            if ($activeSemester !== 'all' && (int) $activeSemester !== (int) $semester) {
                continue;
            }
            if ($activeKelas !== 'all' && strcasecmp($activeKelas, $namaKelas) !== 0) {
                continue;
            }

            $sistemLabel = match ($sistemId) {
                1 => 'Reguler (Pagi)',
                2 => 'Reguler Sore',
                3 => 'Hybrid',
                default => 'Reguler',
            };

            $jenjang = trim((string) ($prodi?->jenjang ?? ''));
            $prodiNama = trim((string) ($prodi?->nama ?? 'Semua Program Studi'));
            $prodiNamaFull = $jenjang ? "{$jenjang} {$prodiNama}" : $prodiNama;

            $sheetKey = ($j->prodi_id ?: '0').'_'.$namaKelas.'_'.$semester.'_'.$sistemId;

            if (! isset($classSheets[$sheetKey])) {
                $classSheets[$sheetKey] = [
                    'key' => $sheetKey,
                    'prodi_id' => $j->prodi_id,
                    'prodi_nama' => $prodiNama,
                    'prodi_jenjang' => $jenjang,
                    'prodi_nama_full' => $prodiNamaFull,
                    'prodi_kode' => $prodi?->kode ?? '-',
                    'nama_kelas' => $namaKelas,
                    'semester' => $semester,
                    'sistem_kuliah_id' => $sistemId,
                    'sistem_kuliah' => $sistemLabel,
                    'jadwals' => [],
                    'total_sks' => 0,
                    'courses' => [],
                ];
            }

            $sksTotal = $j->mataKuliah?->sks_total ?? 2;
            $sksTeori = $j->mataKuliah?->sks_teori ?? 0;
            $sksPrak = $j->mataKuliah?->sks_prak ?? 0;

            $item = [
                'id' => $j->id,
                'hari' => (int) $j->hari,
                'jam_mulai' => $j->jam_mulai ? substr($j->jam_mulai, 0, 5) : '08:00',
                'jam_selesai' => $j->jam_selesai ? substr($j->jam_selesai, 0, 5) : '09:40',
                'waktu_display' => ($j->jam_mulai ? substr($j->jam_mulai, 0, 5) : '08:00').' - '.($j->jam_selesai ? substr($j->jam_selesai, 0, 5) : '09:40'),
                'kode_mk' => $j->mataKuliah?->kode_mk ?? 'MK-'.$j->id,
                'nama_mk' => $j->mataKuliah?->nama_mk ?? $j->raw_mk ?? 'Mata Kuliah',
                'sks_total' => $sksTotal,
                'sks_teori' => $sksTeori,
                'sks_prak' => $sksPrak,
                'sks_display' => "{$sksTotal} SKS".($sksTeori || $sksPrak ? " ({$sksTeori}T/{$sksPrak}P)" : ''),
                'dosen_nama' => $j->dosen?->nama ?? $j->raw_dosen ?? 'Dosen Pengampu',
                'ruangan_nama' => $j->ruangan?->nama ?? $j->raw_ruang ?? 'Ruang Kuliah',
                'ruangan_kode' => $j->ruangan?->kode_siakad ?? '-',
                'nama_kelas' => $namaKelas,
                'is_joint_class' => (bool) $j->is_joint_class,
                'sistem_kuliah' => $sistemId,
            ];

            $classSheets[$sheetKey]['jadwals'][] = $item;
            $classSheets[$sheetKey]['total_sks'] += $sksTotal;

            $mkId = $j->mata_kuliah_id ?: $j->id;
            if (! isset($classSheets[$sheetKey]['courses'][$mkId])) {
                $classSheets[$sheetKey]['courses'][$mkId] = $item;
            }
        }

        // Sort sheets by Prodi, Sistem, Semester, and Kelas
        usort($classSheets, function ($a, $b) {
            if ($a['prodi_id'] !== $b['prodi_id']) {
                return $a['prodi_id'] <=> $b['prodi_id'];
            }
            if ($a['sistem_kuliah_id'] !== $b['sistem_kuliah_id']) {
                return $a['sistem_kuliah_id'] <=> $b['sistem_kuliah_id'];
            }
            if ($a['semester'] !== $b['semester']) {
                return $a['semester'] <=> $b['semester'];
            }

            return strnatcasecmp($a['nama_kelas'], $b['nama_kelas']);
        });

        // Convert courses associative arrays to indexed
        foreach ($classSheets as &$sheet) {
            $sheet['courses'] = array_values($sheet['courses']);
        }
        unset($sheet);

        ksort($uniqueSemesters);
        natcasesort($uniqueClasses);

        return Inertia::render('JadwalMading/Index', [
            'prodis' => $prodis,
            'activeProdiId' => (string) $activeProdiId,
            'activeSistem' => (string) $activeSistem,
            'activeSemester' => (string) $activeSemester,
            'activeKelas' => (string) $activeKelas,
            'periodeInfo' => $periodeInfo,
            'days' => $days,
            'timeSlots' => $timeSlots->values(),
            'classSheets' => array_values($classSheets),
            'uniqueSemesters' => array_values($uniqueSemesters),
            'uniqueClasses' => array_values($uniqueClasses),
        ]);
    }
}
