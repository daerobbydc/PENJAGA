<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);

$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';
$text = $service->extractTextFromPdf($pdfPath);

echo "LENGTH: " . strlen($text) . "\n";
echo "--- PREVIEW FIRST 3000 CHARS ---\n";
echo substr($text, 0, 3000) . "\n";

echo "\n--- PARSED INFO & MEETINGS ---\n";
$parsed = $service->parsePdf($pdfPath);
print_r($parsed['rps_info']);
echo "\n--- SAMPLE MEETING 1 ---\n";
print_r($parsed['meetings'][0]);
echo "\n--- SAMPLE MEETING 2 ---\n";
print_r($parsed['meetings'][1]);
echo "\n--- SAMPLE MEETING 11 ---\n";
print_r($parsed['meetings'][10]);

