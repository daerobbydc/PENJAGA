<?php

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

require __DIR__.'/../vendor/autoload.php';

$reader = new Xlsx;
$wb = $reader->load(__DIR__.'/../template_import_kelas.xlsx');

echo '=== Sheet Names ==='.PHP_EOL;
foreach ($wb->getSheetNames() as $sheet) {
    echo '- '.$sheet.PHP_EOL;
}

echo PHP_EOL.'=== Sheet: Petunjuk ==='.PHP_EOL;
if ($wb->getSheetByName('Petunjuk')) {
    print_r(array_slice($wb->getSheetByName('Petunjuk')->toArray(), 0, 15));
}

echo PHP_EOL.'=== Sheet: Daftar Sistem Kuliah ==='.PHP_EOL;
if ($wb->getSheetByName('Daftar Sistem Kuliah')) {
    print_r($wb->getSheetByName('Daftar Sistem Kuliah')->toArray());
}

echo PHP_EOL.'=== Sample rows in main sheet (sheet 0) ==='.PHP_EOL;
$sheet0 = $wb->getSheet(0);
echo 'Title: '.$sheet0->getTitle().PHP_EOL;
$rows = array_slice($sheet0->toArray(), 0, 5);
foreach ($rows as $r) {
    echo json_encode(array_slice($r, 0, 8)).PHP_EOL;
}
