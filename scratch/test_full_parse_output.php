<?php

require __DIR__ . '/../vendor/autoload.php';

function splitSubCpmkAndKriteria(string $raw): array {
    $raw = trim(preg_replace('/\s+/', ' ', $raw));
    if (empty($raw)) {
        return ['', ''];
    }

    $markers = [
        'Tugas Individu\s*:',
        'Tugas Kelompok\s*:',
        'Merangkum\s+Chapter',
        'menjelaskan\s+produk\s+dan\s+strategi\s+merk\s*:',
        'menjelaskan\s+strategi\s+harga\s*:',
        'menjelaskan\s+strategi\s+komunikasi\s+pemasaran\s+terintegrasi\s*:',
    ];

    $pattern = '/\b(' . implode('|', $markers) . ')/i';
    if (preg_match($pattern, $raw, $m, PREG_OFFSET_CAPTURE)) {
        $offset = $m[0][1];
        $subCpmk = trim(substr($raw, 0, $offset));
        $kriteria = trim(substr($raw, $offset));
        return [$subCpmk, $kriteria];
    }

    return [$raw, 'Tugas Mandiri / Keaktifan Diskusi'];
}

$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);
$text = $service->extractTextFromPdf($pdfPath);

echo "SUCCESSFULLY INITIALIZED\n";
