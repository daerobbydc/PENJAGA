<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? '';
$workspaceDir = __DIR__;

$sourceFile = $workspaceDir.DIRECTORY_SEPARATOR.'jadwal semeter ganjil 2026-2027.xlsx';

// Map each prodi to its specific template
$prodiTemplates = [
    'TREM' => 'template_import_kelas.xlsx',
    'RPL' => 'template_import_kelas_20261 RPL.xlsx',
    'BD' => 'template_import_kelas_20261 BD.xlsx',
    'MRI' => 'template_import_kelas_20261 MRI.xlsx',
];

$requestedProdi = strtoupper($_GET['prodi'] ?? 'TREM');
$templateFilename = $prodiTemplates[$requestedProdi] ?? 'template_import_kelas.xlsx';
$templateFile = $workspaceDir.DIRECTORY_SEPARATOR.$templateFilename;

switch ($action) {
    case 'status':
        $templatesStatus = [];
        foreach ($prodiTemplates as $p => $fn) {
            $fp = $workspaceDir.DIRECTORY_SEPARATOR.$fn;
            $templatesStatus[$p] = [
                'filename' => $fn,
                'exists' => file_exists($fp),
                'size' => file_exists($fp) ? filesize($fp) : 0,
            ];
        }

        echo json_encode([
            'status' => 'ok',
            'source_exists' => file_exists($sourceFile),
            'source_name' => 'jadwal semeter ganjil 2026-2027.xlsx',
            'source_size' => file_exists($sourceFile) ? filesize($sourceFile) : 0,
            'prodi_templates' => $templatesStatus,
        ]);
        break;

    case 'get_files_base64':
        if (! file_exists($sourceFile)) {
            http_response_code(404);
            echo json_encode(['error' => 'Source schedule file not found']);
            exit;
        }

        if (! file_exists($templateFile)) {
            // Fallback to default template if prodi-specific is missing
            $templateFile = $workspaceDir.DIRECTORY_SEPARATOR.'template_import_kelas.xlsx';
        }

        echo json_encode([
            'status' => 'ok',
            'prodi' => $requestedProdi,
            'source_base64' => base64_encode(file_get_contents($sourceFile)),
            'template_base64' => file_exists($templateFile) ? base64_encode(file_get_contents($templateFile)) : '',
            'source_name' => 'jadwal semeter ganjil 2026-2027.xlsx',
            'template_name' => basename($templateFile),
        ]);
        break;

    case 'save_exported':
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if (empty($data['base64'])) {
            http_response_code(400);
            echo json_encode(['error' => 'No base64 file data received']);
            exit;
        }
        $binary = base64_decode($data['base64']);
        $filename = ! empty($data['filename']) ? basename($data['filename']) : 'template_import_kelas_TERISI.xlsx';
        $savePath = $workspaceDir.DIRECTORY_SEPARATOR.$filename;
        file_put_contents($savePath, $binary);
        echo json_encode([
            'status' => 'ok',
            'message' => "File successfully saved to $filename",
            'file_path' => $savePath,
            'file_size' => filesize($savePath),
        ]);
        break;

    default:
        echo json_encode([
            'status' => 'ok',
            'message' => 'SiJadwal Multi-Prodi API active',
            'prodis' => array_keys($prodiTemplates),
        ]);
        break;
}
