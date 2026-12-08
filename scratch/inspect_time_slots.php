<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\TimeSlot;
use Illuminate\Contracts\Console\Kernel;
use PhpOffice\PhpSpreadsheet\IOFactory;

echo "=== CURRENT TIME SLOTS IN DATABASE ===\n";
$slots = TimeSlot::orderBy('urutan')->get();
foreach ($slots as $s) {
    echo "ID: {$s->id} | Urutan: {$s->urutan} | Nama: {$s->nama} | Jam: {$s->jam_mulai} - {$s->jam_selesai} | Active: ".($s->is_active ? 'Y' : 'N')." | Ket: {$s->keterangan}\n";
}

echo "\n=== TIME SLOTS IN JADWAL EXCEL (jadwal semeter ganjil 2026-2027.xlsx) ===\n";
$excelPath = __DIR__.'/../jadwal semeter ganjil 2026-2027.xlsx';
if (file_exists($excelPath)) {
    $reader = IOFactory::createReaderForFile($excelPath);
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($excelPath);

    foreach ($spreadsheet->getSheetNames() as $sheetName) {
        $sheet = $spreadsheet->getSheetByName($sheetName);
        echo "\nSheet: $sheetName (Highest Row: ".$sheet->getHighestRow().', Col: '.$sheet->getHighestColumn().")\n";
        // Check rows 1 to 20 for time slot columns or rows
        for ($r = 1; $r <= 25; $r++) {
            $rowValues = [];
            for ($c = 1; $c <= 12; $c++) {
                $val = trim((string) $sheet->getCell([$c, $r])->getValue());
                if ($val !== '') {
                    $rowValues[] = "Col$c: $val";
                }
            }
            if (! empty($rowValues)) {
                echo "  Row $r: ".implode(' | ', array_slice($rowValues, 0, 6))."\n";
            }
        }
        break; // Just inspect first sheet first
    }
}

echo "\n=== CHECKING TEMPLATE IMPORT KELAS (template_import_kelas.xlsx) ===\n";
$tplPath = __DIR__.'/../template_import_kelas.xlsx';
if (file_exists($tplPath)) {
    $spreadsheet = IOFactory::load($tplPath);
    foreach ($spreadsheet->getSheetNames() as $sheetName) {
        $sheet = $spreadsheet->getSheetByName($sheetName);
        echo "\nSheet: $sheetName\n";
        for ($r = 1; $r <= 15; $r++) {
            $rowValues = [];
            for ($c = 1; $c <= 15; $c++) {
                $val = trim((string) $sheet->getCell([$c, $r])->getValue());
                if ($val !== '') {
                    $rowValues[] = "Col$c: $val";
                }
            }
            if (! empty($rowValues)) {
                echo "  Row $r: ".implode(' | ', $rowValues)."\n";
            }
        }
    }
}

echo "\n=== CHECKING STORAGE APP TEMPLATES ===\n";
$tplDir = __DIR__.'/../storage/app/templates';
if (is_dir($tplDir)) {
    foreach (scandir($tplDir) as $f) {
        if (str_ends_with($f, '.xlsx')) {
            echo "Found template: $f\n";
        }
    }
}
