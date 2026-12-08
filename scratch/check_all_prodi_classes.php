<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Jadwal;
use App\Models\Prodi;
use Illuminate\Contracts\Console\Kernel;

foreach (Prodi::all() as $prodi) {
    echo "=== PRODI {$prodi->kode} ===".PHP_EOL;
    $distinctClasses = Jadwal::where('prodi_id', $prodi->id)
        ->orderByRaw("nama_kelas IS NULL, nama_kelas = '', nama_kelas ASC")
        ->distinct()
        ->pluck('nama_kelas');
    foreach ($distinctClasses as $idx => $cls) {
        $count = Jadwal::where('prodi_id', $prodi->id)->where('nama_kelas', $cls)->count();
        echo '  '.($idx + 1).". {$cls} ({$count} jadwal)".PHP_EOL;
    }
}
