<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\KelasKuliah;
use Illuminate\Contracts\Console\Kernel;

$k = KelasKuliah::with('prodi')->withCount('jadwals')->first();
echo "Kelas: {$k->nama_kelas}, Prodi: {$k->prodi->kode}, Count: {$k->jadwals_count}\n";
