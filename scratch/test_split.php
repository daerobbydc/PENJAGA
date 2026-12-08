<?php

require __DIR__ . '/../vendor/autoload.php';

$pdfPath = __DIR__ . '/../Laporan RPS Mata Kuliah.pdf';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$service = $app->make(\App\Services\RpsLocalParserService::class);
$text = $service->extractTextFromPdf($pdfPath);

// Let's test splitting Sub-CPMK and Kriteria for week 1, 2, 3, 11, 12, 13
$rawKriterias = [
    1 => "Menguasai konsep manajemen pemasaran Membentuk kelompok berdiskusi Tugas Individu : Menjawab bebrapa pertanyaan dalam sebuah Rangkuman.",
    2 => "mampu mengembangkan stategi rencana pemasaran melalui pengumpulan informasi memindai Lingkungan Tugas Kelompok: studi kasus, dan mencari contoh suatu Produk kemudian dianalisis berdasarkan analissi SkOT lingkungan makro",
    3 => "mampi mengidentifikasi pesaing utama menganalisis strategi pemasaran dalam menghadapi pesaing Merangkum Chapter 11 studi kasus, dan mencari contoh suatu Produk kemudian dianalisis berdasarkan analissi TOkS Matrix",
    4 => "mampu menganalisis dan menggunakan informasi pemasaran",
    11 => "Memahami strategi persaingan dalam mememtukan strategi produk, serta merancang mengelola jasa Tugas Individu: menjelaskan produk dan strategi merk: 1. Definisi produk 2. Customer value hierarchy 3. Klasifikasi produk 4. Hierarki produk 5. Bauran produk 6. Strategi merk",
    12 => "mampu menjelaskan dan menguraikan konsep dan berbagai strategiharga dan perbedaan diantaranya menjelaskan strategi harga: 1. Perbedaan harga dan nilai 2. Faktor-faktor penetapan harga 3. Langkah-langkah penetapan harga Tujuan penetapanharga 5. Analisis biaya, harga dan penawaran pesaing",
    13 => "Mahasiswa mampu menjelaskan dan mengidentifikasikan secara detil tentang saluran distribusi menjelaskan strategi komunikasi pemasaran terintegrasi: 1. Definisi marketing communication 2. Proses komunikasi 3. Mengembangkan komunikasi efektif 4. Bauran Komunikasi pemasaran terintegrasi",
    14 => "Memahami strategi komunikasi pemasaran yang terintegrasi",
    15 => "Mahasiswa memahami konsep pemasaran yang berkelanjutan",
];

function splitSubCpmkAndKriteria(string $raw): array {
    $raw = trim(preg_replace('/\s+/', ' ', $raw));
    
    // Check if there is a task/criteria marker
    $markers = [
        'Tugas Individu\s*:',
        'Tugas Kelompok\s*:',
        'Merangkum\s+Chapter',
        'menjelaskan\s+produk\s+dan\s+strategi\s+merk\s*:',
        'menjelaskan\s+strategi\s+harga\s*:',
        'menjelaskan\s+strategi\s+komunikasi\s+pemasaran\s+terintegrasi\s*:',
    ];
    
    $pattern = '/\b(' . implode('|', $markers) . ')/i';
    if (preg_match($pattern, $raw, $m, PREG_OFFSET_CAPTURE)) {
        $offset = $m[0][1];
        $subCpmk = trim(substr($raw, 0, $offset));
        $kriteria = trim(substr($raw, $offset));
        return [$subCpmk, $kriteria];
    }
    
    return [$raw, 'Tugas Mandiri / Keaktifan Diskusi'];
}

foreach ($rawKriterias as $w => $raw) {
    list($sub, $krit) = splitSubCpmkAndKriteria($raw);
    echo "=== MINGGU $w ===\n";
    echo "SUB-CPMK: $sub\n";
    echo "KRITERIA: $krit\n\n";
}
