<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RekapDosenController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $prodis = Prodi::orderBy('kode')->get();

        $defaultProdi = ($user && $user->isAdminProdi() && $user->prodi)
            ? $user->prodi->kode
            : 'all';

        $activeProdiKode = $request->input('prodi', $defaultProdi);
        $search = $request->input('search', '');

        // Load all jadwals with relations
        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->whereNotNull('dosen_id');

        if ($activeProdiKode !== 'all') {
            $prodi = $prodis->firstWhere('kode', $activeProdiKode);
            if ($prodi) {
                $query->where('prodi_id', $prodi->id);
            }
        }

        $jadwals = $query->orderBy('hari')->orderBy('jam_mulai')->get();

        // Build per-dosen summary
        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => "Jum'at", 6 => 'Sabtu'];

        $dosenMap = [];
        $countedJointSlots = [];
        foreach ($jadwals as $j) {
            if (! $j->dosen_id) {
                continue;
            }
            $did = $j->dosen_id;

            if (! isset($dosenMap[$did])) {
                $dosenMap[$did] = [
                    'id' => $j->dosen->id,
                    'nama' => $j->dosen->nama,
                    'nip' => $j->dosen->nip,
                    'total_sesi' => 0,
                    'total_menit' => 0,
                    'total_sks' => 0,
                    'sesi' => [],
                    'hari_list' => [],
                ];
            }

            $mulaiMin = $this->toMinutes($j->jam_mulai);
            $selesaiMin = $this->toMinutes($j->jam_selesai);
            $durMenit = max(0, $selesaiMin - $mulaiMin);
            $sks = $j->mataKuliah?->sks_total ?? 2;
            $ruanganNama = $j->ruangan?->nama ?? $j->raw_ruang ?? '-';
            $prodiKode = $j->prodi?->kode ?? '-';

            if ($j->is_joint_class) {
                $slotKey = $did.'|'.$j->hari.'|'.substr((string) $j->jam_mulai, 0, 5).'|'.mb_strtolower($ruanganNama);
                if (isset($countedJointSlots[$slotKey])) {
                    $existingIdx = $countedJointSlots[$slotKey];
                    $existingKelas = $dosenMap[$did]['sesi'][$existingIdx]['nama_kelas'];
                    $existingProdi = $dosenMap[$did]['sesi'][$existingIdx]['prodi_kode'];

                    if ($j->nama_kelas && ! str_contains($existingKelas, $j->nama_kelas)) {
                        $dosenMap[$did]['sesi'][$existingIdx]['nama_kelas'] = $existingKelas.' + '.$j->nama_kelas;
                    }
                    if ($prodiKode !== '-' && ! str_contains($existingProdi, $prodiKode)) {
                        $dosenMap[$did]['sesi'][$existingIdx]['prodi_kode'] = $existingProdi.' + '.$prodiKode;
                    }

                    continue;
                }
                $countedJointSlots[$slotKey] = count($dosenMap[$did]['sesi']);
            }

            $dosenMap[$did]['total_sesi']++;
            $dosenMap[$did]['total_menit'] += $durMenit;
            $dosenMap[$did]['total_sks'] += $sks;
            if (! in_array($j->hari, $dosenMap[$did]['hari_list'])) {
                $dosenMap[$did]['hari_list'][] = $j->hari;
            }

            $dosenMap[$did]['sesi'][] = [
                'jadwal_id' => $j->id,
                'hari' => $j->hari,
                'hari_nama' => $dayNames[$j->hari] ?? "Hari {$j->hari}",
                'jam_mulai' => $j->jam_mulai,
                'jam_selesai' => $j->jam_selesai,
                'durasi_menit' => $durMenit,
                'nama_kelas' => $j->nama_kelas,
                'mk_kode' => $j->mataKuliah?->kode_mk ?? '-',
                'mk_nama' => $j->mataKuliah?->nama_mk ?? $j->raw_mk ?? '-',
                'mk_sks' => $j->mataKuliah?->sks_total ?? 2,
                'ruangan' => $ruanganNama,
                'prodi_kode' => $prodiKode,
                'is_joint_class' => (bool) $j->is_joint_class,
                'has_conflict' => $j->has_conflict,
            ];
        }

        // Sort dosens by name, apply search
        $rekapDosens = collect(array_values($dosenMap))
            ->when($search, fn ($c) => $c->filter(fn ($d) => str_contains(mb_strtolower($d['nama']), mb_strtolower($search)) ||
                str_contains($d['nip'] ?? '', $search)
            ))
            ->sortBy('nama')
            ->values();

        // Stats
        $stats = [
            'total_dosen' => $rekapDosens->count(),
            'total_sesi' => $rekapDosens->sum('total_sesi'),
            'total_sks' => $rekapDosens->sum('total_sks'),
            'avg_sesi' => $rekapDosens->count() > 0
                ? round($rekapDosens->avg('total_sesi'), 1) : 0,
            'avg_sks' => $rekapDosens->count() > 0
                ? round($rekapDosens->avg('total_sks'), 1) : 0,
            'max_sesi_dosen' => $rekapDosens->sortByDesc('total_sesi')->first(),
        ];

        return Inertia::render('RekapDosen/Index', [
            'prodis' => $prodis,
            'activeProdiKode' => $activeProdiKode,
            'rekapDosens' => $rekapDosens,
            'dayNames' => $dayNames,
            'filters' => compact('search'),
            'stats' => $stats,
        ]);
    }

    private function toMinutes(string $time): int
    {
        if (! $time) {
            return 0;
        }
        [$h, $m] = explode(':', $time.':00');

        return (int) $h * 60 + (int) $m;
    }
}
