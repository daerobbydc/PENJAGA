<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Jadwal;
use App\Models\Ruangan;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

echo "=== DISTINCT CLASSES IN JADWALS TABLE ===\n";
$classes = Jadwal::select('prodi_id', 'nama_kelas', 'id_kelas_mhs', 'kapasitas', DB::raw('count(*) as total_jadwal'))
    ->with('prodi')
    ->groupBy('prodi_id', 'nama_kelas', 'id_kelas_mhs', 'kapasitas')
    ->orderBy('prodi_id')
    ->orderBy('nama_kelas')
    ->get();

foreach ($classes as $c) {
    echo sprintf("Prodi: %-5s | Nama Kelas: %-25s | ID Kelas Mhs: %-5s | Kapasitas: %2d | Total Jadwal: %2d\n",
        $c->prodi?->kode, $c->nama_kelas, $c->id_kelas_mhs, $c->kapasitas, $c->total_jadwal);
}

echo "\n=== RUANGAN CAPACITIES IN DATABASE ===\n";
$ruangans = Ruangan::orderBy('nama')->get();
foreach ($ruangans as $r) {
    echo sprintf("ID: %2d | Kode: %-10s | Nama: %-20s | Kapasitas Ruang: %d\n",
        $r->id, $r->kode_siakad, $r->nama, $r->kapasitas);
}
