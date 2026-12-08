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

foreach ($files as $f) {
    $path = __DIR__.'/../'.$f;
    if (! file_exists($path)) {
        continue;
    }
    echo "=== FILE: $f ===\n";
    $spreadsheet = IOFactory::load($path);
    $sheet = $spreadsheet->getSheetByName('Format Isian');
    if (! $sheet) {
        echo "No 'Format Isian' sheet\n";

        continue;
    }
    $highestRow = min($sheet->getHighestRow(), 15);
    for ($r = 1; $r <= $highestRow; $r++) {
        $mk = $sheet->getCell([1, $r])->getValue();
        $hari = $sheet->getCell([6, $r])->getValue();
        $mulai = $sheet->getCell([7, $r])->getValue();
        $selesai = $sheet->getCell([8, $r])->getValue();
        $ruang = $sheet->getCell([9, $r])->getValue();
        echo "  Row $r: Hari: $hari | Mulai: $mulai | Selesai: $selesai | MK: $mk | Ruang: $ruang\n";
    }
    echo "\n";
}
