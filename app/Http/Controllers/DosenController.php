<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\DosenAlias;
use App\Services\ConflictDetectorService;
use App\Services\TextHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Store a newly created lecturer
     */
    public function store(Request $request, ConflictDetectorService $detector): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berhak menambah data master dosen.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'alias' => 'nullable|string|max:255',
        ]);

        $nama = trim($validated['nama']);
        $nip = trim($validated['nip'] ?? '');

        // Auto-generate NIP if left blank
        if ($nip === '') {
            $lastId = Dosen::max('id') ?? 0;
            $nip = 'DSN-'.str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
        }

        // Check if NIP already exists
        $existing = Dosen::where('nip', $nip)->first();
        if ($existing) {
            $nip .= '-'.time();
        }

        $dosen = Dosen::create([
            'nip' => $nip,
            'nama' => $nama,
            'clean_nama' => TextHelper::clean($nama),
        ]);

        // Add alias if specified
        if (! empty($validated['alias'])) {
            DosenAlias::create([
                'alias_name' => trim($validated['alias']),
                'clean_alias' => TextHelper::clean($validated['alias']),
                'target_dosen_id' => $dosen->id,
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Dosen '{$dosen->nama}' berhasil ditambahkan.",
                'dosen' => $dosen,
            ]);
        }

        return back()->with('success', "Dosen '{$dosen->nama}' (NIP: {$dosen->nip}) berhasil ditambahkan.")
            ->with('created_dosen_id', $dosen->id);
    }

    /**
     * Store alias for an existing lecturer
     */
    public function storeAlias(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berhak menambah alias dosen.');
        }

        $validated = $request->validate([
            'target_dosen_id' => 'required|exists:dosens,id',
            'alias_name' => 'required|string|max:255',
        ]);

        DosenAlias::create([
            'alias_name' => trim($validated['alias_name']),
            'clean_alias' => TextHelper::clean($validated['alias_name']),
            'target_dosen_id' => $validated['target_dosen_id'],
        ]);

        return back()->with('success', "Alias '{$validated['alias_name']}' berhasil ditambahkan untuk dosen.");
    }
}
