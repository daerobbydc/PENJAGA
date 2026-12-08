<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Jadwal;
use App\Models\KelasKuliah;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

echo "=== DISTINCT SISTEM KULIAH IN JADWALS TABLE ===\n";
$jadwalSistem = Jadwal::select('sistem_kuliah', DB::raw('count(*) as total'))
    ->groupBy('sistem_kuliah')
    ->get();
foreach ($jadwalSistem as $js) {
    echo "sistem_kuliah: '{$js->sistem_kuliah}' => total {$js->total}\n";
}

echo "\n=== DISTINCT SISTEM KULIAH IN KELAS_KULIAHS TABLE ===\n";
$kelasSistem = KelasKuliah::select('sistem_kuliah', DB::raw('count(*) as total'))
    ->groupBy('sistem_kuliah')
    ->get();
foreach ($kelasSistem as $ks) {
    echo "sistem_kuliah: '{$ks->sistem_kuliah}' => total {$ks->total}\n";
}
