<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);

$reflection = new ReflectionClass($service);
$extractItems = $reflection->getMethod('extractItemsWithCoords');
$extractItems->setAccessible(true);
$buildFontCmaps = $reflection->getMethod('buildFontCmaps');
$buildFontCmaps->setAccessible(true);

$pdfContent = file_get_contents(__DIR__ . '/../Laporan RPS Mata Kuliah.pdf');
$cmaps = $buildFontCmaps->invoke($service, $pdfContent);
$items = $extractItems->invoke($service, $pdfContent, $cmaps);

echo "Total items: " . count($items) . "\n";
// Let's filter items with x between 30 and 200 on page 1 and page 2
foreach ($items as $it) {
    if ($it['x'] >= 30 && $it['x'] <= 200 && ($it['page'] >= 1)) {
        echo "P{$it['page']} (x={$it['x']}, y={$it['y']}): {$it['text']}\n";
    }
}
