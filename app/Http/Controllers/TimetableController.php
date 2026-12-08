<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Prodi;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TimetableController extends Controller
{
    public function index(Request $request): Response
    {
        $prodis = Prodi::orderBy('id')->get();
        $activeProdiKode = $request->input('prodi', 'all');

        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi']);
        if ($activeProdiKode !== 'all') {
            $prodi = $prodis->firstWhere('kode', $activeProdiKode);
            if ($prodi) {
                $query->where('prodi_id', $prodi->id);
            }
        }

        $jadwals = $query->orderBy('hari')->orderBy('jam_mulai')->get();
        $ruangans = Ruangan::orderBy('kode_siakad')->get();
        $dosens = Dosen::withCount('jadwals')->orderBy('nama')->get();

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => "Jum'at",
            6 => 'Sabtu',
        ];

        return Inertia::render('Timetable/Matrix', [
            'prodis' => $prodis,
            'activeProdiKode' => $activeProdiKode,
            'jadwals' => $jadwals,
            'ruangans' => $ruangans,
            'dosens' => $dosens,
            'dayNames' => $dayNames,
        ]);
    }
}
