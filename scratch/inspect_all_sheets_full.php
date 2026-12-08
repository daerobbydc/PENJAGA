<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;

$files = glob(__DIR__.'/../*.xlsx');

foreach ($files as $f) {
    $bn = basename($f);
    echo "========================================\n";
    echo "FILE: $bn\n";
    $reader = IOFactory::createReaderForFile($f);
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($f);
    foreach ($spreadsheet->getSheetNames() as $sheetName) {
        $sheet = $spreadsheet->getSheetByName($sheetName);
        echo "  Sheet: $sheetName (Rows: ".$sheet->getHighestRow().', Cols: '.$sheet->getHighestColumn().")\n";
        // Check if there are any cells containing "slot" or "sesi" or "jam"
        for ($r = 1; $r <= min(10, $sheet->getHighestRow()); $r++) {
            $rowVals = [];
            for ($c = 1; $c <= min(10, Coordinate::columnIndexFromString($sheet->getHighestColumn())); $c++) {
                $v = trim((string) $sheet->getCell([$c, $r])->getValue());
                if ($v !== '') {
                    $rowVals[] = $v;
                }
            }
            if (! empty($rowVals)) {
                // echo first row only
                echo "    Row $r: ".implode(' | ', array_slice($rowVals, 0, 5))."\n";
                break;
            }
        }
    }
}
