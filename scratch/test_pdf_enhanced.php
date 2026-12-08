<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);
$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';

$result = $service->parsePdf($pdfPath);

echo "PRODI: " . ($result['rps_info']['prodi_nama'] ?? 'N/A') . "\n";
echo "SKS: " . ($result['rps_info']['sks_total'] ?? 'N/A') . " (Teori: " . ($result['rps_info']['sks_teori'] ?? 'N/A') . ", Prak: " . ($result['rps_info']['sks_prak'] ?? 'N/A') . ")\n";
echo "DOSEN: " . ($result['rps_info']['dosen_pengampu'] ?? 'N/A') . "\n";
echo "SEMESTER: " . ($result['rps_info']['semester'] ?? 'N/A') . "\n";
echo "CPL-PRODI: " . substr($result['rps_info']['cpl_prodi'] ?? '', 0, 80) . "...\n";

echo "\n--- MEETINGS SAMPLES ---\n";
foreach ([0, 1, 2, 6, 7, 10, 11, 15] as $idx) {
    $m = $result['meetings'][$idx];
    echo sprintf("Pertemuan %2d [%s] Bobot: %2d%%\n", $m['pertemuan_ke'], $m['id_jenis'], $m['bobot']);
    echo "  Sub-CPMK: {$m['sub_cpmk']}\n";
    echo "  Kriteria: {$m['bentuk_kriteria']}\n";
    echo "  Materi  : {$m['materi_ind']}\n";
    echo "  Metode  : " . str_replace("\n", " | ", $m['metode_luring']) . "\n\n";
}
