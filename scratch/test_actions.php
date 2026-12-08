<?php

use App\Http\Controllers\DosenController;
use App\Models\Dosen;
use App\Models\DosenAlias;
use App\Services\ConflictDetectorService;
use Illuminate\Http\Request;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$request = Request::create('/dosens', 'POST', [
    'nama' => 'Prof. Dr. Ir. H. Testing Dosen, M.Sc.',
    'nip' => '9998887771',
    'alias' => 'Testing Dosen',
]);

$controller = new DosenController;
$detector = new ConflictDetectorService;
$response = $controller->store($request, $detector);

$found = Dosen::where('nip', '9998887771')->first();
echo 'Dosen created: '.($found ? $found->nama." (ID: {$found->id})" : 'FAILED')."\n";
$aliasFound = DosenAlias::where('alias_name', 'Testing Dosen')->first();
echo 'Alias created: '.($aliasFound ? $aliasFound->alias_name : 'FAILED')."\n";

// Clean up test record
if ($found) {
    if ($aliasFound) {
        $aliasFound->delete();
    }
    $found->delete();
    echo "Test dosen cleaned up successfully.\n";
}
