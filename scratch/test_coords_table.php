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

foreach ($items as $it) {
    if (($it['page'] == 1 && $it['y'] >= 900) || $it['page'] == 2) {
        echo sprintf("P%d x=%-6.1f y=%-6.1f: %s\n", $it['page'], $it['x'], $it['y'], $it['text']);
    }
}
