<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);
$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';
$text = $service->extractTextFromPdf($pdfPath);

file_put_contents(__DIR__ . '/pdf_dump_utf8.txt', $text);
echo "Wrote " . strlen($text) . " bytes\n";
