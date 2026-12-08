<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\PeriodeAkademik;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LabelUjianController extends Controller
{
    /**
     * Display printable exam envelope labels (UTS & UAS) based on active schedules.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $prodis = Prodi::orderBy('id')->get();

        $activeProdiId = $request->input('prodi_id', 'all');
        if ($user && $user->isAdminProdi() && $user->prodi_id) {
            $activeProdiId = (string) $user->prodi_id;
        }

        $periode = PeriodeAkademik::active()->first();
        if (! $periode) {
            $periode = PeriodeAkademik::orderByDesc('id')->first();
        }

        $tahunAjaran = $periode?->tahun_ajaran ?? '2026/2027';
        $tahunParts = str_replace('/', ' - ', $tahunAjaran);
        $semesterLabel = strtoupper($periode?->semester ?? 'GANJIL');

        $periodeInfo = [
            'nama' => $periode?->nama ?? '2026/2027 Ganjil',
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $periode?->semester ?? 'Ganjil',
            'ujian_suffix' => trim("{$semesterLabel} {$tahunParts}"),
        ];

        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->orderBy('prodi_id')
            ->orderBy('hari')
            ->orderBy('jam_mulai');

        if ($activeProdiId !== 'all') {
            $query->where('prodi_id', (int) $activeProdiId);
        }

        $romawiMap = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        ];
        $terbilangMap = [
            1 => 'Satu', 2 => 'Dua', 3 => 'Tiga', 4 => 'Empat',
            5 => 'Lima', 6 => 'Enam', 7 => 'Tujuh', 8 => 'Delapan',
        ];
        $dayNames = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => "Jum'at", 6 => 'Sabtu',
        ];

        $labels = $query->get()->map(function (Jadwal $j) use ($romawiMap, $terbilangMap, $dayNames) {
            $prodi = $j->prodi;
            $namaKelas = trim((string) ($j->nama_kelas ?: 'Umum'));
            $semester = (int) ($j->mataKuliah?->semester ?? 1);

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

            $sistemShort = match ($sistemId) {
                1 => 'Pagi',
                2 => 'Sore',
                3 => 'Hybrid',
                default => 'Pagi',
            };

            $romawi = $romawiMap[$semester] ?? (string) $semester;
            $terbilang = $terbilangMap[$semester] ?? '';
            $semesterText = trim("{$romawi}".($terbilang ? " ({$terbilang})" : '')." {$sistemShort}");

            $jenjang = trim((string) ($prodi?->jenjang ?? ''));
            $prodiNama = trim((string) ($prodi?->nama ?? '-'));
            $jurusanText = $jenjang ? "{$jenjang} {$prodiNama}" : $prodiNama;

            return [
                'id' => $j->id,
                'prodi_id' => $j->prodi_id,
                'prodi_kode' => $prodi?->kode ?? '-',
                'prodi_nama' => $prodiNama,
                'jurusan' => $jurusanText,
                'kode_mk' => $j->mataKuliah?->kode_mk ?? '-',
                'mata_kuliah' => $j->mataKuliah?->nama_mk ?: ($j->raw_mk ?: '-'),
                'dosen' => $j->dosen?->nama ?: ($j->raw_dosen ?: '-'),
                'nama_kelas' => $namaKelas,
                'semester' => $semester,
                'semester_text' => $semesterText,
                'sistem_kuliah_id' => $sistemId,
                'sistem_label' => $sistemShort,
                'hari' => (int) $j->hari,
                'hari_nama' => $dayNames[(int) $j->hari] ?? '-',
                'jam_mulai' => $j->jam_mulai ? substr($j->jam_mulai, 0, 5) : '-',
                'jam_selesai' => $j->jam_selesai ? substr($j->jam_selesai, 0, 5) : '-',
                'ruangan' => $j->ruangan?->nama ?: ($j->raw_ruang ?: '-'),
            ];
        })->values();

        return Inertia::render('LabelUjian/Index', [
            'labels' => $labels,
            'prodis' => $prodis,
            'periodeInfo' => $periodeInfo,
            'filters' => [
                'prodi_id' => $activeProdiId,
            ],
        ]);
    }
}
