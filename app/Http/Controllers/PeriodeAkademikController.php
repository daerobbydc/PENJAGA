<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PeriodeAkademikController extends Controller
{
    /**
     * Tampilkan halaman manajemen Periode Akademik & Tahun Ajaran
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berhak mengakses dan mengelola Periode Akademik.');
        }

        $search = $request->input('search', '');

        $query = PeriodeAkademik::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('tahun_ajaran', 'like', "%{$search}%")
                    ->orWhere('semester', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $periodes = $query->orderBy('is_active', 'desc')
            ->orderBy('tahun_ajaran', 'desc')
            ->orderBy('semester', 'asc')
            ->get();

        $activePeriode = PeriodeAkademik::where('is_active', true)->first();

        $stats = [
            'total_periode' => PeriodeAkademik::count(),
            'active_periode_name' => $activePeriode ? $activePeriode->nama : 'Belum Ada Periode Aktif',
            'total_locked' => PeriodeAkademik::where('is_locked', true)->count(),
            'total_unlocked' => PeriodeAkademik::where('is_locked', false)->count(),
        ];

        return Inertia::render('Periode/Index', [
            'isSuperAdmin' => $request->user()?->isSuperAdmin() ?? false,
            'periodes' => $periodes,
            'filters' => [
                'search' => $search,
            ],
            'stats' => $stats,
        ]);
    }

    /**
     * Simpan periode akademik baru
     */
    public function store(Request $request)
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berwenang mengubah konfigurasi Periode Akademik.');
        }

        $request->validate([
            'tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap,Antara',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'boolean',
            'is_locked' => 'boolean',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $nama = trim($request->tahun_ajaran).' '.trim($request->semester);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            PeriodeAkademik::where('is_active', true)->update(['is_active' => false]);
        }

        // Jika ini adalah periode pertama yang dibuat, otomatis jadikan aktif
        if (PeriodeAkademik::count() === 0) {
            $isActive = true;
        }

        PeriodeAkademik::create([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'nama' => $nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $isActive,
            'is_locked' => $request->boolean('is_locked'),
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', "Periode Akademik '{$nama}' berhasil ditambahkan.");
    }

    /**
     * Perbarui data periode akademik
     */
    public function update(Request $request, PeriodeAkademik $periode)
    {
        $user = $request->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berwenang mengubah konfigurasi Periode Akademik.');
        }

        $request->validate([
            'tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap,Antara',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'boolean',
            'is_locked' => 'boolean',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $nama = trim($request->tahun_ajaran).' '.trim($request->semester);

        $isActive = $request->boolean('is_active');
        if ($isActive && ! $periode->is_active) {
            PeriodeAkademik::where('is_active', true)->where('id', '!=', $periode->id)->update(['is_active' => false]);
        }

        $periode->update([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'nama' => $nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $isActive,
            'is_locked' => $request->boolean('is_locked'),
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', "Periode Akademik '{$nama}' berhasil diperbarui.");
    }

    /**
     * Hapus periode akademik
     */
    public function destroy(PeriodeAkademik $periode)
    {
        $user = request()->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berwenang mengubah konfigurasi Periode Akademik.');
        }

        if ($periode->is_active) {
            return redirect()->back()->with('error', 'Periode akademik yang sedang aktif tidak dapat dihapus. Silakan aktifkan periode lain terlebih dahulu.');
        }

        $nama = $periode->nama;
        $periode->delete();

        return redirect()->back()->with('success', "Periode Akademik '{$nama}' berhasil dihapus.");
    }

    /**
     * Setel periode sebagai periode aktif utama
     */
    public function setActive(PeriodeAkademik $periode)
    {
        $user = request()->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berwenang mengubah konfigurasi Periode Akademik.');
        }

        PeriodeAkademik::where('is_active', true)->update(['is_active' => false]);
        $periode->update(['is_active' => true]);

        return redirect()->back()->with('success', "Periode Akademik '{$periode->nama}' berhasil ditetapkan sebagai Periode Aktif Utama.");
    }

    /**
     * Buka / Kunci periode akademik
     */
    public function toggleLock(PeriodeAkademik $periode)
    {
        $user = request()->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin (BAAK) yang berwenang mengubah konfigurasi Periode Akademik.');
        }

        $newStatus = ! $periode->is_locked;
        $periode->update(['is_locked' => $newStatus]);

        $statusText = $newStatus ? 'dikunci (arsip read-only)' : 'dibuka kuncinya';

        return redirect()->back()->with('success', "Periode Akademik '{$periode->nama}' berhasil {$statusText}.");
    }
}
