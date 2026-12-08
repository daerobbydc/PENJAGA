<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Jadwal;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Schema;

echo "=== JADWALS TABLE COLUMNS ===\n";
$cols = Schema::getColumnListing('jadwals');
print_r($cols);

echo "\n=== SAMPLE JADWALS DATA (5 records) ===\n";
$samples = Jadwal::take(5)->get();
foreach ($samples as $s) {
    echo "ID: {$s->id} | Hari: {$s->hari} | Jam: {$s->jam_mulai} - {$s->jam_selesai} | Matkul: {$s->mata_kuliah_id} | Ruang: {$s->ruangan_id}\n";
}

echo "\n=== DISTINCT JAM_MULAI & JAM_SELESAI IN JADWALS ===\n";
$timePairs = Jadwal::select('jam_mulai', 'jam_selesai')
    ->distinct()
    ->orderBy('jam_mulai')
    ->get();
foreach ($timePairs as $tp) {
    $count = Jadwal::where('jam_mulai', $tp->jam_mulai)->where('jam_selesai', $tp->jam_selesai)->count();
    echo sprintf("  %-10s - %-10s (Count: %d)\n", $tp->jam_mulai, $tp->jam_selesai, $count);
}
