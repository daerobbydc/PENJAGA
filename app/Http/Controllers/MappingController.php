<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\DosenAlias;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\MkSynonym;
use App\Models\Prodi;
use App\Services\ConflictDetectorService;
use App\Services\TextHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MappingController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berhak mengakses Kamus Pemetaan MK.');
        }

        $prodis = Prodi::orderBy('id')->get();
        $activeProdiKode = $request->input('prodi', $prodis->first()?->kode ?? 'TREM');
        $activeProdi = $prodis->firstWhere('kode', $activeProdiKode) ?? $prodis->first();

        // All synonyms for active prodi
        $synonyms = MkSynonym::with(['targetMk', 'prodi'])
            ->where('prodi_id', $activeProdi->id)
            ->orderBy('raw_name')
            ->get();

        // Master MK for active prodi
        $mataKuliahs = MataKuliah::where('prodi_id', $activeProdi->id)
            ->orderBy('nama_mk')
            ->get(['id', 'kode_mk', 'nama_mk', 'semester', 'sks_total']);

        // Distinct raw MK names in schedules for active prodi
        $rawNames = Jadwal::where('prodi_id', $activeProdi->id)
            ->select('raw_mk')
            ->distinct()
            ->pluck('raw_mk')
            ->filter()
            ->values();

        // Any currently unmapped schedules
        $unmappedSchedules = Jadwal::where('prodi_id', $activeProdi->id)
            ->whereNull('mata_kuliah_id')
            ->get();

        // All dosens and aliases
        $dosens = Dosen::withCount('jadwals')->with('aliases')->orderBy('nama')->get();
        $aliases = DosenAlias::with('targetDosen')->orderBy('alias_name')->get();

        return Inertia::render('Mapping/Index', [
            'prodis' => $prodis,
            'activeProdi' => $activeProdi,
            'synonyms' => $synonyms,
            'mataKuliahs' => $mataKuliahs,
            'rawNames' => $rawNames,
            'unmappedCount' => $unmappedSchedules->count(),
            'dosens' => $dosens,
            'aliases' => $aliases,
        ]);
    }

    public function storeSynonym(Request $request, ConflictDetectorService $detector): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang berhak menambahkan pemetaan sinonim MK.');
        }

        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'raw_name' => 'required|string',
            'target_mk_id' => 'required|exists:mata_kuliahs,id',
        ]);

        $cleanName = TextHelper::clean($validated['raw_name']);

        $synonym = MkSynonym::updateOrCreate(
            [
                'prodi_id' => $validated['prodi_id'],
                'clean_name' => $cleanName,
            ],
            [
                'raw_name' => trim($validated['raw_name']),
                'target_mk_id' => $validated['target_mk_id'],
            ]
        );

        // Retroactively update all schedules matching this raw name or clean name
        $targetMk = MataKuliah::find($validated['target_mk_id']);
        if ($targetMk) {
            $matchingJadwals = Jadwal::where('prodi_id', $validated['prodi_id'])
                ->where(function ($q) use ($validated, $cleanName) {
                    $q->where('raw_mk', $validated['raw_name'])
                        ->orWhereRaw("LOWER(REPLACE(REPLACE(raw_mk, ' ', ''), '-', '')) = ?", [$cleanName]);
                })->get();

            foreach ($matchingJadwals as $j) {
                $j->mata_kuliah_id = $targetMk->id;
                $j->is_complete = ($j->dosen_id && $j->ruangan_id && $j->jam_mulai && $j->jam_selesai);
                $j->save();
            }

            $detector->detectAll();
        }

        return back()->with('success', "Pemetaan sinonim '{$validated['raw_name']}' berhasil disimpan.");
    }

    public function destroySynonym(Request $request, MkSynonym $synonym): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang berhak menghapus sinonim MK.');
        }

        $name = $synonym->raw_name;
        $synonym->delete();

        return back()->with('success', "Sinonim '{$name}' telah dihapus.");
    }
}
