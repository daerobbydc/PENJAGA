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

// Locate week markers
$weekMarkers = [];
foreach ($items as $it) {
    if ($it['x'] >= 15 && $it['x'] <= 40 && preg_match('/^([1-9]|1[0-6])$/', $it['text'], $wm)) {
        $w = (int) $wm[1];
        if (($it['page'] === 1 && $it['y'] >= 900) || $it['page'] > 1) {
            $weekMarkers[$w] = [
                'week' => $w,
                'page' => $it['page'],
                'y' => $it['y'],
            ];
        }
    }
}

for ($w = 1; $w <= 16; $w++) {
    if (!isset($weekMarkers[$w])) continue;
    $cur = $weekMarkers[$w];
    $page = $cur['page'];
    $startY = $cur['y'] - 5;
    $endY = 999999.0;
    for ($nextW = $w + 1; $nextW <= 16; $nextW++) {
        if (isset($weekMarkers[$nextW]) && $weekMarkers[$nextW]['page'] === $page) {
            $endY = $weekMarkers[$nextW]['y'] - 5;
            break;
        }
    }

    $indikator = [];
    $kriteria = [];
    $metode = [];
    $materi = [];
    $bobotVal = null;

    foreach ($items as $it) {
        if ($it['page'] !== $page) continue;
        if ($it['y'] < $startY || $it['y'] >= $endY) continue;
        if (str_contains($it['text'], 'Dicetak oleh')) continue;
        if ($it['x'] <= 50) continue;

        if ($it['x'] >= 180 && $it['x'] <= 300) {
            $indikator[] = $it['text'];
        } elseif ($it['x'] >= 320 && $it['x'] <= 480) {
            $kriteria[] = $it['text'];
        } elseif ($it['x'] >= 490 && $it['x'] <= 680) {
            $metode[] = $it['text'];
        } elseif ($it['x'] >= 750 && $it['x'] <= 920) {
            $materi[] = $it['text'];
        } elseif ($it['x'] >= 930) {
            $val = (int) $it['text'];
            if ($val >= 1 && $val <= 50) {
                $bobotVal = $val;
            }
        }
    }

    $rawMateri = implode(' ', $materi);
    $rawKriteria = implode(' ', $kriteria);
    $rawIndikator = implode(' ', $indikator);
    $rawMetode = implode("\n", $metode);

    list($subCpmk, $kriteriaOnly) = splitSubCpmkAndKriteria($rawKriteria);

    echo "--- PERTEMUAN $w ---\n";
    echo "Sub-CPMK: $subCpmk\n";
    echo "Indikator: $rawIndikator\n";
    echo "Kriteria: $kriteriaOnly\n";
    echo "Materi: $rawMateri\n";
    echo "Metode: " . str_replace("\n", " | ", $rawMetode) . "\n";
    echo "Bobot: $bobotVal%\n\n";
}
