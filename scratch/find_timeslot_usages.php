<?php

$dir = new RecursiveDirectoryIterator(__DIR__.'/../app');
$iterator = new RecursiveIteratorIterator($dir);

echo "=== OCCURRENCES OF TimeSlot IN app/ ===\n";
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        if (stripos($content, 'TimeSlot') !== false || stripos($content, 'time_slots') !== false) {
            echo $file->getPathname()."\n";
        }
    }
}

$dir2 = new RecursiveDirectoryIterator(__DIR__.'/../resources');
$iterator2 = new RecursiveIteratorIterator($dir2);

echo "\n=== OCCURRENCES OF TimeSlot IN resources/ ===\n";
foreach ($iterator2 as $file) {
    if ($file->isFile()) {
        $content = file_get_contents($file->getPathname());
        if (stripos($content, 'TimeSlot') !== false || stripos($content, 'time_slots') !== false) {
            echo $file->getPathname()."\n";
        }
    }
}
