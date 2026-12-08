<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Jadwal;
use App\Models\Prodi;
use Illuminate\Contracts\Console\Kernel;

foreach (Prodi::all() as $p) {
    $classes = Jadwal::where('prodi_id', $p->id)->distinct()->pluck('nama_kelas')->filter()->values();
    echo "Prodi {$p->kode}: ".implode(', ', $classes->toArray()).PHP_EOL;
}
