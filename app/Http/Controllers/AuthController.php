<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function create(): Response|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('schedules.index');
        }

        return Inertia::render('Auth/Login', [
            'demoAccounts' => [
                [
                    'role_label' => 'Super Admin (BAAK)',
                    'desc' => 'Akses penuh ke semua Prodi',
                    'email' => 'admin@politeknik.ac.id',
                    'password' => 'password',
                    'badge_color' => 'purple',
                ],
                [
                    'role_label' => 'Admin Prodi TREM',
                    'desc' => 'Teknik Rekayasa Elektro Mekanis',
                    'email' => 'admin.trem@politeknik.ac.id',
                    'password' => 'password',
                    'badge_color' => 'blue',
                ],
                [
                    'role_label' => 'Admin Prodi RPL',
                    'desc' => 'Teknologi Rekayasa Perangkat Lunak',
                    'email' => 'admin.rpl@politeknik.ac.id',
                    'password' => 'password',
                    'badge_color' => 'emerald',
                ],
                [
                    'role_label' => 'Admin Prodi BD',
                    'desc' => 'Bisnis Digital',
                    'email' => 'admin.bd@politeknik.ac.id',
                    'password' => 'password',
                    'badge_color' => 'amber',
                ],
                [
                    'role_label' => 'Admin Prodi MRI',
                    'desc' => 'Manajemen Relasi Industri',
                    'email' => 'admin.mri@politeknik.ac.id',
                    'password' => 'password',
                    'badge_color' => 'rose',
                ],
            ],
        ]);
    }

    /**
     * Proses autentikasi login
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = (bool) $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Jika user adalah admin prodi, arahkan langsung ke halaman jadwal prodinya
            if ($user->isAdminProdi() && $user->prodi) {
                return redirect()->intended(route('schedules.index', ['prodi' => $user->prodi->kode]))
                    ->with('success', "Selamat datang kembali, {$user->name}!");
            }

            return redirect()->intended(route('schedules.index'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar.');
    }
}
