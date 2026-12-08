<?php

require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$files = [
    'template_import_kelas_BD_TERISI.xlsx',
    'template_import_kelas_RPL_TERISI.xlsx',
    'template_import_kelas_MRI_TERISI.xlsx',
    'template_import_kelas_TREM_TERISI.xlsx',
    'template_import_kelas_TERISI.xlsx',
];

$sessions = [];

foreach ($files as $f) {
    $path = __DIR__.'/../'.$f;
    if (! file_exists($path)) {
        continue;
    }
    $spreadsheet = IOFactory::load($path);
    $sheet = $spreadsheet->getSheetByName('Format Isian');
    if (! $sheet) {
        continue;
    }

    $highestRow = $sheet->getHighestRow();
    for ($r = 2; $r <= $highestRow; $r++) {
        $mulai = trim((string) $sheet->getCell([7, $r])->getValue());
        $selesai = trim((string) $sheet->getCell([8, $r])->getValue());
        $sistem = trim((string) $sheet->getCell([2, $r])->getValue());
        $kls = trim((string) $sheet->getCell([3, $r])->getValue());

        if ($mulai && $selesai) {
            $mulai = str_pad(str_replace('.', ':', $mulai), 5, '0', STR_PAD_LEFT);
            $selesai = str_pad(str_replace('.', ':', $selesai), 5, '0', STR_PAD_LEFT);
            $key = "$mulai - $selesai";
            if (! isset($sessions[$key])) {
                $sessions[$key] = [
                    'mulai' => $mulai,
                    'selesai' => $selesai,
                    'count' => 0,
                    'sistem' => [],
                ];
            }
            $sessions[$key]['count']++;
            $sessions[$key]['sistem'][$sistem] = ($sessions[$key]['sistem'][$sistem] ?? 0) + 1;
        }
    }
}

uasort($sessions, fn ($a, $b) => strcmp($a['mulai'], $b['mulai']) ?: strcmp($a['selesai'], $b['selesai']));

echo "=== ALL SESSIONS IN FILLED TEMPLATES (SORTED BY START TIME) ===\n";
foreach ($sessions as $key => $data) {
    $sistems = [];
    foreach ($data['sistem'] as $s => $cnt) {
        $sistems[] = "Sistem $s: $cnt";
    }
    echo sprintf("  %-15s | Count: %3d | %s\n", $key, $data['count'], implode(', ', $sistems));
}
