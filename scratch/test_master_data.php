<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterDataController;
use App\Models\Dosen;
use App\Models\Ruangan;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

echo '=== 1. TEST TIME SLOTS ==='.PHP_EOL;
$countSlots = TimeSlot::count();
echo "Current TimeSlots count: {$countSlots}".PHP_EOL;
assert($countSlots >= 7, 'Expected at least 7 time slots');
$firstSlot = TimeSlot::orderBy('urutan')->first();
echo "First slot: {$firstSlot->nama} ({$firstSlot->jam_mulai} - {$firstSlot->jam_selesai}, {$firstSlot->durasi_menit} menit, active: ".($firstSlot->is_active ? 'yes' : 'no').')'.PHP_EOL;

echo PHP_EOL.'=== 2. TEST DOSEN SAFE DELETE ==='.PHP_EOL;
// Find a lecturer with active schedules
$activeDosen = Dosen::has('jadwals')->first();
if ($activeDosen) {
    echo "Found active lecturer: {$activeDosen->nama} with {$activeDosen->jadwals()->count()} schedules.".PHP_EOL;
    $controller = new MasterDataController;
    $resp = $controller->destroyDosen($activeDosen);
    $session = session()->all();
    echo 'Deletion attempt on scheduled lecturer: '.($session['error'] ?? 'No error').PHP_EOL;
    assert(isset($session['error']), 'Expected error blocking deletion of lecturer with schedules');
}

echo PHP_EOL.'=== 3. TEST RUANGAN SAFE DELETE ==='.PHP_EOL;
$activeRuangan = Ruangan::has('jadwals')->first();
if ($activeRuangan) {
    echo "Found active room: {$activeRuangan->nama} ({$activeRuangan->kode_siakad}) with {$activeRuangan->jadwals()->count()} schedules.".PHP_EOL;
    $superadmin = User::where('role', 'superadmin')->first();
    $req = Request::create('/master/ruangan/'.$activeRuangan->id, 'DELETE');
    $req->setUserResolver(fn () => $superadmin);
    $controller = new MasterDataController;
    $resp = $controller->destroyRuangan($req, $activeRuangan);
    $session = session()->all();
    echo 'Deletion attempt on scheduled room: '.($session['error'] ?? 'No error').PHP_EOL;
    assert(isset($session['error']), 'Expected error blocking deletion of room with schedules');
}

echo PHP_EOL.'=== 4. TEST CREATE, UPDATE & DELETE UNSCHEDULED DOSEN ==='.PHP_EOL;
$newDosenReq = Request::create('/master/dosen', 'POST', [
    'nama' => 'Dosen Uji Coba Master Data, M.Kom.',
    'nip' => 'DSN-TEST-999',
    'alias' => 'Pak Uji Coba',
]);
$controller = new MasterDataController;
$controller->storeDosen($newDosenReq);
$createdDosen = Dosen::where('nip', 'DSN-TEST-999')->first();
assert($createdDosen !== null, 'Created dosen should exist');
echo "Dosen created: {$createdDosen->nama} (Aliases: ".$createdDosen->aliases()->count().')'.PHP_EOL;

// Update dosen
$updateReq = Request::create('/master/dosen/'.$createdDosen->id, 'PUT', [
    'nama' => 'Dr. Dosen Uji Coba Master Data, M.Kom.',
    'nip' => 'DSN-TEST-999',
]);
$controller->updateDosen($updateReq, $createdDosen);
$createdDosen->refresh();
assert($createdDosen->nama === 'Dr. Dosen Uji Coba Master Data, M.Kom.', 'Dosen name should be updated');
echo "Dosen updated: {$createdDosen->nama}".PHP_EOL;

// Delete dosen
$delResp = $controller->destroyDosen($createdDosen);
$checkDosen = Dosen::where('nip', 'DSN-TEST-999')->first();
assert($checkDosen === null, 'Dosen should be deleted');
echo 'Dosen deleted successfully without schedule conflict!'.PHP_EOL;

echo PHP_EOL.'=== ALL BACKEND CHECKS PASSED! ==='.PHP_EOL;
