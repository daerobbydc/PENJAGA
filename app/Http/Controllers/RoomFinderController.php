<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Prodi;
use App\Models\Ruangan;
use App\Models\TimeSlot;
use App\Services\ConflictDetectorService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RoomFinderController extends Controller
{
    public function index(Request $request, ConflictDetectorService $detector): Response
    {
        $user = $request->user();

        // Default query params
        $hari = (int) $request->input('hari', 1);
        $jamMulai = $request->input('jam_mulai', '08:00');
        $jamSelesai = $request->input('jam_selesai', '09:30');
        $minKapasitas = (int) $request->input('min_kapasitas', 0);
        $search = $request->input('search', '');
        $filterStatus = $request->input('status', 'all'); // 'all', 'available', 'occupied'

        // Prodis for booking context
        $prodis = Prodi::orderBy('id')->get();
        $defaultProdi = ($user && $user->isAdminProdi() && $user->prodi)
            ? $user->prodi
            : $prodis->first();

        // Preset time slots
        $dbSlots = TimeSlot::where('is_active', true)->orderBy('urutan')->get();
        if ($dbSlots->isNotEmpty()) {
            $presetTimeSlots = $dbSlots->map(fn ($s) => [
                'label' => "{$s->jam_mulai} - {$s->jam_selesai}",
                'mulai' => $s->jam_mulai,
                'selesai' => $s->jam_selesai,
            ])->toArray();
        } else {
            $presetTimeSlots = [
                ['label' => '08:00 - 09:30', 'mulai' => '08:00', 'selesai' => '09:30'],
                ['label' => '08:00 - 10:15', 'mulai' => '08:00', 'selesai' => '10:15'],
                ['label' => '10:00 - 11:30', 'mulai' => '10:00', 'selesai' => '11:30'],
                ['label' => '10:00 - 12:15', 'mulai' => '10:00', 'selesai' => '12:15'],
                ['label' => '10:30 - 12:00', 'mulai' => '10:30', 'selesai' => '12:00'],
                ['label' => '10:30 - 12:45', 'mulai' => '10:30', 'selesai' => '12:45'],
                ['label' => '13:00 - 14:30', 'mulai' => '13:00', 'selesai' => '14:30'],
                ['label' => '13:00 - 15:15', 'mulai' => '13:00', 'selesai' => '15:15'],
                ['label' => '15:30 - 17:00', 'mulai' => '15:30', 'selesai' => '17:00'],
                ['label' => '15:30 - 17:30', 'mulai' => '15:30', 'selesai' => '17:30'],
                ['label' => '18:30 - 19:45', 'mulai' => '18:30', 'selesai' => '19:45'],
                ['label' => '18:30 - 20:15', 'mulai' => '18:30', 'selesai' => '20:15'],
                ['label' => '20:15 - 21:30', 'mulai' => '20:15', 'selesai' => '21:30'],
                ['label' => '20:15 - 22:00', 'mulai' => '20:15', 'selesai' => '22:00'],
            ];
        }

        // Fetch all physical rooms
        $ruangansQuery = Ruangan::query()
            ->whereNotIn('kode_siakad', ['13', '20']) // Skip virtual / online and shared placeholder
            ->orderBy('nama');

        if ($search) {
            $ruangansQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_siakad', 'like', "%{$search}%");
            });
        }

        if ($minKapasitas > 0) {
            $ruangansQuery->where('kapasitas', '>=', $minKapasitas);
        }

        $allRuangans = $ruangansQuery->get();

        // Fetch all schedules for this day with relations
        $daySchedules = Jadwal::with(['mataKuliah', 'dosen', 'prodi'])
            ->where('hari', $hari)
            ->whereNotNull('ruangan_id')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('ruangan_id');

        $roomResults = [];
        $totalAvailable = 0;
        $totalOccupied = 0;

        foreach ($allRuangans as $r) {
            $schedulesForRoom = $daySchedules->get($r->id, collect());

            // Check if there is any overlapping schedule in the requested time range
            $activeClash = null;
            $allOccupationsToday = [];

            foreach ($schedulesForRoom as $s) {
                $mkName = $s->mataKuliah?->nama_mk ?: ($s->raw_mk ?: 'Mata Kuliah');
                $dosenName = $s->dosen?->nama ?: ($s->raw_dosen ?: 'Dosen Belum Ditentukan');

                $occupationInfo = [
                    'id' => $s->id,
                    'nama_kelas' => $s->nama_kelas,
                    'mata_kuliah' => $mkName,
                    'dosen' => $dosenName,
                    'prodi' => $s->prodi?->kode,
                    'prodi_nama' => $s->prodi?->nama,
                    'jam_mulai' => $s->jam_mulai,
                    'jam_selesai' => $s->jam_selesai,
                    'sistem_kuliah' => $s->sistem_kuliah,
                ];

                $allOccupationsToday[] = $occupationInfo;

                if (! $activeClash && $detector->isTimeOverlapping($jamMulai, $jamSelesai, $s->jam_mulai, $s->jam_selesai)) {
                    $activeClash = $occupationInfo;
                }
            }

            $isAvailable = ($activeClash === null);

            if ($isAvailable) {
                $totalAvailable++;
            } else {
                $totalOccupied++;
            }

            // Filter by status if requested
            if ($filterStatus === 'available' && ! $isAvailable) {
                continue;
            }
            if ($filterStatus === 'occupied' && $isAvailable) {
                continue;
            }

            $roomResults[] = [
                'id' => $r->id,
                'nama' => $r->nama,
                'kode_siakad' => $r->kode_siakad,
                'kapasitas' => $r->kapasitas ?: 30,
                'is_available' => $isAvailable,
                'active_clash' => $activeClash,
                'today_schedules' => $allOccupationsToday,
                'today_total_sessions' => count($allOccupationsToday),
            ];
        }

        // Sort: available rooms first, then by room name
        usort($roomResults, function ($a, $b) {
            if ($a['is_available'] !== $b['is_available']) {
                return $a['is_available'] ? -1 : 1;
            }

            return strnatcasecmp($a['nama'], $b['nama']);
        });

        return Inertia::render('RoomFinder/Index', [
            'ruangans' => $roomResults,
            'summary' => [
                'total' => count($allRuangans),
                'available' => $totalAvailable,
                'occupied' => $totalOccupied,
            ],
            'filters' => [
                'hari' => $hari,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'min_kapasitas' => $minKapasitas,
                'search' => $search,
                'status' => $filterStatus,
            ],
            'presetTimeSlots' => $presetTimeSlots,
            'defaultProdi' => $defaultProdi,
            'prodis' => $prodis,
        ]);
    }
}
