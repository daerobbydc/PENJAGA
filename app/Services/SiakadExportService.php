<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Prodi;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class SiakadExportService
{
    /**
     * Generate filled SIAKAD template for a given prodi and return output file path
     */
    public function export(Prodi $prodi): string
    {
        $basePath = base_path();
        $templateFile = $basePath.DIRECTORY_SEPARATOR.($prodi->template_filename ?: 'template_import_kelas.xlsx');
        if (! file_exists($templateFile)) {
            $templateFile = $basePath.DIRECTORY_SEPARATOR.'template_import_kelas.xlsx';
        }

        $reader = new XlsxReader;
        $spreadsheet = $reader->load($templateFile);

        $sheet = $spreadsheet->getSheetByName('Format Isian');
        if (! $sheet) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Format Isian');
        }

        // Set Headers
        $headers = [
            'Kode MK (Isian Lihat Daftar MK Kurikulum)',
            'Sistem Kuliah (Isian lihat Daftar Sistem Kuliah, Gunakan Pemisah Koma " , " Untuk Mendatakan Sebaran Sistem Kuliah)',
            'Nama Kelas (Isian)',
            'Kelas Mahasiswa (Akan Mengisi Pada Detail Kelas, Isian Lihat Daftar Kelas Mahasiswa)',
            'Sebaran Kelas Mahasiswa (Gunakan Pemisah Koma " , " Untuk Mendatakan Sebaran Kelas Mahasiswa, Isian Lihat Daftar Kelas Mahasiswa)',
            'Hari (Isian 1-7, 1 = Senin, dst)',
            'Jam Mulai (Lihat Daftar Slot Waktu)',
            'Jam Selesai (Lihat Daftar Slot Waktu)',
            'Ruangan (Lihat Daftar Ruangan)',
            'Kapasitas (Isian)',
            'Dosen Pengajar (Pilih dari daftar dosen, gunakan NIP, maksimal 1 dosen per kelas)',
        ];

        foreach ($headers as $colIdx => $head) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}1", $head);
        }

        // Load Schedules (Grouped and sorted sequentially by Class, then Day, then Time)
        $jadwals = Jadwal::with(['mataKuliah', 'dosen', 'ruangan'])
            ->where('prodi_id', $prodi->id)
            ->orderByRaw("nama_kelas IS NULL, nama_kelas = '', nama_kelas ASC")
            ->orderBy('hari', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $rowIndex = 2;
        foreach ($jadwals as $j) {
            $sheet->setCellValue("A{$rowIndex}", $j->mataKuliah?->kode_mk ?? '');
            $sheet->setCellValue("B{$rowIndex}", $j->sistem_kuliah);
            $sheet->setCellValue("C{$rowIndex}", $j->nama_kelas);
            $sheet->setCellValue("D{$rowIndex}", $j->id_kelas_mhs);
            $sheet->setCellValue("E{$rowIndex}", $j->sebaran_kelas);
            $sheet->setCellValue("F{$rowIndex}", $j->hari);
            $sheet->setCellValue("G{$rowIndex}", $j->jam_mulai);
            $sheet->setCellValue("H{$rowIndex}", $j->jam_selesai);
            $sheet->setCellValue("I{$rowIndex}", $j->ruangan?->kode_siakad ?? '');
            $sheet->setCellValue("J{$rowIndex}", $j->kapasitas);
            $sheet->setCellValue("K{$rowIndex}", $j->dosen?->nip ?? '');

            $rowIndex++;
        }

        // Output to storage/app
        $outDir = storage_path('app/exports');
        if (! is_dir($outDir)) {
            mkdir($outDir, 0777, true);
        }

        $outFilename = "template_import_kelas_{$prodi->kode}_TERISI.xlsx";
        $outPath = $outDir.DIRECTORY_SEPARATOR.$outFilename;

        $writer = new XlsxWriter($spreadsheet);
        $writer->save($outPath);

        return $outPath;
    }
}
