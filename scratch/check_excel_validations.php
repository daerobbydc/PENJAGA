<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__.'/../template_import_kelas.xlsx';
$spreadsheet = IOFactory::load($path);
$sheet = $spreadsheet->getSheetByName('Format Isian');

echo "=== VALIDATIONS IN Format Isian ===\n";
$validations = $sheet->getDataValidationCollection();
foreach ($validations as $coord => $validation) {
    echo "Coord: $coord | Type: ".$validation->getType().' | Formula1: '.$validation->getFormula1().' | Formula2: '.$validation->getFormula2()."\n";
}

echo "\n=== HEADERS IN Format Isian ===\n";
for ($c = 1; $c <= 12; $c++) {
    echo "Col $c: ".$sheet->getCell([$c, 1])->getValue()."\n";
}
