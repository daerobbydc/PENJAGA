<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$parser = $app->make(\App\Services\RpsLocalParserService::class);
$wordExporter = $app->make(\App\Services\RpsWordExporterService::class);

$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';
$parseResult = $parser->parsePdf($pdfPath);

$docxFile = __DIR__ . '/test_output_rps.docx';
$wordExporter->generateDocx($parseResult['rps_info'], $parseResult['meetings'], $docxFile);

echo "DOCX Generated at: " . $docxFile . " (Size: " . filesize($docxFile) . " bytes)\n";

// Verify document.xml inside docx
$zip = new ZipArchive();
if ($zip->open($docxFile) === true) {
    $xml = $zip->getFromName('word/document.xml');
    $zip->close();
    
    echo "XML Size: " . strlen($xml) . " bytes\n";
    
    // Check key phrases
    $checks = [
        'POLITEKNIK KRAKATAU',
        'D4 BISNIS DIGITAL',
        'RENCANA PEMBELAJARAN SEMESTER (RPS)',
        'CAPAIAN PEMBELAJARAN LULUSAN',
        'BAHAN KAJIAN',
        'RENCANA EVALUASI',
        'Aktivitas Partisipatif',
        'LEMBAR PENGESAHAN DOKUMEN RPS',
        'Kemampuan Akhir Tiap',
        'Menguasai konsep manajemen pemasaran',
    ];
    
    foreach ($checks as $check) {
        $found = str_contains($xml, $check) ? "OK" : "NOT FOUND";
        echo "Check '{$check}': {$found}\n";
    }
} else {
    echo "FAILED to open zip!\n";
}
