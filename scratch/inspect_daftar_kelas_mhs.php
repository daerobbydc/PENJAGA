<?php

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

require __DIR__.'/../vendor/autoload.php';

$reader = new Xlsx;
$wb = $reader->load(__DIR__.'/../template_import_kelas.xlsx');

echo PHP_EOL.'=== Sheet: Daftar Kelas Mahasiswa ==='.PHP_EOL;
if ($wb->getSheetByName('Daftar Kelas Mahasiswa')) {
    print_r(array_slice($wb->getSheetByName('Daftar Kelas Mahasiswa')->toArray(), 0, 15));
}
