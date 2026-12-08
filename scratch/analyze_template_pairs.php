<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$files = [
    'template_import_kelas_TERISI.xlsx',
    'template_import_kelas_BD_TERISI.xlsx',
    'template_import_kelas_RPL_TERISI.xlsx',
    'template_import_kelas_MRI_TERISI.xlsx',
    'template_import_kelas_TREM_TERISI.xlsx',
];

$allPairs = [];

foreach ($files as $f) {
    $path = __DIR__.'/../'.$f;
    if (! file_exists($path)) {
        continue;
    }
    $spreadsheet = IOFactory::load($path);
    $sheet = $spreadsheet->getSheetByName('Format Isian');
    if (! $sheet) {
        continue;
    }

    $highestRow = $sheet->getHighestRow();
    for ($r = 2; $r <= $highestRow; $r++) {
        $mulai = trim((string) $sheet->getCell([7, $r])->getValue());
        $selesai = trim((string) $sheet->getCell([8, $r])->getValue());
        if ($mulai !== '' || $selesai !== '') {
            $key = "$mulai - $selesai";
            $allPairs[$key] = ($allPairs[$key] ?? 0) + 1;
        }
    }
}

arsort($allPairs);
echo "=== UNIQUE TIME PAIRS IN FILLED TEMPLATES ===\n";
foreach ($allPairs as $pair => $count) {
    echo sprintf("  %-20s : %d\n", $pair, $count);
}
