<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\KelasKuliah;
use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Models\Ruangan;
use App\Services\ConflictDetectorService;
use App\Services\ScheduleImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $prodis = Prodi::orderBy('id')->get();

        // Default prodi: if admin_prodi, default to their prodi if no prodi param provided
        $defaultKode = ($user && $user->isAdminProdi() && $user->prodi)
            ? $user->prodi->kode
            : ($prodis->first()?->kode ?? 'TREM');

        $activeProdiKode = $request->input('prodi', $defaultKode);
        $activeProdi = $prodis->firstWhere('kode', $activeProdiKode) ?? $prodis->first();

        // Check if current user can manage/edit this active prodi
        $canManage = $user ? $user->canManageProdi($activeProdi?->id) : false;

        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->where('prodi_id', $activeProdi->id);

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                    ->orWhere('raw_mk', 'like', "%{$search}%")
                    ->orWhere('raw_dosen', 'like', "%{$search}%")
                    ->orWhereHas('mataKuliah', fn ($mq) => $mq->where('nama_mk', 'like', "%{$search}%")->orWhere('kode_mk', 'like', "%{$search}%"))
                    ->orWhereHas('dosen', fn ($dq) => $dq->where('nama', 'like', "%{$search}%")->orWhere('nip', 'like', "%{$search}%"))
                    ->orWhereHas('ruangan', fn ($rq) => $rq->where('nama', 'like', "%{$search}%"));
            });
        }

        // Status filter
        $status = $request->input('status', 'all');
        if ($status === 'valid') {
            $query->where('is_complete', true)->where('has_conflict', false);
        } elseif ($status === 'review') {
            $query->where('is_complete', false);
        } elseif ($status === 'conflict') {
            $query->where('has_conflict', true);
        } elseif ($status === 'joint') {
            $query->where('is_joint_class', true);
        }

        // Hari filter
        if ($hari = $request->input('hari')) {
            if ($hari !== 'all') {
                $query->where('hari', (int) $hari);
            }
        }

        // Sistem Kuliah filter (1: Pagi, 2: Sore, 3: Hybrid)
        if ($sistemKuliah = $request->input('sistem_kuliah')) {
            if ($sistemKuliah !== 'all') {
                $query->where('sistem_kuliah', (int) $sistemKuliah);
            }
        }

        $jadwals = $query->orderBy('hari')->orderBy('jam_mulai')->get();

        // Reference lists for dropdowns
        $dosens = Dosen::orderBy('nama')->get(['id', 'nip', 'nama']);
        $ruangans = Ruangan::orderBy('nama')->get(['id', 'kode_siakad', 'nama', 'kapasitas']);
        $mataKuliahs = MataKuliah::where('prodi_id', $activeProdi->id)->orderBy('semester')->orderBy('nama_mk')->get(['id', 'kode_mk', 'nama_mk', 'sks_total', 'semester', 'kurikulum']);
        $kelases = KelasKuliah::where('prodi_id', $activeProdi->id)->orderBy('semester')->orderBy('nama_kelas')->get(['id', 'nama_kelas', 'semester', 'id_kelas_mhs', 'sistem_kuliah', 'jumlah_mahasiswa']);

        return Inertia::render('Schedule/Index', [
            'prodis' => $prodis,
            'activeProdi' => $activeProdi,
            'canManage' => $canManage,
            'jadwals' => $jadwals,
            'filters' => $request->only(['search', 'status', 'hari', 'prodi', 'sistem_kuliah']),
            'masterRefs' => [
                'dosens' => $dosens,
                'ruangans' => $ruangans,
                'mataKuliahs' => $mataKuliahs,
                'kelases' => $kelases,
            ],
        ]);
    }

    public function store(Request $request, ConflictDetectorService $detector): RedirectResponse
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'mata_kuliah_id' => 'nullable|exists:mata_kuliahs,id',
            'dosen_id' => 'nullable|exists:dosens,id',
            'ruangan_id' => 'nullable|exists:ruangans,id',
            'hari' => 'required|integer|between:1,7',
            'jam_mulai' => 'required|string',
            'jam_selesai' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'sistem_kuliah' => 'required|integer|between:1,3',
            'nama_kelas' => 'required|string|max:5',
            'id_kelas_mhs' => 'nullable|string|max:50',
            'kurikulum' => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        if (! $user->canManageProdi((int) $validated['prodi_id'])) {
            abort(403, 'Anda tidak memiliki wewenang untuk menambah jadwal di Program Studi ini.');
        }

        if (empty($validated['id_kelas_mhs'])) {
            $validated['id_kelas_mhs'] = 'AP';
        }

        // Fill raw values for consistency
        $mk = $validated['mata_kuliah_id'] ? MataKuliah::find($validated['mata_kuliah_id']) : null;
        $dosen = $validated['dosen_id'] ? Dosen::find($validated['dosen_id']) : null;
        $ruangan = $validated['ruangan_id'] ? Ruangan::find($validated['ruangan_id']) : null;

        $validated['raw_mk'] = $mk?->nama_mk ?? '';
        $validated['raw_dosen'] = $dosen?->nama ?? '';
        $validated['raw_ruang'] = $ruangan?->nama ?? '';
        $validated['raw_waktu'] = "{$validated['jam_mulai']} - {$validated['jam_selesai']}";
        $validated['kurikulum'] = $validated['kurikulum'] ?? $mk?->kurikulum;

        $validated['is_complete'] = (bool) ($validated['mata_kuliah_id'] && $validated['dosen_id'] && $validated['ruangan_id'] && $validated['jam_mulai'] && $validated['jam_selesai']);

        $jadwal = Jadwal::create($validated);

        // Run conflicts check
        $detector->detectAll();

        return back()->with('success', "Jadwal untuk kelas '{$jadwal->nama_kelas}' berhasil ditambahkan.");
    }

    public function update(Request $request, Jadwal $jadwal, ConflictDetectorService $detector): RedirectResponse
    {
        $user = $request->user();
        if (! $user->canManageProdi((int) $jadwal->prodi_id)) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengubah jadwal di Program Studi ini.');
        }

        $validated = $request->validate([
            'mata_kuliah_id' => 'nullable|exists:mata_kuliahs,id',
            'dosen_id' => 'nullable|exists:dosens,id',
            'ruangan_id' => 'nullable|exists:ruangans,id',
            'hari' => 'required|integer|between:1,7',
            'jam_mulai' => 'required|string',
            'jam_selesai' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'sistem_kuliah' => 'required|integer|between:1,3',
            'nama_kelas' => 'required|string|max:5',
            'id_kelas_mhs' => 'required|string',
            'kurikulum' => 'nullable|string|max:20',
        ]);

        if (empty($validated['kurikulum']) && ! empty($validated['mata_kuliah_id'])) {
            $validated['kurikulum'] = MataKuliah::find($validated['mata_kuliah_id'])?->kurikulum;
        }

        $jadwal->update($validated);

        // Recheck complete status
        $jadwal->is_complete = ($jadwal->mata_kuliah_id && $jadwal->dosen_id && $jadwal->ruangan_id && $jadwal->jam_mulai && $jadwal->jam_selesai);
        $jadwal->save();

        // Rerun conflicts check
        $detector->detectAll();

        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function bulkUpdate(Request $request, ConflictDetectorService $detector): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:jadwals,id',
            'ruangan_id' => 'nullable|exists:ruangans,id',
            'kapasitas' => 'nullable|integer|min:1',
        ]);

        $user = $request->user();
        $targetJadwals = Jadwal::whereIn('id', $validated['ids'])->get();
        foreach ($targetJadwals as $j) {
            if (! $user->canManageProdi((int) $j->prodi_id)) {
                abort(403, 'Anda tidak memiliki wewenang untuk mengubah jadwal prodi lain.');
            }
        }

        $updateData = [];
        if (! empty($validated['ruangan_id'])) {
            $updateData['ruangan_id'] = $validated['ruangan_id'];
        }
        if (! empty($validated['kapasitas'])) {
            $updateData['kapasitas'] = $validated['kapasitas'];
        }

        if (! empty($updateData)) {
            Jadwal::whereIn('id', $validated['ids'])->update($updateData);
            $detector->detectAll();
        }

        return back()->with('success', count($validated['ids']).' jadwal berhasil diperbarui massal.');
    }

    public function destroy(Jadwal $jadwal, ConflictDetectorService $detector): RedirectResponse
    {
        $user = request()->user();
        if (! $user->canManageProdi((int) $jadwal->prodi_id)) {
            abort(403, 'Anda tidak memiliki wewenang untuk menghapus jadwal di Program Studi ini.');
        }

        $className = $jadwal->nama_kelas;
        $mkName = $jadwal->mataKuliah?->nama_mk ?? $jadwal->raw_mk;
        $jadwal->delete();

        // Rerun conflicts check
        $detector->detectAll();

        return back()->with('success', "Jadwal {$className} ({$mkName}) berhasil dihapus.");
    }

    public function bulkDelete(Request $request, ConflictDetectorService $detector): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:jadwals,id',
        ]);

        $user = $request->user();
        $targetJadwals = Jadwal::whereIn('id', $validated['ids'])->get();
        foreach ($targetJadwals as $j) {
            if (! $user->canManageProdi((int) $j->prodi_id)) {
                abort(403, 'Anda tidak memiliki wewenang untuk menghapus jadwal prodi lain.');
            }
        }

        $count = count($validated['ids']);
        Jadwal::whereIn('id', $validated['ids'])->delete();

        // Rerun conflicts check
        $detector->detectAll();

        return back()->with('success', "{$count} sesi perkuliahan berhasil dihapus.");
    }

    public function bulkStore(Request $request, ConflictDetectorService $detector): RedirectResponse
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'nama_kelas' => 'required|string|max:20',
            'id_kelas_mhs' => 'nullable|string|max:50',
            'sistem_kuliah' => 'required|integer|between:1,3',
            'schedules' => 'required|array|min:1',
            'schedules.*.mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'schedules.*.dosen_id' => 'nullable|exists:dosens,id',
            'schedules.*.ruangan_id' => 'nullable|exists:ruangans,id',
            'schedules.*.hari' => 'required|integer|between:1,7',
            'schedules.*.jam_mulai' => 'required|string',
            'schedules.*.jam_selesai' => 'required|string',
            'schedules.*.kapasitas' => 'required|integer|min:1',
            'schedules.*.kurikulum' => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        if (! $user->canManageProdi((int) $validated['prodi_id'])) {
            abort(403, 'Anda tidak memiliki wewenang untuk menambah jadwal di Program Studi ini.');
        }

        $idKelasMhs = ! empty($validated['id_kelas_mhs']) ? $validated['id_kelas_mhs'] : 'AP';
        $createdCount = 0;

        DB::transaction(function () use ($validated, $idKelasMhs, &$createdCount) {
            $mkIds = collect($validated['schedules'])->pluck('mata_kuliah_id')->unique()->filter();
            $dosenIds = collect($validated['schedules'])->pluck('dosen_id')->unique()->filter();
            $ruanganIds = collect($validated['schedules'])->pluck('ruangan_id')->unique()->filter();

            $mkMap = MataKuliah::whereIn('id', $mkIds)->get()->keyBy('id');
            $dosenMap = Dosen::whereIn('id', $dosenIds)->get()->keyBy('id');
            $ruanganMap = Ruangan::whereIn('id', $ruanganIds)->get()->keyBy('id');

            foreach ($validated['schedules'] as $item) {
                $mk = $mkMap->get($item['mata_kuliah_id']);
                $dosen = ! empty($item['dosen_id']) ? $dosenMap->get($item['dosen_id']) : null;
                $ruangan = ! empty($item['ruangan_id']) ? $ruanganMap->get($item['ruangan_id']) : null;

                $kurikulum = $item['kurikulum'] ?? $mk?->kurikulum;
                $isComplete = (bool) (
                    $item['mata_kuliah_id'] &&
                    ! empty($item['dosen_id']) &&
                    ! empty($item['ruangan_id']) &&
                    ! empty($item['jam_mulai']) &&
                    ! empty($item['jam_selesai'])
                );

                Jadwal::create([
                    'prodi_id' => $validated['prodi_id'],
                    'nama_kelas' => $validated['nama_kelas'],
                    'id_kelas_mhs' => $idKelasMhs,
                    'sistem_kuliah' => $validated['sistem_kuliah'],
                    'mata_kuliah_id' => $item['mata_kuliah_id'],
                    'dosen_id' => $item['dosen_id'] ?? null,
                    'ruangan_id' => $item['ruangan_id'] ?? null,
                    'hari' => (int) $item['hari'],
                    'jam_mulai' => $item['jam_mulai'],
                    'jam_selesai' => $item['jam_selesai'],
                    'kapasitas' => (int) $item['kapasitas'],
                    'kurikulum' => $kurikulum,
                    'raw_mk' => $mk?->nama_mk ?? '',
                    'raw_dosen' => $dosen?->nama ?? '',
                    'raw_ruang' => $ruangan?->nama ?? '',
                    'raw_waktu' => "{$item['jam_mulai']} - {$item['jam_selesai']}",
                    'is_complete' => $isComplete,
                ]);

                $createdCount++;
            }
        });

        // Run conflict detection
        $detector->detectAll();

        return back()->with('success', "Berhasil menambahkan {$createdCount} jadwal perkuliahan untuk kelas '{$validated['nama_kelas']}'.");
    }

    public function sync(Request $request, ScheduleImportService $importer): RedirectResponse
    {
        $user = $request->user();
        if (! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang memiliki wewenang untuk melakukan sinkronisasi jadwal master.');
        }
        $prodi = $request->input('prodi');
        $file = base_path('jadwal semeter ganjil 2026-2027.xlsx');

        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls|max:51200',
            ]);

            $uploaded = $request->file('file');
            $destName = 'jadwal semeter ganjil 2026-2027.xlsx';

            // Backup old file if exists
            if (file_exists(base_path($destName))) {
                @copy(base_path($destName), storage_path('app/backup_'.time().'_'.$destName));
            }

            $uploaded->move(base_path(), $destName);
            $file = base_path($destName);
        }

        try {
            $results = $importer->importFromFile($file, $prodi);
            $details = collect($results)->map(fn ($count, $p) => "{$p}: {$count} kelas")->implode(', ');

            return back()->with('success', "Sinkronisasi jadwal terbaru berhasil diselesaikan! ({$details})");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan sinkronisasi: '.$e->getMessage());
        }
    }

    /**
     * Real-time pre-check endpoint for potential schedule conflicts
     */
    public function checkConflict(Request $request, ConflictDetectorService $detector): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'prodi_id' => 'nullable|integer',
            'dosen_id' => 'nullable|integer',
            'ruangan_id' => 'nullable|integer',
            'hari' => 'required|integer|between:1,7',
            'jam_mulai' => 'required|string',
            'jam_selesai' => 'required|string',
            'nama_kelas' => 'nullable|string',
            'kapasitas' => 'nullable|integer',
        ]);

        $ignoreId = ! empty($validated['id']) ? (int) $validated['id'] : null;
        $result = $detector->checkCandidate($validated, $ignoreId);

        return response()->json($result);
    }
}
