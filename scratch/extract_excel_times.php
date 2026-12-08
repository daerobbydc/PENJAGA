<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__.'/../jadwal semeter ganjil 2026-2027.xlsx';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load($path);

$allTimes = [];
$sheetTimes = [];

foreach ($spreadsheet->getSheetNames() as $sheetName) {
    $sheet = $spreadsheet->getSheetByName($sheetName);
    $highestRow = $sheet->getHighestRow();
    $sheetTimes[$sheetName] = [];

    for ($r = 1; $r <= $highestRow; $r++) {
        // usually col B or C is time
        for ($c = 1; $c <= 5; $c++) {
            $val = trim((string) $sheet->getCell([$c, $r])->getValue());
            if (preg_match('/\d{1,2}[.:]\d{2}\s*-\s*\d{1,2}[.:]\d{2}/', $val, $matches)) {
                $timeStr = $matches[0];
                $allTimes[$timeStr] = ($allTimes[$timeStr] ?? 0) + 1;
                $sheetTimes[$sheetName][$timeStr] = ($sheetTimes[$sheetName][$timeStr] ?? 0) + 1;
            }
        }
    }
}

echo "=== UNIQUE TIMES IN JADWAL EXCEL (ALL PRODI) ===\n";
arsort($allTimes);
foreach ($allTimes as $t => $cnt) {
    echo sprintf("  %-25s : %3d occurrences\n", $t, $cnt);
}

echo "\n=== BREAKDOWN BY PRODI SHEET ===\n";
foreach ($sheetTimes as $sn => $times) {
    echo "Sheet [$sn]:\n";
    arsort($times);
    foreach ($times as $t => $c) {
        echo sprintf("    %-20s : %d\n", $t, $c);
    }
}
