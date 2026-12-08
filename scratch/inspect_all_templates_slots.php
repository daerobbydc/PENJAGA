<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$files = [
    'template_import_kelas.xlsx',
    'template_import_kelas_20261 BD.xlsx',
    'template_import_kelas_20261 RPL.xlsx',
    'template_import_kelas_20261 MRI.xlsx',
    'template_import_kelas_BD_TERISI.xlsx',
    'template_import_kelas_TERISI.xlsx',
];

foreach ($files as $file) {
    $path = __DIR__.'/../'.$file;
    if (! file_exists($path)) {
        continue;
    }

    echo "========================================\n";
    echo "FILE: $file\n";
    echo "========================================\n";

    $reader = IOFactory::createReaderForFile($path);
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($path);

    $sheetNames = $spreadsheet->getSheetNames();
    echo 'Sheets: '.implode(', ', $sheetNames)."\n";

    $slotSheet = null;
    foreach ($sheetNames as $s) {
        if (stripos($s, 'slot') !== false || stripos($s, 'waktu') !== false) {
            $slotSheet = $s;
            break;
        }
    }

    if ($slotSheet) {
        echo "--> Found Slot Sheet: $slotSheet\n";
        $sheet = $spreadsheet->getSheetByName($slotSheet);
        $highestRow = $sheet->getHighestRow();
        echo "Total rows: $highestRow\n";
        for ($r = 1; $r <= $highestRow; $r++) {
            $c1 = trim((string) $sheet->getCell([1, $r])->getValue());
            $c2 = trim((string) $sheet->getCell([2, $r])->getValue());
            $c3 = trim((string) $sheet->getCell([3, $r])->getValue());
            $c4 = trim((string) $sheet->getCell([4, $r])->getValue());
            if ($c1 !== '' || $c2 !== '') {
                echo sprintf("  Row %2d: Col1: %-10s | Col2: %-10s | Col3: %-10s | Col4: %-10s\n", $r, $c1, $c2, $c3, $c4);
            }
        }
    } else {
        echo "--> NO slot sheet found!\n";
    }
    echo "\n";
}
