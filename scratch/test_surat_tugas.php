<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\SuratTugasController;
use App\Models\Dosen;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Inertia\Response;

echo '=== TESTING SURAT TUGAS MENGAJAR DOSEN ==='.PHP_EOL;

// 1. Find lecturer with most schedules
$dosen = Dosen::has('jadwals')
    ->withCount('jadwals')
    ->orderByDesc('jadwals_count')
    ->first();

assert($dosen !== null, 'Should find at least one lecturer with active schedules');
echo "Selected lecturer: {$dosen->nama} (NIP: {$dosen->nip}, {$dosen->jadwals_count} schedules)".PHP_EOL;

// 2. Call SuratTugasController::show
$controller = new SuratTugasController;
$req = Request::create('/surat-tugas/dosen/'.$dosen->id, 'GET');
$response = $controller->show($req, $dosen);

assert($response instanceof Response, 'Response should be an Inertia response');
$props = $response->toResponse($req)->getOriginalContent()['page']['props'];

echo 'Lecturer in props: '.$props['dosen']['nama'].' (NIP: '.$props['dosen']['nip'].')'.PHP_EOL;
echo 'Total assignments: '.count($props['assignments']).PHP_EOL;
echo 'Total SKS calculated: '.$props['summary']['total_sks'].' SKS (Teori: '.$props['summary']['total_teori'].', Praktek: '.$props['summary']['total_prak'].')'.PHP_EOL;
echo 'Nomor surat: '.$props['letterDefaults']['nomor_surat'].PHP_EOL;
echo 'Pejabat penandatangan: '.$props['letterDefaults']['pejabat_nama'].' ('.$props['letterDefaults']['pejabat_jabatan'].')'.PHP_EOL;

// 3. Print first two assignments
foreach (array_slice($props['assignments'], 0, 3) as $a) {
    echo "  - [{$a['kode_mk']}] {$a['nama_mk']} ({$a['sks_total']} SKS) | Kelas: {$a['nama_kelas']} ({$a['prodi_kode']}) | {$a['hari_nama']} {$a['jam_mulai']}-{$a['jam_selesai']} | {$a['ruangan']}".PHP_EOL;
}

assert(count($props['allActiveDosens']) > 0, 'All active dosens list should not be empty');
echo 'Total active lecturers in switcher: '.count($props['allActiveDosens']).PHP_EOL;

echo PHP_EOL.'=== ALL SURAT TUGAS CHECKS PASSED SUCCESSFULLY! ==='.PHP_EOL;
