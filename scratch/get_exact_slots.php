<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__.'/../template_import_kelas.xlsx';
$spreadsheet = IOFactory::load($path);
$sheet = $spreadsheet->getSheetByName('Daftar Slot Waktu');

$slots = [];
for ($r = 2; $r <= $sheet->getHighestRow(); $r++) {
    $id = trim((string) $sheet->getCell([1, $r])->getValue());
    $waktu = trim((string) $sheet->getCell([2, $r])->getValue());
    if ($waktu !== '') {
        $slots[] = $waktu;
    }
}

echo 'Total: '.count($slots)."\n";
echo var_export($slots, true);
