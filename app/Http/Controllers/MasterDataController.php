<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\DosenAlias;
use App\Models\Jadwal;
use App\Models\KelasKuliah;
use App\Models\PeriodeAkademik;
use App\Models\Prodi;
use App\Models\Ruangan;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\TextHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MasterDataController extends Controller
{
    /**
     * Display Master Data index with tabs for Dosen, Ruangan, Slot Waktu, Prodi, Kelas, and Periode
     */
    public function index(Request $request): Response|RedirectResponse
    {
        $tab = $request->query('tab', 'dosen');
        if ($tab === 'periode') {
            return redirect()->route('periode.index');
        }
        if (! in_array($tab, ['dosen', 'ruangan', 'slot-waktu', 'prodi', 'kelas'])) {
            $tab = 'dosen';
        }

        $search = trim($request->query('search', ''));
        $dosenFilter = $request->query('dosen_filter', 'all');
        $prodiFilter = $request->query('prodi_filter', 'all');
        $semesterFilter = $request->query('semester_filter', 'all');

        // Query Dosen
        $dosenQuery = Dosen::with(['aliases' => function ($q) {
            $q->orderBy('alias_name');
        }])->withCount('jadwals');

        if ($search !== '' && $tab === 'dosen') {
            $cleanSearch = TextHelper::clean($search);
            $dosenQuery->where(function ($q) use ($search, $cleanSearch) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('clean_nama', 'like', "%{$cleanSearch}%")
                    ->orWhereHas('aliases', function ($aq) use ($search, $cleanSearch) {
                        $aq->where('alias_name', 'like', "%{$search}%")
                            ->orWhere('clean_alias', 'like', "%{$cleanSearch}%");
                    });
            });
        }

        if ($dosenFilter === 'scheduled') {
            $dosenQuery->has('jadwals');
        } elseif ($dosenFilter === 'unscheduled') {
            $dosenQuery->doesntHave('jadwals');
        }

        $dosens = $dosenQuery->orderBy('nama', 'asc')->paginate(15)->withQueryString();

        // Query Ruangan
        $ruanganQuery = Ruangan::withCount('jadwals');
        if ($search !== '' && $tab === 'ruangan') {
            $ruanganQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_siakad', 'like', "%{$search}%");
            });
        }
        $ruangans = $ruanganQuery->orderBy('nama', 'asc')->paginate(15)->withQueryString();

        // Query Slot Waktu
        $timeSlots = TimeSlot::orderBy('urutan', 'asc')->get();

        // Query Prodi
        $prodiQuery = Prodi::withCount(['mataKuliahs', 'jadwals']);
        if ($search !== '' && $tab === 'prodi') {
            $prodiQuery->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('jenjang', 'like', "%{$search}%");
            });
        }
        $prodis = $prodiQuery->orderBy('kode', 'asc')->get();
        $allProdis = Prodi::orderBy('kode', 'asc')->get(['id', 'kode', 'nama', 'jenjang']);

        // Query Kelas Kuliah
        $kelasQuery = KelasKuliah::with(['prodi'])->withCount('jadwals');
        if ($search !== '' && $tab === 'kelas') {
            $kelasQuery->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('id_kelas_mhs', 'like', "%{$search}%")
                    ->orWhere('sistem_kuliah', 'like', "%{$search}%");
            });
        }

        $user = $request->user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        if (! $isSuperAdmin && $user && $user->prodi_id) {
            $prodiFilter = (string) $user->prodi_id;
            $kelasQuery->where('prodi_id', (int) $user->prodi_id);
        } elseif ($prodiFilter !== 'all') {
            $kelasQuery->where('prodi_id', (int) $prodiFilter);
        }
        if ($semesterFilter !== 'all') {
            $kelasQuery->where('semester', (int) $semesterFilter);
        }
        $kelases = $kelasQuery->orderBy('prodi_id')->orderBy('semester')->orderBy('nama_kelas')->paginate(15)->withQueryString();

        // Overall Master Statistics (5 Core Entities)
        $stats = [
            'total_dosen' => Dosen::count(),
            'dosen_with_jadwal' => Dosen::has('jadwals')->count(),
            'total_ruangan' => Ruangan::count(),
            'total_kapasitas' => (int) Ruangan::sum('kapasitas'),
            'total_slot' => TimeSlot::count(),
            'active_slot' => TimeSlot::where('is_active', true)->count(),
            'total_prodi' => Prodi::count(),
            'total_kelas' => KelasKuliah::count(),
        ];

        return Inertia::render('Master/Index', [
            'activeTab' => $tab,
            'isSuperAdmin' => $isSuperAdmin,
            'filters' => [
                'search' => $search,
                'dosen_filter' => $dosenFilter,
                'prodi_filter' => $prodiFilter,
                'semester_filter' => $semesterFilter,
            ],
            'dosens' => $dosens,
            'ruangans' => $ruangans,
            'timeSlots' => $timeSlots,
            'prodis' => $prodis,
            'allProdis' => $allProdis,
            'kelases' => $kelases,
            'stats' => $stats,
        ]);
    }

    // ==========================================
    // DOSEN CRUD METHODS
    // ==========================================

    public function storeDosen(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menambah data dosen baru.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50|unique:dosens,nip',
            'alias' => 'nullable|string|max:255',
        ]);

        $nama = trim($validated['nama']);
        $nip = trim($validated['nip'] ?? '');

        if ($nip === '') {
            $lastId = Dosen::max('id') ?? 0;
            $nip = 'DSN-'.str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
        }

        $dosen = Dosen::create([
            'nip' => $nip,
            'nama' => $nama,
            'clean_nama' => TextHelper::clean($nama),
        ]);

        if (! empty($validated['alias'])) {
            DosenAlias::create([
                'alias_name' => trim($validated['alias']),
                'clean_alias' => TextHelper::clean($validated['alias']),
                'target_dosen_id' => $dosen->id,
            ]);
        }

        return back()->with('success', "Dosen '{$dosen->nama}' (NIP: {$dosen->nip}) berhasil ditambahkan.");
    }

    public function updateDosen(Request $request, Dosen $dosen): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengubah data dosen.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => "required|string|max:50|unique:dosens,nip,{$dosen->id}",
        ]);

        $nama = trim($validated['nama']);

        $dosen->update([
            'nama' => $nama,
            'nip' => trim($validated['nip']),
            'clean_nama' => TextHelper::clean($nama),
        ]);

        return back()->with('success', "Data dosen '{$dosen->nama}' berhasil diperbarui.");
    }

    public function destroyDosen(Dosen $dosen): RedirectResponse
    {
        $user = request()->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menghapus data dosen.');
        }

        $jadwalCount = $dosen->jadwals()->count();
        if ($jadwalCount > 0) {
            return back()->with('error', "Dosen '{$dosen->nama}' tidak dapat dihapus karena masih memiliki {$jadwalCount} jadwal perkuliahan aktif. Kosongkan atau ubah jadwal terkait terlebih dahulu.");
        }

        $nama = $dosen->nama;
        $dosen->aliases()->delete();
        $dosen->delete();

        return back()->with('success', "Dosen '{$nama}' berhasil dihapus.");
    }

    public function storeDosenAlias(Request $request, Dosen $dosen): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menambah alias dosen.');
        }

        $validated = $request->validate([
            'alias_name' => 'required|string|max:255',
        ]);

        $aliasName = trim($validated['alias_name']);

        // Check if alias already exists for this lecturer
        $exists = $dosen->aliases()->where('alias_name', $aliasName)->exists();
        if ($exists) {
            return back()->with('error', "Alias '{$aliasName}' sudah terdaftar untuk dosen ini.");
        }

        $dosen->aliases()->create([
            'alias_name' => $aliasName,
            'clean_alias' => TextHelper::clean($aliasName),
        ]);

        return back()->with('success', "Alias '{$aliasName}' berhasil ditambahkan untuk dosen {$dosen->nama}.");
    }

    public function destroyDosenAlias(DosenAlias $alias): RedirectResponse
    {
        $user = request()->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menghapus alias dosen.');
        }

        $name = $alias->alias_name;
        $alias->delete();

        return back()->with('success', "Alias '{$name}' berhasil dihapus.");
    }

    // ==========================================
    // RUANGAN CRUD METHODS
    // ==========================================

    public function storeRuangan(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menambah ruangan kuliah baru.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode_siakad' => 'required|string|max:50|unique:ruangans,kode_siakad',
            'kapasitas' => 'required|integer|min:1|max:500',
        ]);

        $ruangan = Ruangan::create([
            'nama' => trim($validated['nama']),
            'kode_siakad' => strtoupper(trim($validated['kode_siakad'])),
            'kapasitas' => (int) $validated['kapasitas'],
        ]);

        return back()->with('success', "Ruang kuliah '{$ruangan->nama}' ({$ruangan->kode_siakad}) berhasil ditambahkan.");
    }

    public function updateRuangan(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengubah data ruangan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode_siakad' => "required|string|max:50|unique:ruangans,kode_siakad,{$ruangan->id}",
            'kapasitas' => 'required|integer|min:1|max:500',
        ]);

        $ruangan->update([
            'nama' => trim($validated['nama']),
            'kode_siakad' => strtoupper(trim($validated['kode_siakad'])),
            'kapasitas' => (int) $validated['kapasitas'],
        ]);

        return back()->with('success', "Ruang kuliah '{$ruangan->nama}' berhasil diperbarui.");
    }

    public function destroyRuangan(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menghapus ruangan.');
        }

        $jadwalCount = $ruangan->jadwals()->count();
        if ($jadwalCount > 0) {
            return back()->with('error', "Ruangan '{$ruangan->nama}' tidak dapat dihapus karena masih digunakan oleh {$jadwalCount} jadwal perkuliahan. Hapus atau pindahkan jadwal ruangan ini terlebih dahulu.");
        }

        $nama = $ruangan->nama;
        $ruangan->delete();

        return back()->with('success', "Ruang kuliah '{$nama}' berhasil dihapus.");
    }

    // ==========================================
    // TIME SLOT CRUD METHODS
    // ==========================================

    public function storeSlot(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengelola slot waktu perkuliahan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jam_mulai' => 'required|regex:/^\d{2}:\d{2}$/',
            'jam_selesai' => 'required|regex:/^\d{2}:\d{2}$/',
            'urutan' => 'nullable|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $urutan = ! empty($validated['urutan']) ? (int) $validated['urutan'] : ((TimeSlot::max('urutan') ?? 0) + 1);

        $slot = TimeSlot::create([
            'nama' => trim($validated['nama']),
            'jam_mulai' => trim($validated['jam_mulai']),
            'jam_selesai' => trim($validated['jam_selesai']),
            'urutan' => $urutan,
            'is_active' => $request->boolean('is_active', true),
            'keterangan' => ! empty($validated['keterangan']) ? trim($validated['keterangan']) : null,
        ]);

        return back()->with('success', "Slot waktu '{$slot->nama}' ({$slot->jam_mulai} - {$slot->jam_selesai}) berhasil ditambahkan.");
    }

    public function updateSlot(Request $request, TimeSlot $slot): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengelola slot waktu perkuliahan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jam_mulai' => 'required|regex:/^\d{2}:\d{2}$/',
            'jam_selesai' => 'required|regex:/^\d{2}:\d{2}$/',
            'urutan' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $slot->update([
            'nama' => trim($validated['nama']),
            'jam_mulai' => trim($validated['jam_mulai']),
            'jam_selesai' => trim($validated['jam_selesai']),
            'urutan' => (int) $validated['urutan'],
            'is_active' => $request->boolean('is_active', true),
            'keterangan' => ! empty($validated['keterangan']) ? trim($validated['keterangan']) : null,
        ]);

        return back()->with('success', "Slot waktu '{$slot->nama}' berhasil diperbarui.");
    }

    public function destroySlot(Request $request, TimeSlot $slot): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menghapus slot waktu.');
        }

        $nama = $slot->nama;
        $slot->delete();

        return back()->with('success', "Slot waktu '{$nama}' berhasil dihapus.");
    }

    public function toggleSlot(Request $request, TimeSlot $slot): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengubah status slot waktu.');
        }

        $slot->is_active = ! $slot->is_active;
        $slot->save();

        $statusText = $slot->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Slot waktu '{$slot->nama}' berhasil {$statusText}.");
    }

    // ==========================================
    // PROGRAM STUDI (PRODI) CRUD METHODS
    // ==========================================

    public function storeProdi(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menambah program studi baru.');
        }

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:prodis,kode',
            'nama' => 'required|string|max:255',
            'jenjang' => 'required|string|max:20',
            'template_filename' => 'nullable|string|max:255',
        ]);

        $kode = strtoupper(trim($validated['kode']));

        $prodi = Prodi::create([
            'kode' => $kode,
            'nama' => trim($validated['nama']),
            'jenjang' => trim($validated['jenjang']),
            'template_filename' => ! empty($validated['template_filename']) ? trim($validated['template_filename']) : null,
        ]);

        return back()->with('success', "Program Studi '{$prodi->nama}' ({$prodi->kode}) berhasil ditambahkan.");
    }

    public function updateProdi(Request $request, Prodi $prodi): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengubah data program studi.');
        }

        $validated = $request->validate([
            'kode' => "required|string|max:20|unique:prodis,kode,{$prodi->id}",
            'nama' => 'required|string|max:255',
            'jenjang' => 'required|string|max:20',
            'template_filename' => 'nullable|string|max:255',
        ]);

        $prodi->update([
            'kode' => strtoupper(trim($validated['kode'])),
            'nama' => trim($validated['nama']),
            'jenjang' => trim($validated['jenjang']),
            'template_filename' => ! empty($validated['template_filename']) ? trim($validated['template_filename']) : null,
        ]);

        return back()->with('success', "Data Program Studi '{$prodi->nama}' berhasil diperbarui.");
    }

    public function destroyProdi(Request $request, Prodi $prodi): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menghapus program studi.');
        }

        // Integrity check: Active schedules
        $jadwalCount = $prodi->jadwals()->count();
        if ($jadwalCount > 0) {
            return back()->with('error', "Program Studi '{$prodi->nama}' ({$prodi->kode}) tidak dapat dihapus karena masih memiliki {$jadwalCount} jadwal perkuliahan aktif. Hapus atau pindahkan jadwal prodi ini terlebih dahulu.");
        }

        // Integrity check: Active curriculum courses
        $mkCount = $prodi->mataKuliahs()->count();
        if ($mkCount > 0) {
            return back()->with('error', "Program Studi '{$prodi->nama}' ({$prodi->kode}) tidak dapat dihapus karena masih memiliki {$mkCount} mata kuliah di kurikulum. Kosongkan kurikulum prodi ini terlebih dahulu.");
        }

        // Integrity check: Assigned users
        $userCount = User::where('prodi_id', $prodi->id)->count();
        if ($userCount > 0) {
            return back()->with('error', "Program Studi '{$prodi->nama}' ({$prodi->kode}) masih terhubung dengan {$userCount} akun pengguna admin prodi. Alihkan akun tersebut terlebih dahulu.");
        }

        $nama = $prodi->nama;
        $kode = $prodi->kode;
        $prodi->delete();

        return back()->with('success', "Program Studi '{$nama}' ({$kode}) berhasil dihapus.");
    }

    // ==========================================
    // KELAS KULIAH (ROMBEL) CRUD METHODS
    // ==========================================

    public function storeKelas(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'nama_kelas' => 'required|string|max:5',
            'semester' => 'required|integer|min:1|max:14',
            'id_kelas_mhs' => 'nullable|string|max:20',
            'sistem_kuliah' => 'required|integer|between:1,3',
            'jumlah_mahasiswa' => 'required|integer|min:1|max:500',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $prodiId = (int) $validated['prodi_id'];
        if (! $isSuperAdmin && (! $user || (int) $user->prodi_id !== $prodiId)) {
            return back()->with('error', 'Anda hanya berhak mengelola rombel kelas untuk program studi Anda.');
        }

        $namaKelas = trim($validated['nama_kelas']);

        // Check unique per prodi
        $exists = KelasKuliah::where('prodi_id', $prodiId)
            ->where('nama_kelas', $namaKelas)
            ->exists();

        if ($exists) {
            return back()->with('error', "Kelas '{$namaKelas}' sudah terdaftar pada program studi ini.");
        }

        $kelas = KelasKuliah::create([
            'prodi_id' => $prodiId,
            'nama_kelas' => $namaKelas,
            'semester' => (int) $validated['semester'],
            'id_kelas_mhs' => ! empty($validated['id_kelas_mhs']) ? trim($validated['id_kelas_mhs']) : 'AP',
            'sistem_kuliah' => (int) $validated['sistem_kuliah'],
            'jumlah_mahasiswa' => (int) $validated['jumlah_mahasiswa'],
            'keterangan' => ! empty($validated['keterangan']) ? trim($validated['keterangan']) : null,
        ]);

        // Sync kapasitas to existing schedules for this class & prodi
        Jadwal::where('prodi_id', $kelas->prodi_id)
            ->where('nama_kelas', $kelas->nama_kelas)
            ->update([
                'kapasitas' => $kelas->jumlah_mahasiswa,
                'sistem_kuliah' => $kelas->sistem_kuliah,
            ]);

        return back()->with('success', "Kelas kuliah '{$kelas->nama_kelas}' ({$kelas->jumlah_mahasiswa} mahasiswa) berhasil ditambahkan.");
    }

    public function updateKelas(Request $request, KelasKuliah $kelas): RedirectResponse
    {
        $user = $request->user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'nama_kelas' => 'required|string|max:5',
            'semester' => 'required|integer|min:1|max:14',
            'id_kelas_mhs' => 'nullable|string|max:20',
            'sistem_kuliah' => 'required|integer|between:1,3',
            'jumlah_mahasiswa' => 'required|integer|min:1|max:500',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $prodiId = (int) $validated['prodi_id'];
        if (! $isSuperAdmin && (! $user || (int) $user->prodi_id !== (int) $kelas->prodi_id)) {
            return back()->with('error', 'Anda hanya berhak mengelola rombel kelas untuk program studi Anda.');
        }

        $namaKelas = trim($validated['nama_kelas']);

        // Check unique per prodi excluding current
        $exists = KelasKuliah::where('prodi_id', $prodiId)
            ->where('nama_kelas', $namaKelas)
            ->where('id', '!=', $kelas->id)
            ->exists();

        if ($exists) {
            return back()->with('error', "Kelas '{$namaKelas}' sudah terdaftar pada program studi ini.");
        }

        $oldNama = $kelas->nama_kelas;
        $oldProdiId = $kelas->prodi_id;

        $kelas->update([
            'prodi_id' => $prodiId,
            'nama_kelas' => $namaKelas,
            'semester' => (int) $validated['semester'],
            'id_kelas_mhs' => ! empty($validated['id_kelas_mhs']) ? trim($validated['id_kelas_mhs']) : 'AP',
            'sistem_kuliah' => (int) $validated['sistem_kuliah'],
            'jumlah_mahasiswa' => (int) $validated['jumlah_mahasiswa'],
            'keterangan' => ! empty($validated['keterangan']) ? trim($validated['keterangan']) : null,
        ]);

        // Sync to existing Jadwals: update name/prodi if changed, and update kapasitas & sistem_kuliah
        $syncQuery = Jadwal::where('prodi_id', $oldProdiId)->where('nama_kelas', $oldNama);
        $syncQuery->update([
            'nama_kelas' => $kelas->nama_kelas,
            'prodi_id' => $kelas->prodi_id,
            'kapasitas' => $kelas->jumlah_mahasiswa,
            'sistem_kuliah' => $kelas->sistem_kuliah,
        ]);

        return back()->with('success', "Data kelas '{$kelas->nama_kelas}' berhasil diperbarui dan kapasitas ({$kelas->jumlah_mahasiswa} mhs) telah disinkronkan ke seluruh jadwal.");
    }

    public function destroyKelas(Request $request, KelasKuliah $kelas): RedirectResponse
    {
        $user = $request->user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        if (! $isSuperAdmin && (! $user || (int) $user->prodi_id !== (int) $kelas->prodi_id)) {
            return back()->with('error', 'Anda hanya berhak mengelola rombel kelas untuk program studi Anda.');
        }

        // Integrity check: Active schedules
        $jadwalCount = $kelas->jadwals()->count();
        if ($jadwalCount > 0) {
            return back()->with('error', "Kelas '{$kelas->nama_kelas}' tidak dapat dihapus karena masih digunakan pada {$jadwalCount} jadwal perkuliahan aktif. Hapus atau pindahkan jadwal terkait terlebih dahulu.");
        }

        $nama = $kelas->nama_kelas;
        $kelas->delete();

        return back()->with('success', "Kelas '{$nama}' berhasil dihapus.");
    }

    // ==========================================
    // PERIODE AKADEMIK CRUD & TOGGLE METHODS
    // ==========================================

    public function storePeriode(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menambah periode akademik.');
        }

        $validated = $request->validate([
            'tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap,Antara',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
            'is_locked' => 'nullable|boolean',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $tahunAjaran = trim($validated['tahun_ajaran']);
        $semester = $validated['semester'];
        $nama = "{$tahunAjaran} {$semester}";

        $exists = PeriodeAkademik::where('tahun_ajaran', $tahunAjaran)
            ->where('semester', $semester)
            ->exists();

        if ($exists) {
            return back()->with('error', "Periode akademik '{$nama}' sudah terdaftar.");
        }

        $isActive = ! empty($validated['is_active']);
        if ($isActive) {
            PeriodeAkademik::query()->update(['is_active' => false]);
        }

        $periode = PeriodeAkademik::create([
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'nama' => $nama,
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'is_active' => $isActive,
            'is_locked' => ! empty($validated['is_locked']),
            'keterangan' => ! empty($validated['keterangan']) ? trim($validated['keterangan']) : null,
        ]);

        return back()->with('success', "Periode akademik '{$periode->nama}' berhasil ditambahkan.".($isActive ? ' Ditetapkan sebagai periode aktif.' : ''));
    }

    public function updatePeriode(Request $request, PeriodeAkademik $periode): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak memperbarui periode akademik.');
        }

        $validated = $request->validate([
            'tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap,Antara',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
            'is_locked' => 'nullable|boolean',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $tahunAjaran = trim($validated['tahun_ajaran']);
        $semester = $validated['semester'];
        $nama = "{$tahunAjaran} {$semester}";

        $exists = PeriodeAkademik::where('tahun_ajaran', $tahunAjaran)
            ->where('semester', $semester)
            ->where('id', '!=', $periode->id)
            ->exists();

        if ($exists) {
            return back()->with('error', "Periode akademik '{$nama}' sudah terdaftar pada data lain.");
        }

        $isActive = ! empty($validated['is_active']);
        if ($isActive && ! $periode->is_active) {
            PeriodeAkademik::query()->update(['is_active' => false]);
        }

        $periode->update([
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'nama' => $nama,
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'is_active' => $isActive,
            'is_locked' => ! empty($validated['is_locked']),
            'keterangan' => ! empty($validated['keterangan']) ? trim($validated['keterangan']) : null,
        ]);

        return back()->with('success', "Periode akademik '{$periode->nama}' berhasil diperbarui.");
    }

    public function destroyPeriode(Request $request, PeriodeAkademik $periode): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menghapus periode akademik.');
        }

        if ($periode->is_active) {
            return back()->with('error', "Periode akademik '{$periode->nama}' sedang aktif dan tidak dapat dihapus. Aktifkan periode lain terlebih dahulu.");
        }

        $nama = $periode->nama;
        $periode->delete();

        return back()->with('success', "Periode akademik '{$nama}' berhasil dihapus.");
    }

    public function setActivePeriode(Request $request, PeriodeAkademik $periode): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak menetapkan periode aktif.');
        }

        PeriodeAkademik::query()->update(['is_active' => false]);
        $periode->update(['is_active' => true]);

        return back()->with('success', "Periode akademik '{$periode->nama}' sekarang ditetapkan sebagai Periode Aktif.");
    }

    public function toggleLockPeriode(Request $request, PeriodeAkademik $periode): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berhak mengunci/membuka periode akademik.');
        }

        $newLocked = ! $periode->is_locked;
        $periode->update(['is_locked' => $newLocked]);

        $msg = $newLocked
            ? "Periode '{$periode->nama}' berhasil dikunci/diarsipkan."
            : "Kunci periode '{$periode->nama}' berhasil dibuka kembali.";

        return back()->with('success', $msg);
    }
}
