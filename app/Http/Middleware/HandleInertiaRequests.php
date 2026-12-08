<?php

namespace App\Http\Middleware;

use App\Models\AppSetting;
use App\Models\PeriodeAkademik;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_superadmin' => $user->isSuperAdmin(),
                    'prodi_id' => $user->prodi_id,
                    'prodi' => $user->prodi ? [
                        'id' => $user->prodi->id,
                        'kode' => $user->prodi->kode,
                        'nama' => $user->prodi->nama,
                    ] : null,
                ] : null,
            ],
            'app_setting' => fn () => AppSetting::current(),
            'active_periode' => fn () => PeriodeAkademik::where('is_active', true)->first(),
            'time_slots' => fn () => TimeSlot::where('is_active', true)
                ->orderBy('urutan')
                ->get(['id', 'nama', 'jam_mulai', 'jam_selesai', 'urutan', 'keterangan']),
            'siakad_slot_waktu' => fn () => [
                '05:00', '06:00', '06:30', '07:00', '08:00', '08:30', '09:00', '09:20', '09:30', '09:40', '09:45',
                '10:00', '10:15', '10:30', '10:40', '10:45', '11:00', '11:15', '11:20', '11:30', '11:40', '11:45',
                '12:00', '12:10', '12:15', '12:30', '12:40', '12:45', '13:00', '13:15', '13:30', '13:50', '14:00',
                '14:15', '14:30', '14:45', '15:00', '15:10', '15:15', '15:30', '16:00', '16:15', '16:30', '17:00',
                '17:15', '17:30', '18:00', '18:20', '18:30', '19:00', '19:15', '19:20', '19:25', '19:30', '19:40',
                '19:45', '20:00', '20:15', '20:20', '20:30', '20:40', '21:00', '21:15', '21:20', '21:25', '21:30',
                '21:40', '21:45', '22:00',
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'info' => fn () => $request->session()->get('info'),
            ],
        ];
    }
}
