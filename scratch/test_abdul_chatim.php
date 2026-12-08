<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\SuratTugasController;
use App\Models\Dosen;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

$dosen = Dosen::find(12); // Abdul Chatim Pramono
echo "Dosen: {$dosen->nama}".PHP_EOL;

$controller = new SuratTugasController;
$req = Request::create('/surat-tugas/dosen/12', 'GET');
$response = $controller->show($req, $dosen);
$props = $response->toResponse($req)->getOriginalContent()['page']['props'];

echo 'Nomor Surat: '.$props['letterDefaults']['nomor_surat'].PHP_EOL;
echo 'Pejabat: '.$props['letterDefaults']['pejabat_nama'].' ('.$props['letterDefaults']['pejabat_nip'].')'.PHP_EOL;
echo 'Assignments ('.count($props['assignments']).'):'.PHP_EOL;
foreach ($props['assignments'] as $a) {
    echo " - [No {$a['no']}] {$a['nama_mk']} | SKS: {$a['sks_total']} | Hari: {$a['hari_nama']} | Waktu: {$a['waktu']} | Prodi: {$a['prodi_kode']} | SMT: {$a['semester']}".PHP_EOL;
}
