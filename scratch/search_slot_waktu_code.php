<?php

$dir = new RecursiveDirectoryIterator(__DIR__.'/../app');
$iterator = new RecursiveIteratorIterator($dir);

echo "=== SEARCH FOR 'Daftar Slot Waktu' IN app/ ===\n";
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        if (stripos($content, 'Daftar Slot Waktu') !== false || stripos($content, 'Slot Waktu') !== false) {
            echo $file->getPathname()."\n";
        }
    }
}
