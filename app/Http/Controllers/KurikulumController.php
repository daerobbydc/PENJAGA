<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Services\KurikulumImportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KurikulumController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $prodis = Prodi::orderBy('kode')->get();

        $defaultKode = ($user && $user->isAdminProdi() && $user->prodi)
            ? $user->prodi->kode
            : ($prodis->first()?->kode);

        $prodiKode = $request->input('prodi', $defaultKode);
        $prodi = Prodi::where('kode', $prodiKode)->firstOrFail();
        $search = $request->input('search', '');
        $kurikulum = $request->input('kurikulum', 'all');
        $semester = $request->input('semester', 'all');

        $canManage = $user ? $user->canManageProdi($prodi->id) : false;

        $query = MataKuliah::where('prodi_id', $prodi->id)
            ->withExists('rps as has_rps')
            ->when($search, fn ($q) => $q->where(function ($q2) use ($search) {
                $q2->where('nama_mk', 'like', "%{$search}%")
                    ->orWhere('kode_mk', 'like', "%{$search}%");
            }))
            ->when($kurikulum !== 'all', fn ($q) => $q->where('kurikulum', $kurikulum ?: null))
            ->when($semester !== 'all', fn ($q) => $q->where('semester', (int) $semester))
            ->orderBy('semester')
            ->orderBy('kode_mk')
            ->orderBy('nama_mk');

        $mataKuliahs = $query->get();

        // Distinct kurikulums for filter chips
        $kurikulumList = MataKuliah::where('prodi_id', $prodi->id)
            ->distinct()
            ->pluck('kurikulum')
            ->sort()
            ->values();

        return Inertia::render('Kurikulum/Index', [
            'prodis' => $prodis,
            'activeProdi' => $prodi,
            'canManage' => $canManage,
            'mataKuliahs' => $mataKuliahs,
            'kurikulumList' => $kurikulumList,
            'filters' => compact('search', 'kurikulum', 'semester'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'kode_mk' => 'required|string|max:50',
            'nama_mk' => 'required|string|max:255',
            'sks_teori' => 'required|integer|min:0|max:6',
            'sks_prak' => 'required|integer|min:0|max:6',
            'semester' => 'required|integer|min:1|max:14',
            'kurikulum' => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        if (! $user->canManageProdi((int) $validated['prodi_id'])) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengelola kurikulum di Program Studi ini.');
        }

        $validated['sks_total'] = $validated['sks_teori'] + $validated['sks_prak'];
        $validated['clean_name'] = $this->cleanName($validated['nama_mk']);
        $validated['kurikulum'] = $validated['kurikulum'] ?: null;

        $mk = MataKuliah::create($validated);

        $prodi = Prodi::find($validated['prodi_id']);

        return redirect()->route('kurikulum.index', ['prodi' => $prodi->kode])
            ->with('success', "Mata Kuliah [{$mk->kode_mk}] {$mk->nama_mk} berhasil ditambahkan.");
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $user = $request->user();
        if (! $user->canManageProdi((int) $mataKuliah->prodi_id)) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengubah mata kuliah di Program Studi ini.');
        }

        $validated = $request->validate([
            'kode_mk' => 'required|string|max:50',
            'nama_mk' => 'required|string|max:255',
            'sks_teori' => 'required|integer|min:0|max:6',
            'sks_prak' => 'required|integer|min:0|max:6',
            'semester' => 'required|integer|min:1|max:14',
            'kurikulum' => 'nullable|string|max:20',
        ]);

        $validated['sks_total'] = $validated['sks_teori'] + $validated['sks_prak'];
        $validated['clean_name'] = $this->cleanName($validated['nama_mk']);
        $validated['kurikulum'] = $validated['kurikulum'] ?: null;

        $mataKuliah->update($validated);

        $prodi = $mataKuliah->prodi;

        return redirect()->route('kurikulum.index', ['prodi' => $prodi->kode])
            ->with('success', "MK '{$mataKuliah->nama_mk}' berhasil diperbarui.");
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $user = request()->user();
        if (! $user->canManageProdi((int) $mataKuliah->prodi_id)) {
            abort(403, 'Anda tidak memiliki wewenang untuk menghapus mata kuliah di Program Studi ini.');
        }

        $prodiKode = $mataKuliah->prodi->kode;
        $nama = $mataKuliah->nama_mk;
        $mataKuliah->delete();

        return redirect()->route('kurikulum.index', ['prodi' => $prodiKode])
            ->with('success', "MK '{$nama}' berhasil dihapus.");
    }

    /** Bulk update kurikulum tag for multiple MK IDs */
    public function bulkSetKurikulum(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:mata_kuliahs,id',
            'kurikulum' => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        $targetMks = MataKuliah::whereIn('id', $request->ids)->get();
        foreach ($targetMks as $mk) {
            if (! $user->canManageProdi((int) $mk->prodi_id)) {
                abort(403, 'Anda tidak memiliki wewenang untuk mengubah mata kuliah prodi lain.');
            }
        }

        MataKuliah::whereIn('id', $request->ids)
            ->update(['kurikulum' => $request->kurikulum ?: null]);

        $prodi = $targetMks->first()?->prodi;

        return redirect()->route('kurikulum.index', ['prodi' => $prodi?->kode])
            ->with('success', count($request->ids).' MK berhasil diperbarui kurikulumnya.');
    }

    /** Download sample template for import */
    public function downloadTemplate(Request $request, KurikulumImportService $service): BinaryFileResponse
    {
        $prodi = $request->input('prodi');

        return $service->generateTemplate($prodi);
    }

    /** Import mata kuliah from Excel / CSV */
    public function import(Request $request, KurikulumImportService $service)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240',
            'prodi_id' => 'required|exists:prodis,id',
            'kurikulum' => 'nullable|string|max:20',
            'duplicate_mode' => 'required|in:update,skip',
        ]);

        $user = $request->user();
        if (! $user->canManageProdi((int) $request->prodi_id)) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengimpor kurikulum di Program Studi ini.');
        }

        $prodi = Prodi::findOrFail($request->prodi_id);

        try {
            $result = $service->import(
                $request->file('file'),
                $prodi->id,
                $request->input('kurikulum'),
                $request->input('duplicate_mode', 'update')
            );

            $msg = "Impor selesai: {$result['total']} mata kuliah diproses ({$result['created']} data baru, {$result['updated']} diperbarui";
            if ($result['skipped'] > 0) {
                $msg .= ", {$result['skipped']} dilewati";
            }
            $msg .= ').';

            if (! empty($result['errors'])) {
                $msg .= ' Beberapa peringatan: '.implode('; ', array_slice($result['errors'], 0, 3));
            }

            return redirect()->route('kurikulum.index', ['prodi' => $prodi->kode])
                ->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->route('kurikulum.index', ['prodi' => $prodi->kode])
                ->with('error', 'Gagal mengimpor file: '.$e->getMessage());
        }
    }

    protected function cleanName(string $name): string
    {
        return strtolower(preg_replace('/[^a-z0-9\s]/i', '', $name));
    }
}
