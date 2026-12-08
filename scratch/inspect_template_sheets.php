<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load(__DIR__.'/../template_import_kelas.xlsx');
$sheetNames = $spreadsheet->getSheetNames();
echo 'Sheet names: '.json_encode($sheetNames)."\n";

foreach ($sheetNames as $name) {
    if (stripos($name, 'sistem') !== false || stripos($name, 'kuliah') !== false || stripos($name, 'daftar') !== false) {
        echo "\n--- SHEET: $name ---\n";
        $s = $spreadsheet->getSheetByName($name);
        $rows = $s->toArray(null, true, true, true);
        foreach (array_slice($rows, 0, 20) as $rIdx => $r) {
            $filtered = array_filter($r);
            if (! empty($filtered)) {
                echo "Row $rIdx: ".json_encode($filtered, JSON_UNESCAPED_UNICODE)."\n";
            }
        }
    }
}
