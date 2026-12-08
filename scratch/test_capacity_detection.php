<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Ruangan;
use App\Services\ConflictDetectorService;
use Illuminate\Contracts\Console\Kernel;

$detector = new ConflictDetectorService;

// Let's test room capacity check
// Ruangan 1 has kapasitas 30
$r = Ruangan::where('kapasitas', 30)->first();
if ($r) {
    echo "Testing room: {$r->nama} (Kapasitas: {$r->kapasitas})\n";

    // Candidate with 40 students in room with 30 seats
    $res = $detector->checkCandidate([
        'hari' => 1,
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:40',
        'ruangan_id' => $r->id,
        'kapasitas' => 40,
    ]);

    echo 'Has Capacity Warning: '.($res['has_capacity_warning'] ? 'YES' : 'NO')."\n";
    if ($res['capacity_warning']) {
        echo 'Warning Message: '.$res['capacity_warning']['message']."\n";
    }

    // Candidate with 25 students in room with 30 seats
    $res2 = $detector->checkCandidate([
        'hari' => 1,
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:40',
        'ruangan_id' => $r->id,
        'kapasitas' => 25,
    ]);
    echo 'Has Capacity Warning (25 students): '.($res2['has_capacity_warning'] ? 'YES' : 'NO')."\n";
} else {
    echo "No room with 30 capacity found.\n";
}
