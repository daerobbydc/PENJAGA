<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Rps;
use App\Services\RpsLocalParserService;
use App\Services\RpsWordExporterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RpsConverterController extends Controller
{
    public function __construct(
        protected RpsLocalParserService $parserService,
        protected RpsWordExporterService $wordExporter
    ) {}

    /**
     * Extract meetings and general RPS info from uploaded PDF or generate default drafts.
     */
    public function extract(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pdf_file' => 'nullable|file|mimes:pdf|max:25600',
            'nama_mk' => 'nullable|string|max:255',
            'kode_mk' => 'nullable|string|max:50',
            'kurikulum' => 'nullable|string|max:50',
        ]);

        $namaMk = $validated['nama_mk'] ?? null;
        $kodeMk = $validated['kode_mk'] ?? null;
        $kurikulum = $validated['kurikulum'] ?? null;

        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $parsed = $this->parserService->parsePdf($file->getRealPath(), $kodeMk, $namaMk, $kurikulum);
            $meetings = $parsed['meetings'];
            $rpsInfo = $parsed['rps_info'];
            $message = 'Dokumen PDF RPS berhasil diekstrak.';
        } else {
            $meetings = $this->parserService->generateDefaultMeetings($namaMk);
            $rpsInfo = $this->parserService->generateDefaultRpsInfo($kodeMk, $namaMk, $kurikulum);
            $message = 'Draf standar informasi RPS dan 16 pertemuan berhasil dibuat.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $meetings,
            'rps_info' => $rpsInfo,
            'kode_mk' => $kodeMk,
            'nama_mk' => $namaMk,
            'kurikulum' => $kurikulum,
        ]);
    }

    /**
     * Get saved RPS data for a specific Mata Kuliah.
     */
    public function show(MataKuliah $mataKuliah): JsonResponse
    {
        $rps = $mataKuliah->rps()->with('meetings')->first();

        if (! $rps) {
            return response()->json([
                'success' => true,
                'has_rps' => false,
                'rps_info' => null,
                'data' => [],
                'kode_mk' => $mataKuliah->kode_mk,
                'nama_mk' => $mataKuliah->nama_mk,
                'kurikulum' => $mataKuliah->kurikulum,
            ]);
        }

        $rpsInfo = [
            'kurikulum' => $rps->kurikulum ?: $mataKuliah->kurikulum,
            'kode_mk' => $rps->kode_mk ?: $mataKuliah->kode_mk,
            'nama_mk' => $rps->nama_mk ?: $mataKuliah->nama_mk,
            'prodi_nama' => $rps->prodi_nama ?: ($mataKuliah->prodi?->nama ?: 'D4 Bisnis Digital'),
            'fakultas' => $rps->fakultas ?: 'POLITEKNIK KRAKATAU',
            'sks_total' => $rps->sks_total ?: ($mataKuliah->sks_total ?: 3),
            'sks_teori' => $rps->sks_teori ?: ($mataKuliah->sks_teori ?: 2),
            'sks_prak' => $rps->sks_prak ?: ($mataKuliah->sks_prak ?: 1),
            'semester' => $rps->semester ?: ($mataKuliah->semester ?: 1),
            'rumpun_mk' => $rps->rumpun_mk ?: 'Bisnis & Manajemen Digital',
            'dosen_pengampu' => $rps->dosen_pengampu ?: 'ANISA KUSUMAWARDANI, MBA',
            'koordinator_rmk' => $rps->koordinator_rmk ?: ($rps->dosen_pengampu ?: 'ANISA KUSUMAWARDANI, MBA'),
            'kaprodi' => $rps->kaprodi ?: ($rps->dosen_pengampu ?: 'ANISA KUSUMAWARDANI, MBA'),
            'matakuliah_syarat' => $rps->matakuliah_syarat ?: '-',
            'cpl_prodi' => $rps->cpl_prodi ?: '',
            'bahan_kajian' => $rps->bahan_kajian ?: '',
            'rencana_evaluasi' => $rps->rencana_evaluasi ?: '',
            'tanggal_penyusunan' => $rps->tanggal_penyusunan ?: '',
            'deskripsi_ind' => $rps->deskripsi_ind ?: '',
            'deskripsi_eng' => $rps->deskripsi_eng ?: '',
            'tujuan_mk' => $rps->tujuan_mk ?: '',
            'materi_pembelajaran' => $rps->materi_pembelajaran ?: '',
            'pustaka_utama' => $rps->pustaka_utama ?: '',
            'pustaka_pendukung' => $rps->pustaka_pendukung ?: '',
            'media_software' => $rps->media_software ?: '',
            'media_hardware' => $rps->media_hardware ?: '',
        ];

        $meetings = $rps->meetings->map(fn ($m) => [
            'pertemuan_ke' => (int) $m->pertemuan_ke,
            'cpmk' => $m->cpmk ?: '',
            'sub_cpmk' => $m->sub_cpmk ?: '',
            'id_jenis' => $m->id_jenis ?: 'K',
            'materi_ind' => $m->materi_ind ?: '',
            'materi_en' => $m->materi_en ?: '',
            'indikator' => $m->indikator ?: '',
            'bentuk_kriteria' => $m->bentuk_kriteria ?: '',
            'metode_luring' => $m->metode_luring ?: '',
            'metode_daring' => $m->metode_daring ?: '',
            'bobot' => (float) $m->bobot,
        ])->values()->all();

        return response()->json([
            'success' => true,
            'has_rps' => true,
            'rps_info' => $rpsInfo,
            'data' => $meetings,
            'kode_mk' => $mataKuliah->kode_mk,
            'nama_mk' => $mataKuliah->nama_mk,
            'kurikulum' => $mataKuliah->kurikulum,
            'updated_at' => $rps->updated_at?->format('d M Y H:i'),
        ]);
    }

    /**
     * Save or update RPS profile and 16 meetings into database.
     */
    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'nullable|integer',
            'kode_mk' => 'nullable|string|max:50',
            'nama_mk' => 'nullable|string|max:255',
            'kurikulum' => 'nullable|string|max:50',
            'rps_info' => 'required|array',
            'rps_info.kode_mk' => 'nullable|string|max:50',
            'rps_info.nama_mk' => 'nullable|string|max:255',
            'rps_info.kurikulum' => 'nullable|string|max:50',
            'rps_info.prodi_nama' => 'nullable|string|max:100',
            'rps_info.fakultas' => 'nullable|string|max:100',
            'rps_info.sks_teori' => 'nullable|integer',
            'rps_info.sks_prak' => 'nullable|integer',
            'rps_info.sks_total' => 'nullable|integer',
            'rps_info.semester' => 'nullable|integer',
            'rps_info.rumpun_mk' => 'nullable|string|max:100',
            'rps_info.dosen_pengampu' => 'nullable|string|max:255',
            'rps_info.koordinator_rmk' => 'nullable|string|max:255',
            'rps_info.kaprodi' => 'nullable|string|max:255',
            'rps_info.matakuliah_syarat' => 'nullable|string|max:255',
            'rps_info.cpl_prodi' => 'nullable|string',
            'rps_info.bahan_kajian' => 'nullable|string',
            'rps_info.rencana_evaluasi' => 'nullable|string',
            'rps_info.tanggal_penyusunan' => 'nullable|string|max:50',
            'rps_info.deskripsi_ind' => 'nullable|string',
            'rps_info.deskripsi_eng' => 'nullable|string',
            'rps_info.tujuan_mk' => 'nullable|string',
            'rps_info.materi_pembelajaran' => 'nullable|string',
            'rps_info.pustaka_utama' => 'nullable|string',
            'rps_info.pustaka_pendukung' => 'nullable|string',
            'rps_info.media_software' => 'nullable|string',
            'rps_info.media_hardware' => 'nullable|string',
            'meetings' => 'required|array|min:1',
            'meetings.*.pertemuan_ke' => 'required|integer',
            'meetings.*.cpmk' => 'nullable|string|max:50',
            'meetings.*.sub_cpmk' => 'nullable|string',
            'meetings.*.id_jenis' => 'required|string|max:10',
            'meetings.*.materi_ind' => 'nullable|string',
            'meetings.*.materi_en' => 'nullable|string',
            'meetings.*.indikator' => 'nullable|string',
            'meetings.*.bentuk_kriteria' => 'nullable|string',
            'meetings.*.metode_luring' => 'nullable|string',
            'meetings.*.metode_daring' => 'nullable|string',
            'meetings.*.bobot' => 'nullable|numeric',
        ]);

        $mkId = $validated['mata_kuliah_id'] ?? null;
        $mataKuliah = null;
        if ($mkId) {
            $mataKuliah = MataKuliah::find($mkId);
        }

        $effectiveKode = $validated['kode_mk']
            ?? ($validated['rps_info']['kode_mk'] ?? ($mataKuliah?->kode_mk ?? ''));
        $effectiveNama = $validated['nama_mk']
            ?? ($validated['rps_info']['nama_mk'] ?? ($mataKuliah?->nama_mk ?? ''));
        $effectiveKurikulum = $validated['kurikulum']
            ?? ($validated['rps_info']['kurikulum'] ?? ($mataKuliah?->kurikulum ?? ''));

        if (! $mataKuliah && $effectiveKode) {
            $mataKuliah = MataKuliah::where('kode_mk', $effectiveKode)->first();
        }

        $rpsInfo = $validated['rps_info'];

        $rps = DB::transaction(function () use ($mataKuliah, $effectiveKode, $effectiveNama, $effectiveKurikulum, $rpsInfo, $validated) {
            $matchAttributes = $mataKuliah
                ? ['mata_kuliah_id' => $mataKuliah->id]
                : ['kode_mk' => $effectiveKode, 'kurikulum' => $effectiveKurikulum];

            $rps = Rps::updateOrCreate($matchAttributes, [
                'mata_kuliah_id' => $mataKuliah?->id,
                'kode_mk' => $effectiveKode,
                'nama_mk' => $effectiveNama,
                'kurikulum' => $effectiveKurikulum,
                'prodi_nama' => $rpsInfo['prodi_nama'] ?? ($mataKuliah?->prodi?->nama ?? null),
                'fakultas' => $rpsInfo['fakultas'] ?? 'POLITEKNIK KRAKATAU',
                'sks_teori' => $rpsInfo['sks_teori'] ?? ($mataKuliah?->sks_teori ?? null),
                'sks_prak' => $rpsInfo['sks_prak'] ?? ($mataKuliah?->sks_prak ?? null),
                'sks_total' => $rpsInfo['sks_total'] ?? ($mataKuliah?->sks_total ?? null),
                'semester' => $rpsInfo['semester'] ?? ($mataKuliah?->semester ?? null),
                'rumpun_mk' => $rpsInfo['rumpun_mk'] ?? null,
                'dosen_pengampu' => $rpsInfo['dosen_pengampu'] ?? null,
                'koordinator_rmk' => $rpsInfo['koordinator_rmk'] ?? null,
                'kaprodi' => $rpsInfo['kaprodi'] ?? null,
                'matakuliah_syarat' => $rpsInfo['matakuliah_syarat'] ?? null,
                'cpl_prodi' => $rpsInfo['cpl_prodi'] ?? null,
                'bahan_kajian' => $rpsInfo['bahan_kajian'] ?? null,
                'rencana_evaluasi' => $rpsInfo['rencana_evaluasi'] ?? null,
                'tanggal_penyusunan' => $rpsInfo['tanggal_penyusunan'] ?? date('Y-m-d'),
                'deskripsi_ind' => $rpsInfo['deskripsi_ind'] ?? null,
                'deskripsi_eng' => $rpsInfo['deskripsi_eng'] ?? null,
                'tujuan_mk' => $rpsInfo['tujuan_mk'] ?? null,
                'materi_pembelajaran' => $rpsInfo['materi_pembelajaran'] ?? null,
                'pustaka_utama' => $rpsInfo['pustaka_utama'] ?? null,
                'pustaka_pendukung' => $rpsInfo['pustaka_pendukung'] ?? null,
                'media_software' => $rpsInfo['media_software'] ?? null,
                'media_hardware' => $rpsInfo['media_hardware'] ?? null,
            ]);

            // Replace existing meetings
            $rps->meetings()->delete();

            $meetingInserts = [];
            $now = now();
            foreach ($validated['meetings'] as $m) {
                $meetingInserts[] = [
                    'rps_id' => $rps->id,
                    'pertemuan_ke' => (int) $m['pertemuan_ke'],
                    'cpmk' => $m['cpmk'] ?? null,
                    'sub_cpmk' => $m['sub_cpmk'] ?? null,
                    'id_jenis' => strtoupper((string) ($m['id_jenis'] ?? 'K')),
                    'materi_ind' => $m['materi_ind'] ?? null,
                    'materi_en' => $m['materi_en'] ?? null,
                    'indikator' => $m['indikator'] ?? null,
                    'bentuk_kriteria' => $m['bentuk_kriteria'] ?? null,
                    'metode_luring' => $m['metode_luring'] ?? null,
                    'metode_daring' => $m['metode_daring'] ?? null,
                    'bobot' => (float) ($m['bobot'] ?? 0),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (! empty($meetingInserts)) {
                $rps->meetings()->createMany($meetingInserts);
            }

            return $rps;
        });

        return response()->json([
            'success' => true,
            'message' => 'Data RPS berhasil disimpan ke database.',
            'rps_id' => $rps->id,
            'mata_kuliah_id' => $mataKuliah?->id,
            'updated_at' => $rps->updated_at?->format('d M Y H:i'),
        ]);
    }

    /**
     * Export general RPS information into Template RPS.xlsx format.
     */
    public function exportHeaderExcel(Request $request): BinaryFileResponse|JsonResponse
    {
        $validated = $request->validate([
            'kurikulum' => 'nullable|string|max:50',
            'kode_mk' => 'required|string|max:50',
            'tanggal_penyusunan' => 'nullable|string|max:50',
            'deskripsi_ind' => 'nullable|string',
            'deskripsi_eng' => 'nullable|string',
            'tujuan_mk' => 'nullable|string',
            'materi_pembelajaran' => 'nullable|string',
            'pustaka_utama' => 'nullable|string',
            'pustaka_pendukung' => 'nullable|string',
            'media_software' => 'nullable|string',
            'media_hardware' => 'nullable|string',
        ]);

        $templatePath = base_path('Template RPS.xlsx');
        if (! file_exists($templatePath)) {
            return response()->json([
                'success' => false,
                'message' => 'File master Template RPS.xlsx tidak ditemukan di direktori root.',
            ], 404);
        }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getSheetByName('Format Isian') ?? $spreadsheet->getActiveSheet();

        // Clear existing rows starting from row 2
        $highestRow = $sheet->getHighestRow();
        if ($highestRow >= 2) {
            for ($r = 2; $r <= $highestRow; $r++) {
                for ($c = 1; $c <= 11; $c++) {
                    $sheet->setCellValue([$c, $r], '');
                }
            }
        }

        $row = 2;
        $sheet->setCellValue([1, $row], (string) ($validated['kurikulum'] ?? ''));
        $sheet->setCellValue([2, $row], (string) ($validated['kode_mk'] ?? ''));
        $sheet->setCellValue([3, $row], (string) ($validated['tanggal_penyusunan'] ?? date('Y-m-d')));
        $sheet->setCellValue([4, $row], (string) ($validated['deskripsi_ind'] ?? ''));
        $sheet->setCellValue([5, $row], (string) ($validated['deskripsi_eng'] ?? ''));
        $sheet->setCellValue([6, $row], (string) ($validated['tujuan_mk'] ?? ''));
        $sheet->setCellValue([7, $row], (string) ($validated['materi_pembelajaran'] ?? ''));
        $sheet->setCellValue([8, $row], (string) ($validated['pustaka_utama'] ?? ''));
        $sheet->setCellValue([9, $row], (string) ($validated['pustaka_pendukung'] ?? ''));
        $sheet->setCellValue([10, $row], (string) ($validated['media_software'] ?? ''));
        $sheet->setCellValue([11, $row], (string) ($validated['media_hardware'] ?? ''));

        // Styles
        $sheet->getStyle("A{$row}:K{$row}")->getAlignment()
            ->setWrapText(true)
            ->setVertical(Alignment::VERTICAL_TOP);

        $sheet->getStyle("A{$row}:C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("A{$row}:K{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $safeKode = preg_replace('/[^A-Za-z0-9_-]/', '_', $validated['kode_mk']);
        $fileName = 'Template_RPS_'.$safeKode.'_'.date('Ymd_His').'.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'rps_hdr_').'.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Export reviewed RPS meetings into Template Rincian RPS.xlsx format.
     */
    public function exportExcel(Request $request): BinaryFileResponse|JsonResponse
    {
        $validated = $request->validate([
            'meetings' => 'required|array|min:1',
            'meetings.*.pertemuan_ke' => 'required',
            'meetings.*.cpmk' => 'nullable|string',
            'meetings.*.id_jenis' => 'required|string',
            'meetings.*.materi_ind' => 'nullable|string',
            'meetings.*.materi_en' => 'nullable|string',
            'meetings.*.indikator' => 'nullable|string',
            'meetings.*.bentuk_kriteria' => 'nullable|string',
            'meetings.*.metode_luring' => 'nullable|string',
            'meetings.*.metode_daring' => 'nullable|string',
            'meetings.*.bobot' => 'nullable|numeric',
            'kode_mk' => 'nullable|string',
            'nama_mk' => 'nullable|string',
        ]);

        $templatePath = base_path('Template Rincian RPS.xlsx');
        if (! file_exists($templatePath)) {
            return response()->json([
                'success' => false,
                'message' => 'File master Template Rincian RPS.xlsx tidak ditemukan di direktori root.',
            ], 404);
        }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getSheetByName('Format Isian') ?? $spreadsheet->getActiveSheet();

        // Clear existing rows starting from row 2
        $highestRow = $sheet->getHighestRow();
        if ($highestRow >= 2) {
            for ($r = 2; $r <= $highestRow; $r++) {
                for ($c = 1; $c <= 10; $c++) {
                    $sheet->setCellValue([$c, $r], '');
                }
            }
        }

        $row = 2;
        foreach ($validated['meetings'] as $meeting) {
            $sheet->setCellValue([1, $row], (int) $meeting['pertemuan_ke']);
            $sheet->setCellValue([2, $row], (string) ($meeting['cpmk'] ?? ''));
            $sheet->setCellValue([3, $row], strtoupper((string) ($meeting['id_jenis'] ?? 'K')));
            $sheet->setCellValue([4, $row], (string) ($meeting['materi_ind'] ?? ''));
            $sheet->setCellValue([5, $row], (string) ($meeting['materi_en'] ?? ''));
            $sheet->setCellValue([6, $row], (string) ($meeting['indikator'] ?? ''));
            $sheet->setCellValue([7, $row], (string) ($meeting['bentuk_kriteria'] ?? ''));
            $sheet->setCellValue([8, $row], (string) ($meeting['metode_luring'] ?? ''));
            $sheet->setCellValue([9, $row], (string) ($meeting['metode_daring'] ?? ''));
            $sheet->setCellValue([10, $row], (float) ($meeting['bobot'] ?? 0));

            // Enable wrap text and align top
            $sheet->getStyle("A{$row}:J{$row}")->getAlignment()
                ->setWrapText(true)
                ->setVertical(Alignment::VERTICAL_TOP);

            // Center alignment for code and numbers
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("J{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Light border
            $sheet->getStyle("A{$row}:J{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $row++;
        }

        // Generate clean filename
        $safeKode = ! empty($validated['kode_mk'])
            ? preg_replace('/[^A-Za-z0-9_-]/', '_', $validated['kode_mk'])
            : 'MataKuliah';
        $fileName = 'Template_Rincian_RPS_'.$safeKode.'_'.date('Ymd_His').'.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'rps_').'.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Export complete RPS profile and 16 meetings into Microsoft Word (.docx) document.
     */
    public function exportDocx(Request $request): BinaryFileResponse|JsonResponse
    {
        $validated = $request->validate([
            'rps_info' => 'required|array',
            'meetings' => 'required|array|min:1',
            'kode_mk' => 'nullable|string',
            'nama_mk' => 'nullable|string',
        ]);

        $rpsInfo = $validated['rps_info'];
        $mkKode = $validated['kode_mk'] ?? ($rpsInfo['kode_mk'] ?? null);
        if ($mkKode) {
            $mk = MataKuliah::where('kode_mk', $mkKode)->with('prodi')->first();
            if ($mk) {
                $rpsInfo['nama_mk'] = ! empty($rpsInfo['nama_mk']) ? $rpsInfo['nama_mk'] : $mk->nama_mk;
                $rpsInfo['prodi_nama'] = ! empty($rpsInfo['prodi_nama']) ? $rpsInfo['prodi_nama'] : ($mk->prodi?->nama ?: 'D4 Bisnis Digital');
                $rpsInfo['sks_total'] = ! empty($rpsInfo['sks_total']) ? $rpsInfo['sks_total'] : $mk->sks_total;
                $rpsInfo['sks_teori'] = ! empty($rpsInfo['sks_teori']) ? $rpsInfo['sks_teori'] : $mk->sks_teori;
                $rpsInfo['sks_prak'] = ! empty($rpsInfo['sks_prak']) ? $rpsInfo['sks_prak'] : $mk->sks_prak;
                $rpsInfo['semester'] = ! empty($rpsInfo['semester']) ? $rpsInfo['semester'] : $mk->semester;
                $rpsInfo['kurikulum'] = ! empty($rpsInfo['kurikulum']) ? $rpsInfo['kurikulum'] : $mk->kurikulum;
            }
        }

        $safeKode = ! empty($validated['kode_mk'])
            ? preg_replace('/[^A-Za-z0-9_-]/', '_', $validated['kode_mk'])
            : (! empty($rpsInfo['kode_mk'])
                ? preg_replace('/[^A-Za-z0-9_-]/', '_', $rpsInfo['kode_mk'])
                : 'MataKuliah');

        $fileName = 'RPS_'.$safeKode.'_'.date('Ymd_His').'.docx';

        $tempFile = $this->wordExporter->generateDocx($rpsInfo, $validated['meetings']);

        return response()->download($tempFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
