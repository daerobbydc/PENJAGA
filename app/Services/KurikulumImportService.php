<?php

namespace App\Services;

use App\Models\MataKuliah;
use App\Models\Prodi;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Reader\Csv as CsvReader;
use PhpOffice\PhpSpreadsheet\Reader\Xls as XlsReader;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KurikulumImportService
{
    /**
     * Generate template XLSX file for kurikulum / mata kuliah import
     */
    /**
     * Generate template XLSX file for kurikulum / mata kuliah import
     */
    public function generateTemplate(?string $prodiKode = null): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar MK Kurikulum');

        // Headers
        $headers = [
            'A1' => 'Semester',
            'B1' => 'Kode MK',
            'C1' => 'Nama MK',
            'D1' => 'SKS Teori',
            'E1' => 'SKS Praktek',
            'F1' => 'SKS Total',
            'G1' => 'Kurikulum',
        ];

        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        // Header Style
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E293B'], // Dark slate
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];
        $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $prodi = $prodiKode ? Prodi::where('kode', $prodiKode)->first() : null;
        $existingMks = $prodi ? MataKuliah::where('prodi_id', $prodi->id)->orderBy('semester')->orderBy('kode_mk')->get() : collect();

        $rowIdx = 2;
        if ($existingMks->isNotEmpty()) {
            foreach ($existingMks as $mk) {
                $sheet->setCellValue("A{$rowIdx}", $mk->semester);
                $sheet->setCellValue("B{$rowIdx}", $mk->kode_mk);
                $sheet->setCellValue("C{$rowIdx}", $mk->nama_mk);
                $sheet->setCellValue("D{$rowIdx}", $mk->sks_teori);
                $sheet->setCellValue("E{$rowIdx}", $mk->sks_prak);
                $sheet->setCellValue("F{$rowIdx}", $mk->sks_total);
                $sheet->setCellValue("G{$rowIdx}", $mk->kurikulum ?: '');
                $rowIdx++;
            }
        } else {
            // Example Data Rows
            $prefix = $prodiKode ?: 'BD';
            $examples = [
                [1, "{$prefix}101", 'Pengantar '.($prodiKode ?: 'Bisnis Digital'), 2, 0, 2, '2024'],
                [1, "{$prefix}102", 'Algoritma & Pemrograman Dasar', 1, 2, 3, '2024'],
                [1, "{$prefix}103", 'Komunikasi Bisnis & Presentasi', 2, 0, 2, '2024'],
                [2, "{$prefix}201", 'Basis Data Terapan', 1, 2, 3, '2024'],
                [2, "{$prefix}202", 'Kewirausahaan Digital', 2, 0, 2, '2024'],
                [3, "{$prefix}301", 'Etika Profesi & Hukum Siber', 2, 0, 2, '2020'],
            ];

            foreach ($examples as $row) {
                $sheet->setCellValue("A{$rowIdx}", $row[0]);
                $sheet->setCellValue("B{$rowIdx}", $row[1]);
                $sheet->setCellValue("C{$rowIdx}", $row[2]);
                $sheet->setCellValue("D{$rowIdx}", $row[3]);
                $sheet->setCellValue("E{$rowIdx}", $row[4]);
                $sheet->setCellValue("F{$rowIdx}", $row[5]);
                $sheet->setCellValue("G{$rowIdx}", $row[6]);
                $rowIdx++;
            }
        }

        // Borders & Alignment for data rows
        $lastRow = max(2, $rowIdx - 1);
        $sheet->getStyle("A2:G{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E2E8F0');
        $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("B2:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("D2:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Auto-width columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Save physical file into storage/app/templates
        $outDir = storage_path('app/templates');
        if (! is_dir($outDir)) {
            mkdir($outDir, 0777, true);
        }

        $filename = 'template_import_matakuliah_'.($prodiKode ? strtolower($prodiKode).'_' : '').date('Ymd').'.xlsx';
        $filePath = $outDir.DIRECTORY_SEPARATOR.$filename;

        $writer = new XlsxWriter($spreadsheet);
        $writer->save($filePath);

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }

    /**
     * Import courses from uploaded Excel or CSV file
     */
    public function import(
        UploadedFile $file,
        int $prodiId,
        ?string $defaultKurikulum = null,
        string $duplicateMode = 'update'
    ): array {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if ($ext === 'csv') {
            $reader = new CsvReader;
        } elseif ($ext === 'xls') {
            $reader = new XlsReader;
        } else {
            $reader = new XlsxReader;
        }

        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($path);

        // Determine target sheet
        $sheet = null;
        $sheetCandidates = ['Daftar MK Kurikulum', 'Mata Kuliah', 'MK Kurikulum', 'Kurikulum', 'MK'];
        foreach ($sheetCandidates as $candidate) {
            $sheet = $spreadsheet->getSheetByName($candidate);
            if ($sheet) {
                break;
            }
        }
        if (! $sheet) {
            $sheet = $spreadsheet->getActiveSheet();
        }

        $rows = $sheet->toArray();
        if (empty($rows)) {
            throw new \Exception('File spreadsheet kosong atau tidak terbaca.');
        }

        // Find header row and map columns
        $colMap = null;
        $headerRowIdx = null;

        for ($i = 0; $i < min(15, count($rows)); $i++) {
            $mapping = $this->detectHeaderColumns($rows[$i]);
            if ($mapping !== null) {
                $colMap = $mapping;
                $headerRowIdx = $i;
                break;
            }
        }

        // If no named header found, fallback to standard [Semester, Kode, Nama, SKS]
        if ($colMap === null) {
            $colMap = [
                'semester' => 0,
                'kode' => 1,
                'nama' => 2,
                'sks_total' => 3,
                'sks_teori' => null,
                'sks_prak' => null,
                'kurikulum' => null,
            ];
            $headerRowIdx = 0; // Assume row 0 is header or data
        }

        $dataRows = array_slice($rows, $headerRowIdx + 1);

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $errors = [];

        foreach ($dataRows as $idx => $row) {
            $rowNum = $headerRowIdx + $idx + 2;

            $kodeRaw = $colMap['kode'] !== null ? ($row[$colMap['kode']] ?? '') : '';
            $namaRaw = $colMap['nama'] !== null ? ($row[$colMap['nama']] ?? '') : '';

            $kode = trim((string) $kodeRaw);
            $nama = trim((string) $namaRaw);

            // Skip empty rows
            if ($kode === '' && $nama === '') {
                continue;
            }

            if ($kode === '' || $nama === '') {
                $errors[] = "Baris {$rowNum}: Kode atau Nama MK tidak boleh kosong.";

                continue;
            }

            // SKS parsing
            $teori = $colMap['sks_teori'] !== null && isset($row[$colMap['sks_teori']]) ? (int) $row[$colMap['sks_teori']] : null;
            $prak = $colMap['sks_prak'] !== null && isset($row[$colMap['sks_prak']]) ? (int) $row[$colMap['sks_prak']] : null;
            $total = $colMap['sks_total'] !== null && isset($row[$colMap['sks_total']]) ? (int) $row[$colMap['sks_total']] : null;

            if ($teori !== null && $prak !== null) {
                $sksTeori = max(0, $teori);
                $sksPrak = max(0, $prak);
                $sksTotal = $total ?? ($sksTeori + $sksPrak);
            } elseif ($total !== null && $total > 0) {
                $sksTotal = $total;
                $sksTeori = $total;
                $sksPrak = 0;
            } elseif ($teori !== null) {
                $sksTeori = max(0, $teori);
                $sksPrak = 0;
                $sksTotal = $sksTeori;
            } else {
                $sksTeori = 2;
                $sksPrak = 0;
                $sksTotal = 2;
            }

            // Semester parsing
            $sem = 1;
            if ($colMap['semester'] !== null && isset($row[$colMap['semester']])) {
                $semVal = (int) preg_replace('/[^0-9]/', '', (string) $row[$colMap['semester']]);
                if ($semVal >= 1 && $semVal <= 14) {
                    $sem = $semVal;
                }
            }

            // Kurikulum tag
            $kurikulumTag = null;
            if ($colMap['kurikulum'] !== null && ! empty($row[$colMap['kurikulum']])) {
                $kurikulumTag = trim((string) $row[$colMap['kurikulum']]);
            }
            if (! $kurikulumTag && $defaultKurikulum) {
                $kurikulumTag = trim($defaultKurikulum);
            }
            $kurikulumTag = $kurikulumTag ?: null;

            // Check duplicate by prodi_id & kode_mk
            $existing = MataKuliah::where('prodi_id', $prodiId)
                ->where('kode_mk', $kode)
                ->first();

            $cleanNama = TextHelper::clean($nama);

            if ($existing) {
                if ($duplicateMode === 'skip') {
                    $skippedCount++;

                    continue;
                }

                // Update mode
                $updateData = [
                    'nama_mk' => $nama,
                    'clean_nama' => $cleanNama,
                    'sks_teori' => $sksTeori,
                    'sks_prak' => $sksPrak,
                    'sks_total' => $sksTotal,
                    'semester' => $sem,
                ];
                if ($kurikulumTag !== null) {
                    $updateData['kurikulum'] = $kurikulumTag;
                }
                $existing->update($updateData);
                $updatedCount++;
            } else {
                // Create new
                MataKuliah::create([
                    'prodi_id' => $prodiId,
                    'kode_mk' => $kode,
                    'nama_mk' => $nama,
                    'clean_nama' => $cleanNama,
                    'sks_teori' => $sksTeori,
                    'sks_prak' => $sksPrak,
                    'sks_total' => $sksTotal,
                    'semester' => $sem,
                    'kurikulum' => $kurikulumTag,
                ]);
                $createdCount++;
            }
        }

        return [
            'total' => $createdCount + $updatedCount,
            'created' => $createdCount,
            'updated' => $updatedCount,
            'skipped' => $skippedCount,
            'errors' => $errors,
        ];
    }

    /**
     * Identify column index by inspecting header strings
     */
    protected function detectHeaderColumns(array $row): ?array
    {
        $map = [
            'kode' => null,
            'nama' => null,
            'sks_teori' => null,
            'sks_prak' => null,
            'sks_total' => null,
            'semester' => null,
            'kurikulum' => null,
        ];

        $matchedCount = 0;

        foreach ($row as $colIdx => $val) {
            if ($val === null) {
                continue;
            }
            $header = strtolower(trim((string) $val));
            $cleanHeader = preg_replace('/[^a-z0-9]/', '', $header);

            if ($map['kode'] === null && (
                str_contains($cleanHeader, 'kodemk') ||
                str_contains($cleanHeader, 'kdmk') ||
                $cleanHeader === 'kode' ||
                $cleanHeader === 'kd' ||
                str_contains($cleanHeader, 'kodematakuliah')
            )) {
                $map['kode'] = $colIdx;
                $matchedCount++;
            } elseif ($map['nama'] === null && (
                str_contains($cleanHeader, 'namamk') ||
                str_contains($cleanHeader, 'matakuliah') ||
                str_contains($cleanHeader, 'namamatakuliah') ||
                $cleanHeader === 'nama' ||
                $cleanHeader === 'mk'
            )) {
                $map['nama'] = $colIdx;
                $matchedCount++;
            } elseif ($map['sks_teori'] === null && (
                str_contains($cleanHeader, 'teori') ||
                $cleanHeader === 'skst' ||
                $cleanHeader === 't'
            )) {
                $map['sks_teori'] = $colIdx;
            } elseif ($map['sks_prak'] === null && (
                str_contains($cleanHeader, 'prak') ||
                str_contains($cleanHeader, 'praktikum') ||
                $cleanHeader === 'sksp' ||
                $cleanHeader === 'p'
            )) {
                $map['sks_prak'] = $colIdx;
            } elseif ($map['sks_total'] === null && (
                str_contains($cleanHeader, 'total') ||
                str_contains($cleanHeader, 'skstotal') ||
                str_contains($cleanHeader, 'jmlsks') ||
                str_contains($cleanHeader, 'jumlahsks') ||
                $cleanHeader === 'sks'
            )) {
                $map['sks_total'] = $colIdx;
            } elseif ($map['semester'] === null && (
                str_contains($cleanHeader, 'semester') ||
                str_contains($cleanHeader, 'smt') ||
                $cleanHeader === 'sem'
            )) {
                $map['semester'] = $colIdx;
            } elseif ($map['kurikulum'] === null && (
                str_contains($cleanHeader, 'kurikulum') ||
                str_contains($cleanHeader, 'kur') ||
                str_contains($cleanHeader, 'tahun')
            )) {
                $map['kurikulum'] = $colIdx;
            }
        }

        // Must have at least Kode and Nama to be considered a valid header
        if ($map['kode'] !== null && $map['nama'] !== null) {
            return $map;
        }

        return null;
    }
}
