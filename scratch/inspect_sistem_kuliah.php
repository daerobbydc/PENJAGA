<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$files = [
    'template_import_kelas.xlsx',
    'template_import_kelas_TREM_TERISI.xlsx',
    'jadwal semeter ganjil 2026-2027.xlsx',
];

foreach ($files as $filename) {
    $path = __DIR__.'/../'.$filename;
    if (! file_exists($path)) {
        continue;
    }

    echo "========================================\n";
    echo "FILE: {$filename}\n";
    echo "========================================\n";
    $spreadsheet = IOFactory::load($path);
    $sheet = $spreadsheet->getSheet(0);

    // Read first 5 rows to see headers
    $rows = $sheet->toArray(null, true, true, true);
    for ($r = 1; $r <= min(6, count($rows)); $r++) {
        $row = array_filter($rows[$r] ?? []);
        if (! empty($row)) {
            echo "Row $r: ".json_encode(array_slice($row, 0, 15), JSON_UNESCAPED_UNICODE)."\n";
        }
    }

    // Look for columns containing "sistem" or "kuliah"
    foreach ($rows[1] ?? [] as $col => $val) {
        if (stripos($val, 'sistem') !== false || stripos($val, 'kuliah') !== false || stripos($val, 'waktu') !== false) {
            echo "Header match: Col $col => '$val'\n";
            // Check unique values in this column for next 50 rows
            $values = [];
            for ($r = 2; $r <= min(100, count($rows)); $r++) {
                if (! empty($rows[$r][$col])) {
                    $values[$rows[$r][$col]] = ($values[$rows[$r][$col]] ?? 0) + 1;
                }
            }
            echo "  Values in col $col: ".json_encode($values, JSON_UNESCAPED_UNICODE)."\n";
        }
    }
}
