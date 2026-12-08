<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $allJadwals = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])->get();
        $totalKelas = $allJadwals->count();

        $totalSks = $allJadwals->sum(function ($j) {
            return $j->mataKuliah?->sks_total ?? 2;
        });

        $mkMatched = $allJadwals->whereNotNull('mata_kuliah_id')->count();
        $dosenMatched = $allJadwals->whereNotNull('dosen_id')->count();
        $ruangMatched = $allJadwals->whereNotNull('ruangan_id')->count();
        $conflictCount = $allJadwals->where('has_conflict', true)->count();
        $jointClassCount = $allJadwals->where('is_joint_class', true)->count();

        // Calculate readiness percentage
        $completeCount = $allJadwals->where('is_complete', true)->where('has_conflict', false)->count();
        $readinessPercent = $totalKelas > 0 ? round(($completeCount / $totalKelas) * 100) : 0;

        // Days distribution (1=Senin ... 6=Sabtu)
        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => "Jum'at", 6 => 'Sabtu'];
        $dayDistribution = [];
        foreach ($dayNames as $dayNum => $dayName) {
            $dayDistribution[] = [
                'day' => $dayNum,
                'name' => $dayName,
                'count' => $allJadwals->where('hari', $dayNum)->count(),
            ];
        }

        // Prodi breakdown
        $prodis = Prodi::withCount('jadwals')->get()->map(function ($p) use ($allJadwals) {
            $prodiJadwals = $allJadwals->where('prodi_id', $p->id);

            return [
                'id' => $p->id,
                'kode' => $p->kode,
                'nama' => $p->nama,
                'total_kelas' => $p->jadwals_count,
                'mk_match' => $prodiJadwals->whereNotNull('mata_kuliah_id')->count(),
                'conflicts' => $prodiJadwals->where('has_conflict', true)->count(),
                'joint_classes' => $prodiJadwals->where('is_joint_class', true)->count(),
            ];
        });

        // User prodi stats if logged in as Admin Prodi
        $userProdiStats = null;
        if ($user && $user->isAdminProdi() && $user->prodi) {
            $prodiJadwals = $allJadwals->where('prodi_id', $user->prodi_id);
            $prodiTotalKelas = $prodiJadwals->count();
            $prodiTotalSks = $prodiJadwals->sum(fn ($j) => $j->mataKuliah?->sks_total ?? 2);
            $prodiMkMatched = $prodiJadwals->whereNotNull('mata_kuliah_id')->count();
            $prodiDosenMatched = $prodiJadwals->whereNotNull('dosen_id')->count();
            $prodiRuangMatched = $prodiJadwals->whereNotNull('ruangan_id')->count();
            $prodiConflicts = $prodiJadwals->where('has_conflict', true)->count();
            $prodiJointClass = $prodiJadwals->where('is_joint_class', true)->count();
            $prodiComplete = $prodiJadwals->where('is_complete', true)->where('has_conflict', false)->count();
            $prodiReadiness = $prodiTotalKelas > 0 ? round(($prodiComplete / $prodiTotalKelas) * 100) : 0;

            $userProdiStats = [
                'prodi' => [
                    'id' => $user->prodi->id,
                    'kode' => $user->prodi->kode,
                    'nama' => $user->prodi->nama,
                ],
                'total_kelas' => $prodiTotalKelas,
                'total_sks' => $prodiTotalSks,
                'mk_matched' => $prodiMkMatched,
                'dosen_matched' => $prodiDosenMatched,
                'ruang_matched' => $prodiRuangMatched,
                'conflict_count' => $prodiConflicts,
                'joint_class_count' => $prodiJointClass,
                'readiness_percent' => $prodiReadiness,
            ];
        }

        // Conflicts & Joint Classes
        $conflicts = $allJadwals->where('has_conflict', true)->values();
        $jointClasses = $allJadwals->where('is_joint_class', true)->values();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_kelas' => $totalKelas,
                'total_sks' => $totalSks,
                'mk_matched' => $mkMatched,
                'dosen_matched' => $dosenMatched,
                'ruang_matched' => $ruangMatched,
                'conflict_count' => $conflictCount,
                'joint_class_count' => $jointClassCount,
                'readiness_percent' => $readinessPercent,
            ],
            'userProdiStats' => $userProdiStats,
            'dayDistribution' => $dayDistribution,
            'prodis' => $prodis,
            'conflicts' => $conflicts,
            'jointClasses' => $jointClasses,
        ]);
    }
}
