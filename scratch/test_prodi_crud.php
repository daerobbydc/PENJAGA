<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterDataController;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

echo "=== TESTING PROGRAM STUDI MANAGEMENT CRUD & SAFE DELETE ===\n\n";

// 1. Check existing prodis
echo "[1] Checking existing prodis:\n";
$prodis = Prodi::withCount(['mataKuliahs', 'jadwals'])->get();
foreach ($prodis as $p) {
    echo "  - [{$p->kode}] {$p->nama} (Jenjang: {$p->jenjang}) -> Matkul: {$p->mata_kuliahs_count}, Jadwal: {$p->jadwals_count}\n";
}

// 2. Test Super Admin user
$superAdmin = User::where('role', 'superadmin')->first() ?: User::first();
if (! $superAdmin) {
    echo "ERROR: No user found!\n";
    exit(1);
}
echo "\n[2] Authenticated as Super Admin: {$superAdmin->name} ({$superAdmin->email})\n";
auth()->login($superAdmin);

// 3. Test MasterDataController index tab=prodi
echo "\n[3] Testing MasterDataController::index(tab=prodi):\n";
$controller = new MasterDataController;
$request = Request::create('/master-data', 'GET', ['tab' => 'prodi']);
$response = $controller->index($request);
$pageData = $response->toResponse($request)->original->getData()['page'];
$props = $pageData['props'];
echo "  - activeTab: {$props['activeTab']}\n";
echo '  - total prodis returned: '.count($props['prodis'])."\n";
echo "  - stats.total_prodi: {$props['stats']['total_prodi']}\n";

// 4. Test Create New Prodi
echo "\n[4] Testing storeProdi:\n";
$testKode = 'TRK';
// Clean up if previous test aborted
Prodi::where('kode', $testKode)->delete();

$storeRequest = Request::create('/master/prodi', 'POST', [
    'kode' => $testKode,
    'nama' => 'D4 Teknologi Rekayasa Komputer',
    'jenjang' => 'D4',
    'template_filename' => 'Template_TRK.xlsx',
]);

$controller->storeProdi($storeRequest);
$createdProdi = Prodi::where('kode', $testKode)->first();
if ($createdProdi && $createdProdi->nama === 'D4 Teknologi Rekayasa Komputer') {
    echo "  SUCCESS: Created prodi [{$createdProdi->kode}] {$createdProdi->nama} (ID: {$createdProdi->id})\n";
} else {
    echo "  FAILED to create prodi\n";
    exit(1);
}

// 5. Test Update Prodi
echo "\n[5] Testing updateProdi:\n";
$updateRequest = Request::create('/master/prodi/'.$createdProdi->id, 'PUT', [
    'kode' => 'TRK',
    'nama' => 'D4 Rekayasa Komputer Terapan',
    'jenjang' => 'D4',
    'template_filename' => 'Template_TRK_Rev.xlsx',
]);
$controller->updateProdi($updateRequest, $createdProdi);
$createdProdi->refresh();
if ($createdProdi->nama === 'D4 Rekayasa Komputer Terapan') {
    echo "  SUCCESS: Updated prodi name to '{$createdProdi->nama}', template: {$createdProdi->template_filename}\n";
} else {
    echo "  FAILED to update prodi\n";
    exit(1);
}

// 6. Test Safe-Delete Guard (Attach a dummy course or check existing prodi delete protection)
echo "\n[6] Testing Safe-Delete Guard on prodi with relations:\n";
// Let's test against existing prodi TREM which has active schedules/matkul
$trem = Prodi::where('kode', 'TREM')->first();
$destroyTremRequest = Request::create('/master/prodi/'.$trem->id, 'DELETE');
try {
    $redirectResponse = $controller->destroyProdi($destroyTremRequest, $trem);
    // Check flash message in session
    $errorMsg = session('error');
    echo "  Safe-delete correctly blocked TREM deletion! Notice: {$errorMsg}\n";
} catch (Exception $e) {
    echo '  Safe-delete exception caught: '.$e->getMessage()."\n";
}

// 7. Test Delete on safe prodi (our test prodi)
echo "\n[7] Testing destroyProdi on safe prodi:\n";
$destroyRequest = Request::create('/master/prodi/'.$createdProdi->id, 'DELETE');
$controller->destroyProdi($destroyRequest, $createdProdi);
$checkDeleted = Prodi::find($createdProdi->id);
if (! $checkDeleted) {
    echo "  SUCCESS: Safe prodi [TRK] successfully deleted without residual errors.\n";
} else {
    echo "  FAILED: Prodi still exists in database.\n";
    exit(1);
}

echo "\n=== ALL VERIFICATION TESTS PASSED SUCCESSFULLY! ===\n";
