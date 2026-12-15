<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\PengawasUjian;
use App\Models\PeriodeAkademik;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengawasUjianController extends Controller
{
    private const DAY_NAMES = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => "Jum'at",
        6 => 'Sabtu',
    ];

    /**
     * Public standalone form for invigilators to self-report exam attendance (no login required).
     */
    public function publicForm(Request $request): Response
    {
        $prodis = Prodi::orderBy('id')->get();
        $dosens = Dosen::orderBy('nama')->get(['id', 'nama', 'nip']);
        $periode = PeriodeAkademik::active()->first() ?? PeriodeAkademik::orderByDesc('id')->first();

        $jenisUjian = strtoupper($request->input('jenis_ujian', 'UTS'));
        if (! in_array($jenisUjian, ['UTS', 'UAS'], true)) {
            $jenisUjian = 'UTS';
        }

        $jadwals = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->orderBy('prodi_id')
            ->get();

        $records = PengawasUjian::with(['pengawas1Dosen', 'pengawas2Dosen'])
            ->where('jenis_ujian', $jenisUjian)
            ->get()
            ->keyBy('jadwal_id');

        $sessions = $jadwals->map(function (Jadwal $j) use ($records) {
            $rec = $records->get($j->id);

            return [
                'jadwal_id' => $j->id,
                'prodi_id' => $j->prodi_id,
                'prodi_kode' => $j->prodi?->kode ?? '-',
                'prodi_nama' => $j->prodi?->nama ?? '-',
                'mata_kuliah' => $j->mataKuliah?->nama_mk ?: ($j->raw_mk ?: '-'),
                'nama_kelas' => trim((string) ($j->nama_kelas ?: '-')),
                'semester' => (int) ($j->mataKuliah?->semester ?? 1),
                'hari' => (int) $j->hari,
                'hari_nama' => self::DAY_NAMES[(int) $j->hari] ?? '-',
                'jam_mulai' => $j->jam_mulai ? substr($j->jam_mulai, 0, 5) : '-',
                'jam_selesai' => $j->jam_selesai ? substr($j->jam_selesai, 0, 5) : '-',
                'ruangan' => $j->ruangan?->nama ?: ($j->raw_ruang ?: '-'),
                'dosen_pengampu_id' => $j->dosen_id,
                'dosen_pengampu' => $j->dosen?->nama ?: ($j->raw_dosen ?: '-'),
                'kapasitas' => (int) ($j->kapasitas ?? 0),
                'is_joint_class' => (bool) $j->is_joint_class,
                'joint_class_info' => $j->joint_class_info ?? [],
                'is_recorded' => $rec !== null,
                'recorded_p1' => $rec ? ($rec->pengawas1Dosen?->nama ?: $rec->pengawas_1_nama) : null,
                'recorded_jumlah_peserta' => $rec?->jumlah_peserta,
                'recorded_tanggal_ujian' => $rec?->tanggal_ujian?->format('Y-m-d'),
                'recorded_catatan' => $rec?->catatan,
            ];
        })->values();

        return Inertia::render('PengawasUjian/PublicForm', [
            'sessions' => $sessions,
            'prodis' => $prodis,
            'dosens' => $dosens,
            'jenisUjian' => $jenisUjian,
            'isLockedJenis' => $request->filled('jenis_ujian'),
            'initialJadwalId' => $request->filled('jadwal_id') ? (int) $request->input('jadwal_id') : null,
            'activePeriode' => $periode?->nama ?? '2026/2027 Ganjil',
        ]);
    }

    /**
     * Store invigilator attendance submitted from the public form.
     */
    public function publicStore(Request $request): RedirectResponse
    {
        $record = $this->savePengawasRecord($request, requireJumlahPeserta: true, defaultTanggalToday: true);

        $pesertaText = $record->jumlah_peserta !== null
            ? " ({$record->jumlah_peserta} peserta hadir)"
            : '';

        return back()->with('success', "Terima kasih, kehadiran mengawas ({$record->pengawas_1_nama}){$pesertaText} berhasil dicatat!");
    }

    /**
     * Display exam invigilator recording & honorarium recap page (UTS & UAS).
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $prodis = Prodi::orderBy('id')->get();
        $dosens = Dosen::orderBy('nama')->get(['id', 'nama', 'nip']);

        $jenisUjian = strtoupper($request->input('jenis_ujian', 'UTS'));
        if (! in_array($jenisUjian, ['UTS', 'UAS'], true)) {
            $jenisUjian = 'UTS';
        }

        $activeProdiId = $request->input('prodi_id', 'all');
        if ($user && $user->isAdminProdi() && $user->prodi_id) {
            $activeProdiId = (string) $user->prodi_id;
        }

        $periode = PeriodeAkademik::active()->first() ?? PeriodeAkademik::orderByDesc('id')->first();

        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->orderBy('prodi_id');

        if ($activeProdiId !== 'all') {
            $query->where('prodi_id', (int) $activeProdiId);
        }

        $jadwals = $query->get();

        $records = PengawasUjian::with(['pengawas1Dosen', 'pengawas2Dosen'])
            ->where('jenis_ujian', $jenisUjian)
            ->whereIn('jadwal_id', $jadwals->pluck('id'))
            ->get()
            ->keyBy('jadwal_id');

        $sessions = $jadwals->map(function (Jadwal $j) use ($records) {
            $rec = $records->get($j->id);
            $dosenPengampu = $j->dosen?->nama ?: ($j->raw_dosen ?: '-');

            return [
                'jadwal_id' => $j->id,
                'prodi_id' => $j->prodi_id,
                'prodi_kode' => $j->prodi?->kode ?? '-',
                'prodi_nama' => $j->prodi?->nama ?? '-',
                'mata_kuliah' => $j->mataKuliah?->nama_mk ?: ($j->raw_mk ?: '-'),
                'kode_mk' => $j->mataKuliah?->kode_mk ?? '-',
                'semester' => (int) ($j->mataKuliah?->semester ?? 1),
                'nama_kelas' => trim((string) ($j->nama_kelas ?: '-')),
                'hari' => (int) $j->hari,
                'hari_nama' => self::DAY_NAMES[(int) $j->hari] ?? '-',
                'jam_mulai' => $j->jam_mulai ? substr($j->jam_mulai, 0, 5) : '-',
                'jam_selesai' => $j->jam_selesai ? substr($j->jam_selesai, 0, 5) : '-',
                'ruangan' => $j->ruangan?->nama ?: ($j->raw_ruang ?: '-'),
                'dosen_pengampu_id' => $j->dosen_id,
                'dosen_pengampu' => $dosenPengampu,
                'kapasitas' => (int) ($j->kapasitas ?? 0),
                'is_joint_class' => (bool) $j->is_joint_class,
                'joint_class_info' => $j->joint_class_info ?? [],
                'is_recorded' => $rec !== null,
                'record' => $rec ? [
                    'id' => $rec->id,
                    'tanggal_ujian' => $rec->tanggal_ujian?->format('Y-m-d'),
                    'jumlah_peserta' => $rec->jumlah_peserta,
                    'pengawas_1_dosen_id' => $rec->pengawas_1_dosen_id,
                    'pengawas_1_nama' => $rec->pengawas1Dosen?->nama ?: $rec->pengawas_1_nama,
                    'pengawas_1_status' => $rec->pengawas_1_status,
                    'pengawas_2_dosen_id' => $rec->pengawas_2_dosen_id,
                    'pengawas_2_nama' => $rec->pengawas2Dosen?->nama ?: $rec->pengawas_2_nama,
                    'pengawas_2_status' => $rec->pengawas_2_status,
                    'catatan' => $rec->catatan,
                ] : null,
            ];
        })->values();

        // Build Recap grouped by invigilator (deduplicate joint classes at same day/time/room)
        $rekapMap = [];
        $countedJointSlots = [];
        $addToRekap = function (
            ?int $dosenId,
            ?string $nama,
            string $status,
            string $posisi,
            array $sessionData,
            ?string $tanggalUjian,
            ?int $jumlahPeserta,
            ?string $catatan
        ) use (&$rekapMap, &$countedJointSlots): void {
            $cleanName = trim((string) $nama);
            if ($cleanName === '') {
                return;
            }

            $key = $dosenId ? 'dosen_'.$dosenId : 'ext_'.mb_strtolower($cleanName);

            if (! isset($rekapMap[$key])) {
                $rekapMap[$key] = [
                    'key' => $key,
                    'dosen_id' => $dosenId,
                    'nama' => $cleanName,
                    'is_eksternal' => $dosenId === null,
                    'total_hadir' => 0,
                    'sesi_utama' => 0,
                    'sesi_pengganti' => 0,
                    'total_peserta' => 0,
                    'peserta_tercatat' => 0,
                    'items' => [],
                ];
            }

            // If this is a joint class at the exact same day + time + room for this invigilator,
            // merge the class label into the existing item instead of double-counting honor!
            if (! empty($sessionData['is_joint_class'])) {
                $slotKey = $key.'|'.$sessionData['hari'].'|'.$sessionData['jam_mulai'].'|'.mb_strtolower($sessionData['ruangan']).'|'.$posisi;
                if (isset($countedJointSlots[$slotKey])) {
                    $existingIdx = $countedJointSlots[$slotKey];
                    $existingKelas = $rekapMap[$key]['items'][$existingIdx]['nama_kelas'];
                    $extraKelas = $sessionData['prodi_kode'].' · '.$sessionData['nama_kelas'];
                    if (! str_contains($existingKelas, $sessionData['nama_kelas'])) {
                        $rekapMap[$key]['items'][$existingIdx]['nama_kelas'] = $existingKelas.' + '.$extraKelas;
                    }
                    if ($jumlahPeserta !== null) {
                        $rekapMap[$key]['total_peserta'] += $jumlahPeserta;
                        $rekapMap[$key]['peserta_tercatat']++;
                        $existingPeserta = $rekapMap[$key]['items'][$existingIdx]['jumlah_peserta'];
                        $rekapMap[$key]['items'][$existingIdx]['jumlah_peserta'] = ($existingPeserta ?? 0) + $jumlahPeserta;
                    }

                    return;
                }
                $countedJointSlots[$slotKey] = count($rekapMap[$key]['items']);
            }

            $rekapMap[$key]['total_hadir']++;
            if ($status === 'pengganti') {
                $rekapMap[$key]['sesi_pengganti']++;
            } else {
                $rekapMap[$key]['sesi_utama']++;
            }

            if ($jumlahPeserta !== null) {
                $rekapMap[$key]['total_peserta'] += $jumlahPeserta;
                $rekapMap[$key]['peserta_tercatat']++;
            }

            $rekapMap[$key]['items'][] = [
                'jadwal_id' => $sessionData['jadwal_id'],
                'mata_kuliah' => $sessionData['mata_kuliah'],
                'nama_kelas' => $sessionData['prodi_kode'].' · '.$sessionData['nama_kelas'],
                'prodi_kode' => $sessionData['prodi_kode'],
                'hari_nama' => $sessionData['hari_nama'],
                'tanggal_ujian' => $tanggalUjian,
                'jumlah_peserta' => $jumlahPeserta,
                'jam_mulai' => $sessionData['jam_mulai'],
                'jam_selesai' => $sessionData['jam_selesai'],
                'ruangan' => $sessionData['ruangan'],
                'posisi' => $posisi,
                'status' => $status,
                'is_joint_class' => ! empty($sessionData['is_joint_class']),
                'menggantikan' => $status === 'pengganti' ? $sessionData['dosen_pengampu'] : null,
                'catatan' => $catatan,
            ];
        };

        foreach ($sessions as $s) {
            if (! $s['is_recorded'] || ! $s['record']) {
                continue;
            }
            $r = $s['record'];
            $addToRekap(
                $r['pengawas_1_dosen_id'],
                $r['pengawas_1_nama'],
                $r['pengawas_1_status'],
                'Pengawas 1',
                $s,
                $r['tanggal_ujian'],
                $r['jumlah_peserta'],
                $r['catatan']
            );
            if ($r['pengawas_2_nama']) {
                $addToRekap(
                    $r['pengawas_2_dosen_id'],
                    $r['pengawas_2_nama'],
                    $r['pengawas_2_status'] ?? 'hadir',
                    'Pengawas 2',
                    $s,
                    $r['tanggal_ujian'],
                    $r['jumlah_peserta'],
                    $r['catatan']
                );
            }
        }

        $rekap = collect(array_values($rekapMap))
            ->sortByDesc('total_hadir')
            ->values();

        $utsCount = PengawasUjian::where('jenis_ujian', 'UTS')
            ->whereIn('jadwal_id', $jadwals->pluck('id'))
            ->count();
        $uasCount = PengawasUjian::where('jenis_ujian', 'UAS')
            ->whereIn('jadwal_id', $jadwals->pluck('id'))
            ->count();

        return Inertia::render('PengawasUjian/Index', [
            'sessions' => $sessions,
            'rekap' => $rekap,
            'prodis' => $prodis,
            'dosens' => $dosens,
            'jenisUjian' => $jenisUjian,
            'utsCount' => $utsCount,
            'uasCount' => $uasCount,
            'activePeriode' => $periode?->nama ?? '2026/2027 Ganjil',
            'filters' => [
                'prodi_id' => $activeProdiId,
            ],
        ]);
    }

    /**
     * Save or update invigilator record for a specific schedule session & exam type.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->savePengawasRecord($request, requireJumlahPeserta: false, defaultTanggalToday: false);

        return back()->with('success', 'Pencatatan pengawas ujian berhasil disimpan.');
    }

    /**
     * Delete an invigilator record.
     */
    public function destroy(Request $request, PengawasUjian $pengawasUjian): RedirectResponse
    {
        $user = $request->user();
        if ($user && $user->isAdminProdi() && $user->prodi_id) {
            $pengawasUjian->loadMissing('jadwal');
            if ($pengawasUjian->jadwal && (int) $pengawasUjian->jadwal->prodi_id !== (int) $user->prodi_id) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus catatan pengawas prodi lain.');
            }
        }

        $pengawasUjian->delete();

        return back()->with('success', 'Catatan pengawas ujian berhasil dihapus.');
    }

    /**
     * Export invigilator attendance & honorarium recap to CSV (Excel-ready).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $jenisUjian = strtoupper($request->input('jenis_ujian', 'UTS'));
        if (! in_array($jenisUjian, ['UTS', 'UAS'], true)) {
            $jenisUjian = 'UTS';
        }

        $tarif = (int) $request->input('tarif', 0);

        $query = PengawasUjian::with(['jadwal.mataKuliah', 'jadwal.prodi', 'jadwal.dosen', 'jadwal.ruangan', 'pengawas1Dosen', 'pengawas2Dosen'])
            ->where('jenis_ujian', $jenisUjian);

        if ($user && $user->isAdminProdi() && $user->prodi_id) {
            $query->whereHas('jadwal', fn ($q) => $q->where('prodi_id', $user->prodi_id));
        }

        $records = $query->get();

        $rekap = [];
        $countedJointSlots = [];
        $pushRow = function (?int $dosenId, ?string $nama, string $status, string $posisi, $jadwal, ?int $jumlahPeserta) use (&$rekap, &$countedJointSlots): void {
            $clean = trim((string) $nama);
            if ($clean === '') {
                return;
            }
            $key = $dosenId ? 'd_'.$dosenId : 'e_'.mb_strtolower($clean);

            if (! isset($rekap[$key])) {
                $rekap[$key] = [
                    'nama' => $clean,
                    'kategori' => $dosenId ? 'Dosen' : 'Staf/Tendik',
                    'utama' => 0,
                    'pengganti' => 0,
                    'total' => 0,
                    'total_peserta' => 0,
                    'peserta_tercatat' => 0,
                ];
            }

            if ($jadwal && $jadwal->is_joint_class) {
                $ruang = mb_strtolower($jadwal->ruangan?->nama ?: ($jadwal->raw_ruang ?: '-'));
                $jamMulai = $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '-';
                $slotKey = $key.'|'.$jadwal->hari.'|'.$jamMulai.'|'.$ruang.'|'.$posisi;
                if (isset($countedJointSlots[$slotKey])) {
                    if ($jumlahPeserta !== null) {
                        $rekap[$key]['total_peserta'] += $jumlahPeserta;
                        $rekap[$key]['peserta_tercatat']++;
                    }

                    return;
                }
                $countedJointSlots[$slotKey] = true;
            }

            $rekap[$key]['total']++;
            if ($status === 'pengganti') {
                $rekap[$key]['pengganti']++;
            } else {
                $rekap[$key]['utama']++;
            }

            if ($jumlahPeserta !== null) {
                $rekap[$key]['total_peserta'] += $jumlahPeserta;
                $rekap[$key]['peserta_tercatat']++;
            }
        };

        foreach ($records as $rec) {
            $pushRow($rec->pengawas_1_dosen_id, $rec->pengawas1Dosen?->nama ?: $rec->pengawas_1_nama, $rec->pengawas_1_status, 'P1', $rec->jadwal, $rec->jumlah_peserta);
            if ($rec->pengawas_2_nama || $rec->pengawas_2_dosen_id) {
                $pushRow($rec->pengawas_2_dosen_id, $rec->pengawas2Dosen?->nama ?: $rec->pengawas_2_nama, $rec->pengawas_2_status, 'P2', $rec->jadwal, $rec->jumlah_peserta);
            }
        }

        $rows = collect(array_values($rekap))->sortByDesc('total')->values();
        $sortedRecords = $records->sortBy(function (PengawasUjian $rec): string {
            $hari = str_pad((string) ($rec->jadwal?->hari ?? 99), 2, '0', STR_PAD_LEFT);
            $jam = $rec->jadwal?->jam_mulai ? substr($rec->jadwal->jam_mulai, 0, 5) : '99:99';

            return $hari.'|'.$jam.'|'.($rec->jadwal?->prodi_id ?? 0);
        })->values();

        $filename = "rekap-pengawas-{$jenisUjian}-".date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows, $sortedRecords, $tarif, $jenisUjian): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ["REKAP KEHADIRAN PENGAWAS {$jenisUjian}"]);
            fputcsv($handle, ['No', 'Nama Pengawas', 'Kategori', 'Sesi Utama', 'Sesi Pengganti', 'Total Sesi Dibayar', 'Total Peserta Hadir', 'Tarif/Sesi (Rp)', 'Total Honor (Rp)']);

            foreach ($rows as $idx => $r) {
                fputcsv($handle, [
                    $idx + 1,
                    $r['nama'],
                    $r['kategori'],
                    $r['utama'],
                    $r['pengganti'],
                    $r['total'],
                    $r['peserta_tercatat'] > 0 ? $r['total_peserta'] : '-',
                    $tarif,
                    $r['total'] * $tarif,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ["REKAP SESI UJIAN & PESERTA HADIR {$jenisUjian}"]);
            fputcsv($handle, ['No', 'Hari', 'Tanggal Ujian', 'Jam', 'Ruangan', 'Prodi', 'Kelas', 'Mata Kuliah', 'Pengawas 1', 'Status P1', 'Pengawas 2', 'Status P2', 'Jumlah Peserta Hadir', 'Catatan']);

            foreach ($sortedRecords as $idx => $rec) {
                $j = $rec->jadwal;
                $jamMulai = $j?->jam_mulai ? substr($j->jam_mulai, 0, 5) : '-';
                $jamSelesai = $j?->jam_selesai ? substr($j->jam_selesai, 0, 5) : '-';
                $p1 = $rec->pengawas1Dosen?->nama ?: $rec->pengawas_1_nama;
                $p2 = $rec->pengawas2Dosen?->nama ?: ($rec->pengawas_2_nama ?: '-');

                fputcsv($handle, [
                    $idx + 1,
                    self::DAY_NAMES[(int) ($j?->hari ?? 0)] ?? '-',
                    $rec->tanggal_ujian?->format('Y-m-d') ?? '-',
                    "{$jamMulai}-{$jamSelesai}",
                    $j?->ruangan?->nama ?: ($j?->raw_ruang ?: '-'),
                    $j?->prodi?->kode ?? '-',
                    trim((string) ($j?->nama_kelas ?: '-')),
                    $j?->mataKuliah?->nama_mk ?: ($j?->raw_mk ?: '-'),
                    $p1,
                    $rec->pengawas_1_status === 'pengganti' ? 'Pengganti' : 'Hadir',
                    $p2,
                    $p2 !== '-' ? ($rec->pengawas_2_status === 'pengganti' ? 'Pengganti' : 'Hadir') : '-',
                    $rec->jumlah_peserta !== null ? $rec->jumlah_peserta : '-',
                    $rec->catatan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Validate and persist a PengawasUjian record for both public and admin forms.
     */
    private function savePengawasRecord(Request $request, bool $requireJumlahPeserta, bool $defaultTanggalToday): PengawasUjian
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'jenis_ujian' => 'required|in:UTS,UAS',
            'tanggal_ujian' => 'nullable|date',
            'jumlah_peserta' => ($requireJumlahPeserta ? 'required' : 'nullable').'|integer|min:0|max:5000',
            'pengawas_1_dosen_id' => 'nullable|exists:dosens,id',
            'pengawas_1_nama' => 'nullable|string|max:255',
            'pengawas_1_status' => 'required|in:hadir,pengganti',
            'pengawas_2_dosen_id' => 'nullable|exists:dosens,id',
            'pengawas_2_nama' => 'nullable|string|max:255',
            'pengawas_2_status' => 'nullable|in:hadir,pengganti',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'jumlah_peserta.required' => 'Jumlah peserta/mahasiswa yang hadir wajib diisi.',
            'jumlah_peserta.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'jumlah_peserta.min' => 'Jumlah peserta tidak boleh kurang dari 0.',
            'jumlah_peserta.max' => 'Jumlah peserta maksimal 5000.',
        ]);

        $p1Nama = trim((string) ($validated['pengawas_1_nama'] ?? ''));
        if (! empty($validated['pengawas_1_dosen_id'])) {
            $p1Nama = Dosen::find($validated['pengawas_1_dosen_id'])?->nama ?? $p1Nama;
        }

        if ($p1Nama === '') {
            throw ValidationException::withMessages([
                'pengawas_1_nama' => 'Nama Pengawas 1 wajib dipilih atau diisi.',
            ]);
        }

        $p2Nama = trim((string) ($validated['pengawas_2_nama'] ?? ''));
        if (! empty($validated['pengawas_2_dosen_id'])) {
            $p2Nama = Dosen::find($validated['pengawas_2_dosen_id'])?->nama ?? $p2Nama;
        }

        $periode = PeriodeAkademik::active()->first();

        $attributes = [
            'periode_id' => $periode?->id,
            'tanggal_ujian' => $validated['tanggal_ujian'] ?? ($defaultTanggalToday ? date('Y-m-d') : null),
            'pengawas_1_dosen_id' => $validated['pengawas_1_dosen_id'] ?? null,
            'pengawas_1_nama' => $p1Nama,
            'pengawas_1_status' => $validated['pengawas_1_status'],
            'pengawas_2_dosen_id' => $p2Nama !== '' ? ($validated['pengawas_2_dosen_id'] ?? null) : null,
            'pengawas_2_nama' => $p2Nama !== '' ? $p2Nama : null,
            'pengawas_2_status' => $p2Nama !== '' ? ($validated['pengawas_2_status'] ?? 'hadir') : 'hadir',
            'catatan' => $validated['catatan'] ?? null,
            'recorded_by' => $request->user()?->id,
        ];

        if ($request->exists('jumlah_peserta')) {
            $attributes['jumlah_peserta'] = $validated['jumlah_peserta'] !== null
                ? (int) $validated['jumlah_peserta']
                : null;
        }

        return PengawasUjian::updateOrCreate(
            [
                'jadwal_id' => $validated['jadwal_id'],
                'jenis_ujian' => $validated['jenis_ujian'],
            ],
            $attributes
        );
    }
}
