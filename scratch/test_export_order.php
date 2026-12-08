<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Jadwal;
use App\Models\Prodi;
use Illuminate\Contracts\Console\Kernel;

$prodi = Prodi::where('kode', 'TREM')->first();

echo '=== CURRENT ORDER (hari, jam_mulai) ==='.PHP_EOL;
$current = Jadwal::where('prodi_id', $prodi->id)
    ->orderBy('hari')
    ->orderBy('jam_mulai')
    ->take(10)
    ->get(['nama_kelas', 'hari', 'jam_mulai']);
foreach ($current as $c) {
    echo "Kelas: {$c->nama_kelas} | Hari: {$c->hari} | Jam: {$c->jam_mulai}".PHP_EOL;
}

echo PHP_EOL.'=== PROPOSED ORDER (nama_kelas, hari, jam_mulai) ==='.PHP_EOL;
$proposed = Jadwal::where('prodi_id', $prodi->id)
    ->orderByRaw("nama_kelas IS NULL, nama_kelas = '', nama_kelas ASC")
    ->orderBy('hari')
    ->orderBy('jam_mulai')
    ->take(10)
    ->get(['nama_kelas', 'hari', 'jam_mulai']);
foreach ($proposed as $p) {
    echo "Kelas: {$p->nama_kelas} | Hari: {$p->hari} | Jam: {$p->jam_mulai}".PHP_EOL;
}
