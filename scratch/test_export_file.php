<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Prodi;
use App\Services\SiakadExportService;
use Illuminate\Contracts\Console\Kernel;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;

$prodi = Prodi::where('kode', 'RPL')->first();
$exporter = new SiakadExportService;
$filePath = $exporter->export($prodi);

echo "Exported file to: {$filePath}".PHP_EOL;

$reader = new XlsxReader;
$spreadsheet = $reader->load($filePath);
$sheet = $spreadsheet->getSheetByName('Format Isian');

$highestRow = $sheet->getHighestRow();
echo "Total rows: {$highestRow}".PHP_EOL;

$classesSeen = [];
$currentClass = null;

for ($row = 2; $row <= $highestRow; $row++) {
    $kodeMk = $sheet->getCell("A{$row}")->getValue();
    $namaKelas = $sheet->getCell("C{$row}")->getValue();
    $hari = $sheet->getCell("F{$row}")->getValue();
    $jamMulai = $sheet->getCell("G{$row}")->getValue();

    if ($namaKelas !== $currentClass) {
        if (in_array($namaKelas, $classesSeen)) {
            echo "ERROR: Class {$namaKelas} appeared again at row {$row}! Rows are not grouped properly.".PHP_EOL;
            exit(1);
        }
        $classesSeen[] = $namaKelas;
        $currentClass = $namaKelas;
        echo PHP_EOL."--- [GROUP: {$namaKelas}] ---".PHP_EOL;
    }

    echo "Row {$row}: [{$namaKelas}] {$kodeMk} (Hari: {$hari}, Jam: {$jamMulai})".PHP_EOL;
}

echo PHP_EOL.'=== EXCEL ROWS ARE PERFECTLY GROUPED AND ORDERED BY CLASS! ==='.PHP_EOL;
