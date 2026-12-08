<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\PeriodeAkademik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SuratTugasController extends Controller
{
    /**
     * Redirect to the first lecturer with active schedules or show selection
     */
    public function index(Request $request): RedirectResponse
    {
        $user = $request->user();
        $query = Dosen::query();

        if ($user && $user->isAdminProdi() && $user->prodi_id) {
            $query->whereHas('jadwals', fn ($q) => $q->where('prodi_id', $user->prodi_id));
        } else {
            $query->has('jadwals');
        }

        $firstDosen = $query->orderBy('nama')->first();
        if ($firstDosen) {
            return redirect()->route('surat-tugas.show', $firstDosen->id);
        }

        return redirect()->route('rekap-dosen.index')->with('info', 'Belum ada dosen yang memiliki jadwal aktif untuk dibuatkan surat tugas.');
    }

    /**
     * Display printable Surat Tugas Mengajar for a lecturer
     */
    public function show(Request $request, Dosen $dosen): Response
    {
        // Load all active schedules for this lecturer
        $jadwals = Jadwal::with(['mataKuliah', 'ruangan', 'prodi'])
            ->where('dosen_id', $dosen->id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => "Jum'at",
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $assignments = [];
        $totalSks = 0;
        $totalTeori = 0;
        $totalPrak = 0;

        foreach ($jadwals as $idx => $j) {
            $sksTeori = $j->mataKuliah?->sks_teori ?? 0;
            $sksPrak = $j->mataKuliah?->sks_prak ?? 0;
            $sksTotal = $j->mataKuliah?->sks_total ?? 2;

            $totalSks += $sksTotal;
            $totalTeori += $sksTeori;
            $totalPrak += $sksPrak;

            $smt = $j->mataKuliah?->semester ?? 1;

            $assignments[] = [
                'no' => $idx + 1,
                'jadwal_id' => $j->id,
                'kode_mk' => $j->mataKuliah?->kode_mk ?? 'MK-'.$j->id,
                'nama_mk' => $j->mataKuliah?->nama_mk ?? $j->raw_mk ?? 'Mata Kuliah',
                'sks_teori' => $sksTeori,
                'sks_prak' => $sksPrak,
                'sks_total' => $sksTotal,
                'nama_kelas' => $j->nama_kelas ?: '-',
                'prodi_nama' => $j->prodi?->nama ?? '-',
                'prodi_kode' => $j->prodi?->kode ?? '-',
                'hari_nama' => $dayNames[$j->hari] ?? "Hari {$j->hari}",
                'jam_mulai' => $j->jam_mulai ?: '08:00',
                'jam_selesai' => $j->jam_selesai ?: '09:40',
                'waktu' => str_replace(':', '.', $j->jam_mulai ?: '08:00').' - '.str_replace(':', '.', $j->jam_selesai ?: '09:40'),
                'ruangan' => $j->ruangan?->nama ?? $j->raw_ruang ?? 'Ruang Kuliah',
                'ruangan_kode' => $j->ruangan?->kode_siakad ?? '-',
                'semester' => $smt,
            ];
        }

        // List of all active lecturers for the quick-switch dropdown
        $allActiveDosens = Dosen::has('jadwals')
            ->orderBy('nama')
            ->get(['id', 'nama', 'nip']);

        // Default official letter parameters matching Politeknik Krakatau standard format
        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        $nomorUrutPadded = str_pad($dosen->id, 3, '0', STR_PAD_LEFT);
        $defaultNomorSurat = "{$nomorUrutPadded} /POLKA/E-001/IX/{$currentYear}";

        // Indonesian date format
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $todayIndo = date('j').' '.$bulanIndo[(int) date('n')].' '.date('Y');

        $activePeriode = PeriodeAkademik::where('is_active', true)->first();
        $formatIndoDate = function ($dateStr) use ($bulanIndo) {
            if (! $dateStr) {
                return null;
            }
            $ts = strtotime($dateStr);

            return date('j', $ts).' '.$bulanIndo[(int) date('n', $ts)].' '.date('Y', $ts);
        };

        $letterDefaults = [
            'nomor_surat' => $defaultNomorSurat,
            'tahun_akademik' => $activePeriode?->tahun_ajaran ?? "{$currentYear}/{$nextYear}",
            'semester' => $activePeriode?->semester ?? 'Ganjil',
            'tempat_surat' => 'Cilegon',
            'tanggal_surat' => $todayIndo,
            'periode_mulai' => $formatIndoDate($activePeriode?->tanggal_mulai) ?? "07 Oktober {$currentYear}",
            'periode_selesai' => $formatIndoDate($activePeriode?->tanggal_selesai) ?? "15 Februari {$nextYear}",
            'pejabat_jabatan' => 'Wakil Direktur I Bidang Akademik',
            'pejabat_nama' => 'Fadlinatin Naumi, M.Si',
            'pejabat_nip' => '21941026004',
        ];

        return Inertia::render('SuratTugas/Show', [
            'dosen' => [
                'id' => $dosen->id,
                'nama' => $dosen->nama,
                'nip' => $dosen->nip,
            ],
            'assignments' => $assignments,
            'summary' => [
                'total_jadwal' => count($assignments),
                'total_sks' => $totalSks,
                'total_teori' => $totalTeori,
                'total_prak' => $totalPrak,
            ],
            'letterDefaults' => $letterDefaults,
            'allActiveDosens' => $allActiveDosens,
        ]);
    }
}
