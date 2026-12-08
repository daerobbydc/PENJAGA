<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);

$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';
$text = $service->extractTextFromPdf($pdfPath);

echo "--- CHECKING SECTIONS IN RAW TEXT ---\n";

// Dosen Pengampu
if (preg_match('/Dosen\s*Pengampu\s*(.*?)(?:Matakuliah\s*Syarat|Rencana\s*Pembelajaran|$)/is', $text, $m)) {
    echo "DOSEN PENGAMPU: " . trim($m[1]) . "\n";
}

// CPL-PRODI
if (preg_match('/CPL-PRODI\s*yang\s*dibebankan\s*pada\s*MK\s*(.*?)(?:Capaian\s*Pembelajaran\s*Mata\s*Kuliah|$)/is', $text, $m)) {
    echo "CPL-PRODI: " . trim($m[1]) . "\n";
}

// Rumpun MK
if (preg_match('/Rumpun\s*MK\s*(.*?)(?:Bobot|SEMESTER|$)/is', $text, $m)) {
    echo "RUMPUN MK: " . trim($m[1]) . "\n";
}

// Bobot / SKS
if (preg_match('/Bobot\s*\(sks\)\s*(\d+)/i', $text, $m)) {
    echo "BOBOT SKS: " . trim($m[1]) . "\n";
}

// Semester
if (preg_match('/SEMESTER\s*(\d+)/i', $text, $m)) {
    echo "SEMESTER: " . trim($m[1]) . "\n";
}

// Otorisasi
if (preg_match('/OTORISASI\s*(.*?)(?:Capaian\s*Pembelajaran|$)/is', $text, $m)) {
    echo "OTORISASI: " . trim($m[1]) . "\n";
}

// Rencana Evaluasi
if (preg_match('/Rencana\s*Evaluasi\s*(.*?)(?:Dicetak\s*oleh|$)/is', $text, $m)) {
    echo "RENCANA EVALUASI: " . trim($m[1]) . "\n";
}

