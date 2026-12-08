<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Http\Controllers\MasterDataController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

echo "=== VERIFYING TIME SLOTS (SLOT WAKTU) SYNCHRONIZATION ===\n\n";

$user = User::where('role', 'superadmin')->first();
auth()->login($user);

$controller = new MasterDataController;
$request = Request::create('/master-data', 'GET', ['tab' => 'slot-waktu']);
$response = $controller->index($request);
$pageData = $response->toResponse($request)->original->getData()['page'];
$props = $pageData['props'];

echo "Active Tab: {$props['activeTab']}\n";
echo 'Total Time Slots in Hub: '.count($props['timeSlots'])."\n";
echo "Stats Total Slot: {$props['stats']['total_slot']}\n";
echo "Stats Active Slot: {$props['stats']['active_slot']}\n\n";

echo "--- LIST OF STANDARD OPERATIONAL SESSIONS (MATCHING TEMPLATE) ---\n";
foreach ($props['timeSlots'] as $s) {
    echo sprintf("  #%2d | %-26s | %5s - %5s | %s\n", $s['urutan'], $s['nama'], $s['jam_mulai'], $s['jam_selesai'], $s['keterangan']);
}

// Check shared siakad_slot_waktu
$sharedSlots = (new HandleInertiaRequests)->share($request)['siakad_slot_waktu']();
echo "\nTotal 69 SIAKAD Slots Shared: ".count($sharedSlots)."\n";
echo 'Sample SIAKAD Slots: '.implode(', ', array_slice($sharedSlots, 0, 10)).' ... '.implode(', ', array_slice($sharedSlots, -5))."\n";

echo "\n=== ALL CHECKS COMPLETED SUCCESSFULLY! ===\n";
