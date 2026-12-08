<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Services\SiakadExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class ExportController extends Controller
{
    public function download(Request $request, Prodi $prodi, SiakadExportService $exporter): BinaryFileResponse
    {
        $filePath = $exporter->export($prodi);
        $fileName = "template_import_kelas_{$prodi->kode}_TERISI.xlsx";

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function downloadAll(SiakadExportService $exporter): BinaryFileResponse
    {
        $prodis = Prodi::all();
        $zipPath = storage_path('app/exports/SIAKAD_SEMUA_PRODI_TERISI.zip');

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($prodis as $prodi) {
                $filePath = $exporter->export($prodi);
                $entryName = "template_import_kelas_{$prodi->kode}_TERISI.xlsx";
                $zip->addFile($filePath, $entryName);
            }
            $zip->close();
        }

        return response()->download($zipPath, 'SIAKAD_SEMUA_PRODI_TERISI.zip', [
            'Content-Type' => 'application/zip',
        ]);
    }
}
