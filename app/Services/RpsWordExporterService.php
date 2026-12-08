<?php

namespace App\Services;

use ZipArchive;

class RpsWordExporterService
{
    /**
     * Generate standard OpenXML (.docx) document from RPS profile information and 16 meeting rows.
     *
     * @param  array<string, mixed>  $rpsInfo
     * @param  array<int, array<string, mixed>>  $meetings
     * @return string Path to the generated .docx file
     */
    public function generateDocx(array $rpsInfo, array $meetings, ?string $outputPath = null): string
    {
        $destFile = $outputPath ?: tempnam(sys_get_temp_dir(), 'rps_word_').'.docx';

        $zip = new ZipArchive;
        if ($zip->open($destFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("Tidak dapat membuat berkas docx di {$destFile}");
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'.
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'.
            '<Default Extension="xml" ContentType="application/xml"/>'.
            '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'.
            '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'.
            '</Relationships>';

        $documentXml = $this->buildDocumentXml($rpsInfo, $meetings);

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('word/document.xml', $documentXml);
        $zip->close();

        return $destFile;
    }

    /**
     * Build the OpenXML WordprocessingML content.
     *
     * @param  array<string, mixed>  $rpsInfo
     * @param  array<int, array<string, mixed>>  $meetings
     */
    /**
     * Build the OpenXML WordprocessingML content.
     *
     * @param  array<string, mixed>  $rpsInfo
     * @param  array<int, array<string, mixed>>  $meetings
     */
    protected function buildDocumentXml(array $rpsInfo, array $meetings): string
    {
        $namaMk = ! empty($rpsInfo['nama_mk']) ? $rpsInfo['nama_mk'] : 'Mata Kuliah';
        $kodeMk = ! empty($rpsInfo['kode_mk']) ? $rpsInfo['kode_mk'] : '-';
        $prodiNama = ! empty($rpsInfo['prodi_nama']) ? $rpsInfo['prodi_nama'] : 'D4 Bisnis Digital';
        $fakultas = ! empty($rpsInfo['fakultas']) ? $rpsInfo['fakultas'] : 'POLITEKNIK KRAKATAU';
        $kurikulum = ! empty($rpsInfo['kurikulum']) ? $rpsInfo['kurikulum'] : date('Y');
        $tgl = ! empty($rpsInfo['tanggal_penyusunan']) ? $rpsInfo['tanggal_penyusunan'] : date('Y-m-d');
        $deskripsiInd = ! empty($rpsInfo['deskripsi_ind']) ? $rpsInfo['deskripsi_ind'] : '-';
        $deskripsiEng = ! empty($rpsInfo['deskripsi_eng']) ? $rpsInfo['deskripsi_eng'] : '-';
        $tujuanMk = ! empty($rpsInfo['tujuan_mk']) ? $rpsInfo['tujuan_mk'] : '-';
        $cplProdi = ! empty($rpsInfo['cpl_prodi']) ? $rpsInfo['cpl_prodi'] : '-';
        $bahanKajian = ! empty($rpsInfo['bahan_kajian']) ? $rpsInfo['bahan_kajian'] : (! empty($rpsInfo['materi_pembelajaran']) ? $rpsInfo['materi_pembelajaran'] : '-');
        $pustakaUtama = ! empty($rpsInfo['pustaka_utama']) ? $rpsInfo['pustaka_utama'] : '-';
        $pustakaPendukung = ! empty($rpsInfo['pustaka_pendukung']) ? $rpsInfo['pustaka_pendukung'] : '-';
        $mediaSw = ! empty($rpsInfo['media_software']) ? $rpsInfo['media_software'] : '-';
        $mediaHw = ! empty($rpsInfo['media_hardware']) ? $rpsInfo['media_hardware'] : '-';
        $rumpunMk = ! empty($rpsInfo['rumpun_mk']) ? $rpsInfo['rumpun_mk'] : 'Bisnis & Manajemen Digital';
        $sksTotal = $rpsInfo['sks_total'] ?? 3;
        $sksTeori = $rpsInfo['sks_teori'] ?? max(1, $sksTotal - 1);
        $sksPrak = $rpsInfo['sks_prak'] ?? min(1, $sksTotal > 2 ? 1 : 0);
        $semester = $rpsInfo['semester'] ?? 1;
        $dosenPengampu = ! empty($rpsInfo['dosen_pengampu']) ? $rpsInfo['dosen_pengampu'] : 'ANISA KUSUMAWARDANI, MBA';
        $koordinatorRmk = ! empty($rpsInfo['koordinator_rmk']) ? $rpsInfo['koordinator_rmk'] : $dosenPengampu;
        $kaprodi = ! empty($rpsInfo['kaprodi']) ? $rpsInfo['kaprodi'] : $dosenPengampu;
        $matakuliahSyarat = ! empty($rpsInfo['matakuliah_syarat']) ? $rpsInfo['matakuliah_syarat'] : '-';
        $rencanaEvaluasi = $rpsInfo['rencana_evaluasi'] ?? '';

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '.
            'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'.
            '<w:body>';

        // Header Title (KOP)
        $xml .= '<w:p>'.
            '<w:pPr><w:jc w:val="center"/><w:spacing w:after="40"/></w:pPr>'.
            '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="28"/><w:color w:val="0F172A"/></w:rPr>'.
            '<w:t>'.$this->cleanXmlText(strtoupper($fakultas)).'</w:t></w:r>'.
            '</w:p>';

        $xml .= '<w:p>'.
            '<w:pPr><w:jc w:val="center"/><w:spacing w:after="60"/></w:pPr>'.
            '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="24"/><w:color w:val="334155"/></w:rPr>'.
            '<w:t>PROGRAM STUDI: '.$this->cleanXmlText(strtoupper($prodiNama)).'</w:t></w:r>'.
            '</w:p>';

        $xml .= '<w:p>'.
            '<w:pPr><w:jc w:val="center"/><w:spacing w:after="200"/></w:pPr>'.
            '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="24"/><w:color w:val="1E3A8A"/></w:rPr>'.
            '<w:t>RENCANA PEMBELAJARAN SEMESTER (RPS)</w:t></w:r>'.
            '</w:p>';

        // Table 1: Profil & Identitas Mata Kuliah
        $tblPr = '<w:tblPr>'.
            '<w:tblW w:w="14570" w:type="dxa"/>'.
            '<w:jc w:val="center"/>'.
            '<w:tblBorders>'.
            '<w:top w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'.
            '<w:left w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'.
            '<w:bottom w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'.
            '<w:right w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'.
            '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="E2E8F0"/>'.
            '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="E2E8F0"/>'.
            '</w:tblBorders>'.
            '</w:tblPr>';

        $xml .= '<w:tbl>'.$tblPr;

        // Row 1: Header Labels
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('MATA KULIAH (MK)', true, 18), 3500, 'F1F5F9').
            $this->makeCell($this->toParagraphs('KODE MK', true, 18), 2000, 'F1F5F9').
            $this->makeCell($this->toParagraphs('RUMPUN MK', true, 18), 2200, 'F1F5F9').
            $this->makeCell($this->toParagraphs('BOBOT (SKS)', true, 18), 2000, 'F1F5F9').
            $this->makeCell($this->toParagraphs('SEMESTER', true, 18), 1600, 'F1F5F9').
            $this->makeCell($this->toParagraphs('TGL PENYUSUNAN', true, 18), 3270, 'F1F5F9').
            '</w:tr>';

        // Row 2: Values
        $bobotDisplay = "{$sksTotal} SKS (Teori: {$sksTeori}, Prak: {$sksPrak})";
        $semesterDisplay = "Semester {$semester}";
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs($namaMk, true, 19), 3500).
            $this->makeCell($this->toParagraphs($kodeMk, true, 19), 2000).
            $this->makeCell($this->toParagraphs($rumpunMk, false, 18), 2200).
            $this->makeCell($this->toParagraphs($bobotDisplay, false, 18), 2000).
            $this->makeCell($this->toParagraphs($semesterDisplay, false, 18), 1600).
            $this->makeCell($this->toParagraphs($tgl, false, 18), 3270).
            '</w:tr>';

        // Row 3: Otorisasi Singkat
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('OTORISASI / PENGESAHAN', true, 18), 3500, 'F8FAFC').
            $this->makeCell($this->toParagraphs("Dosen Pengembang RPS:\n\n".$dosenPengampu, false, 18), 4200, 'FFFFFF').
            $this->makeCell($this->toParagraphs("Koordinator RMK:\n\n".$koordinatorRmk, false, 18), 3600, 'FFFFFF').
            $this->makeCell($this->toParagraphs("Ketua Program Studi:\n\n".$kaprodi, false, 18), 3270, 'FFFFFF').
            '</w:tr>';

        // Row 4: CPL-PRODI
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs("CAPAIAN PEMBELAJARAN LULUSAN\n(CPL-PRODI)", true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($this->toParagraphs($cplProdi, false, 18), 5, 11070).
            '</w:tr>';

        // Row 5: CPMK & Materi Pokok
        $cpmkContent = $this->toParagraphs($tujuanMk, false, 18);
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs("CAPAIAN PEMBELAJARAN\nMATA KULIAH (CPMK)", true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($cpmkContent, 5, 11070).
            '</w:tr>';

        // Row 6: Deskripsi Singkat
        $descContent = $this->toParagraphs($deskripsiInd, false, 18).
            $this->toParagraphs('[English Description] '.$deskripsiEng, false, 17);
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('DESKRIPSI SINGKAT MATA KULIAH', true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($descContent, 5, 11070).
            '</w:tr>';

        // Row 7: Bahan Kajian
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs("BAHAN KAJIAN /\nPOKOK BAHASAN", true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($this->toParagraphs($bahanKajian, false, 18), 5, 11070).
            '</w:tr>';

        // Row 8: Pustaka
        $pustakaContent = $this->toParagraphs("Pustaka Utama:\n".$pustakaUtama, false, 18).
            $this->toParagraphs("Pustaka Pendukung:\n".$pustakaPendukung, false, 18);
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('PUSTAKA / REFERENSI', true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($pustakaContent, 5, 11070).
            '</w:tr>';

        // Row 9: Media Pembelajaran
        $mediaContent = $this->toParagraphs('Perangkat Lunak (Software): '.$mediaSw, false, 18).
            $this->toParagraphs('Perangkat Keras (Hardware): '.$mediaHw, false, 18);
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('MEDIA PEMBELAJARAN', true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($mediaContent, 5, 11070).
            '</w:tr>';

        // Row 10: Dosen Pengampu
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('DOSEN PENGAMPU / TEAM', true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($this->toParagraphs($dosenPengampu, false, 18), 5, 11070).
            '</w:tr>';

        // Row 11: Matakuliah Syarat
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('MATAKULIAH SYARAT', true, 18), 3500, 'F8FAFC').
            $this->makeSpannedCell($this->toParagraphs($matakuliahSyarat, false, 18), 5, 11070).
            '</w:tr>';

        $xml .= '</w:tbl>';

        // Spacer
        $xml .= '<w:p><w:pPr><w:spacing w:before="240" w:after="120"/></w:pPr></w:p>';

        // Table 2 Title
        $xml .= '<w:p>'.
            '<w:pPr><w:spacing w:before="120" w:after="120"/></w:pPr>'.
            '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="22"/><w:color w:val="1E3A8A"/></w:rPr>'.
            '<w:t>MATRIKS RENCANA PEMBELAJARAN (16 PERTEMUAN)</w:t></w:r>'.
            '</w:p>';

        // Table 2: 16 Meetings
        $xml .= '<w:tbl>'.$tblPr;

        $colWidths = [
            'mg' => 700,
            'sub_cpmk' => 2800,
            'indikator' => 2000,
            'kriteria' => 2200,
            'luring' => 2200,
            'daring' => 1470,
            'materi' => 2400,
            'bobot' => 800,
        ];

        // Table 2 Header
        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs("Mg\nKe-", true, 17), $colWidths['mg'], 'E2E8F0').
            $this->makeCell($this->toParagraphs("Kemampuan Akhir Tiap\nTahapan Belajar (Sub-CPMK)", true, 17), $colWidths['sub_cpmk'], 'E2E8F0').
            $this->makeCell($this->toParagraphs('Indikator Penilaian', true, 17), $colWidths['indikator'], 'E2E8F0').
            $this->makeCell($this->toParagraphs('Kriteria & Bentuk Penilaian', true, 17), $colWidths['kriteria'], 'E2E8F0').
            $this->makeCell($this->toParagraphs("Bentuk & Metode\n(Luring)", true, 17), $colWidths['luring'], 'E2E8F0').
            $this->makeCell($this->toParagraphs("Bentuk & Metode\n(Daring)", true, 17), $colWidths['daring'], 'E2E8F0').
            $this->makeCell($this->toParagraphs("Materi Pembelajaran\n[Pustaka]", true, 17), $colWidths['materi'], 'E2E8F0').
            $this->makeCell($this->toParagraphs("Bobot\n(%)", true, 17), $colWidths['bobot'], 'E2E8F0').
            '</w:tr>';

        // Table 2 Rows
        foreach ($meetings as $idx => $m) {
            $isExam = in_array($m['id_jenis'], ['T', 'A']) || $m['pertemuan_ke'] === 7;
            $rowBg = $isExam ? 'FEF3C7' : ($idx % 2 === 1 ? 'F8FAFC' : 'FFFFFF');

            // Format Sub-CPMK column with full outcome statement + badge
            $subCpmkText = ! empty($m['sub_cpmk']) ? (string) $m['sub_cpmk'] : ($m['cpmk'] ?? '');
            $cpmkTag = '['.($m['cpmk'] ?? 'CPMK').'] [Jenis: '.($m['id_jenis'] ?? 'K').']';
            $subCpmkContent = $this->toParagraphs($subCpmkText, false, 17).
                $this->toParagraphs($cpmkTag, true, 15);

            $materiText = (string) ($m['materi_ind'] ?? '');
            if (! empty($m['materi_en'])) {
                $materiText .= "\n\n[".$m['materi_en'].']';
            }

            $xml .= '<w:tr>'.
                $this->makeCell($this->toParagraphs((string) $m['pertemuan_ke'], true, 18), $colWidths['mg'], $rowBg).
                $this->makeCell($subCpmkContent, $colWidths['sub_cpmk'], $rowBg).
                $this->makeCell($this->toParagraphs((string) ($m['indikator'] ?? ''), false, 17), $colWidths['indikator'], $rowBg).
                $this->makeCell($this->toParagraphs((string) ($m['bentuk_kriteria'] ?? ''), false, 17), $colWidths['kriteria'], $rowBg).
                $this->makeCell($this->toParagraphs((string) ($m['metode_luring'] ?? ''), false, 17), $colWidths['luring'], $rowBg).
                $this->makeCell($this->toParagraphs((string) ($m['metode_daring'] ?? ''), false, 17), $colWidths['daring'], $rowBg).
                $this->makeCell($this->toParagraphs($materiText, false, 17), $colWidths['materi'], $rowBg).
                $this->makeCell($this->toParagraphs(($m['bobot'] ?? 0).'%', true, 18), $colWidths['bobot'], $rowBg).
                '</w:tr>';
        }

        $xml .= '</w:tbl>';

        // Spacer
        $xml .= '<w:p><w:pPr><w:spacing w:before="240" w:after="120"/></w:pPr></w:p>';

        // Section 3: Rencana Evaluasi & Penilaian Hasil Belajar
        $xml .= '<w:p>'.
            '<w:pPr><w:spacing w:before="120" w:after="120"/></w:pPr>'.
            '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="22"/><w:color w:val="1E3A8A"/></w:rPr>'.
            '<w:t>RENCANA EVALUASI &amp; PENILAIAN HASIL BELAJAR</w:t></w:r>'.
            '</w:p>';

        $xml .= '<w:tbl>'.$tblPr;
        $evalColWidths = ['no' => 800, 'komponen' => 5270, 'bobot' => 2000, 'keterangan' => 6500];

        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs('No', true, 17), $evalColWidths['no'], 'E2E8F0').
            $this->makeCell($this->toParagraphs('Komponen Evaluasi / Penilaian', true, 17), $evalColWidths['komponen'], 'E2E8F0').
            $this->makeCell($this->toParagraphs('Bobot (%)', true, 17), $evalColWidths['bobot'], 'E2E8F0').
            $this->makeCell($this->toParagraphs('Keterangan & Instrumen Penilaian', true, 17), $evalColWidths['keterangan'], 'E2E8F0').
            '</w:tr>';

        $evalRows = [
            ['1', 'Aktivitas Partisipatif', '10%', 'Kehadiran, keaktifan diskusi, etika, dan partisipasi interaktif kelas'],
            ['2', 'Hasil Proyek / Penugasan', '20%', 'Tugas mandiri, studi kasus kelompok, laporan analisis, dan presentasi'],
            ['3', 'Kuis Formatif', '10%', 'Tes pemahaman berkala di pertemuan ke-7 / e-learning LMS'],
            ['4', 'Ujian Tengah Semester (UTS)', '30%', 'Evaluasi capaian materi pertemuan 1 s.d. 7 secara tertulis / terstruktur'],
            ['5', 'Ujian Akhir Semester (UAS)', '30%', 'Evaluasi komprehensif seluruh capaian pembelajaran mata kuliah'],
            ['', 'Total Bobot Evaluasi', '100%', 'Standar kelulusan dan konversi nilai mengacu pada peraturan akademik'],
        ];

        foreach ($evalRows as $er) {
            $isTotal = $er[0] === '';
            $bg = $isTotal ? 'F1F5F9' : 'FFFFFF';
            $bold = $isTotal;
            $xml .= '<w:tr>'.
                $this->makeCell($this->toParagraphs($er[0], $bold, 17), $evalColWidths['no'], $bg).
                $this->makeCell($this->toParagraphs($er[1], $bold, 17), $evalColWidths['komponen'], $bg).
                $this->makeCell($this->toParagraphs($er[2], true, 17), $evalColWidths['bobot'], $bg).
                $this->makeCell($this->toParagraphs($er[3], $bold, 17), $evalColWidths['keterangan'], $bg).
                '</w:tr>';
        }

        $xml .= '</w:tbl>';

        // Spacer
        $xml .= '<w:p><w:pPr><w:spacing w:before="240" w:after="120"/></w:pPr></w:p>';

        // Section 4: Lembar Pengesahan / Otorisasi Lengkap
        $xml .= '<w:p>'.
            '<w:pPr><w:spacing w:before="120" w:after="120"/></w:pPr>'.
            '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="22"/><w:color w:val="1E3A8A"/></w:rPr>'.
            '<w:t>LEMBAR PENGESAHAN DOKUMEN RPS</w:t></w:r>'.
            '</w:p>';

        $xml .= '<w:tbl>'.$tblPr;
        $signWidth = (int) (14570 / 3);

        $xml .= '<w:tr>'.
            $this->makeCell($this->toParagraphs("Dosen Pengembang RPS\n\n\n\n\n( {$dosenPengampu} )\nNIDN: -", false, 18), $signWidth, 'FFFFFF').
            $this->makeCell($this->toParagraphs("Koordinator Rumpun MK\n\n\n\n\n( {$koordinatorRmk} )\nNIDN: -", false, 18), $signWidth, 'FFFFFF').
            $this->makeCell($this->toParagraphs("Ketua Program Studi\n\n\n\n\n( {$kaprodi} )\nNIDN: -", false, 18), 14570 - (2 * $signWidth), 'FFFFFF').
            '</w:tr>';

        $xml .= '</w:tbl>';

        // Landscape A4 Page Properties (16838 x 11906 dxa, margin 1134 dxa / 2cm)
        $xml .= '<w:sectPr>'.
            '<w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/>'.
            '<w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" w:header="720" w:footer="720" w:gutter="0"/>'.
            '</w:sectPr>';

        $xml .= '</w:body></w:document>';

        return $xml;
    }

    /**
     * Convert multiline text into formatted Word paragraph elements.
     */
    protected function toParagraphs(string $text, bool $bold = false, int $size = 20): string
    {
        $lines = explode("\n", $text);
        $xml = '';
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $bTag = $bold ? '<w:b/>' : '';
            $xml .= '<w:p>'.
                '<w:pPr><w:spacing w:after="80" w:line="240" w:lineRule="auto"/></w:pPr>'.
                '<w:r><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/>'.$bTag.'<w:sz w:val="'.$size.'"/></w:rPr>'.
                '<w:t xml:space="preserve">'.$this->cleanXmlText($line).'</w:t></w:r>'.
                '</w:p>';
        }

        return $xml ?: '<w:p/>';
    }

    /**
     * Create a standard table cell with borders, padding, and background.
     */
    protected function makeCell(string $contentXml, int $widthDxa, string $bgColor = ''): string
    {
        $shd = $bgColor ? '<w:shd w:val="clear" w:color="auto" w:fill="'.$bgColor.'"/>' : '';
        $tcMar = '<w:tcMar><w:top w:w="120" w:type="dxa"/><w:left w:w="140" w:type="dxa"/><w:bottom w:w="120" w:type="dxa"/><w:right w:w="140" w:type="dxa"/></w:tcMar>';
        $tcBorders = '<w:tcBorders>'.
            '<w:top w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '<w:left w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '<w:right w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '</w:tcBorders>';

        return '<w:tc>'.
            '<w:tcPr>'.
            '<w:tcW w:w="'.$widthDxa.'" w:type="dxa"/>'.
            $shd.
            $tcMar.
            $tcBorders.
            '<w:vAlign w:val="top"/>'.
            '</w:tcPr>'.
            $contentXml.
            '</w:tc>';
    }

    /**
     * Create a column-spanned table cell.
     */
    protected function makeSpannedCell(string $contentXml, int $gridSpan, int $widthDxa): string
    {
        $tcMar = '<w:tcMar><w:top w:w="120" w:type="dxa"/><w:left w:w="140" w:type="dxa"/><w:bottom w:w="120" w:type="dxa"/><w:right w:w="140" w:type="dxa"/></w:tcMar>';
        $tcBorders = '<w:tcBorders>'.
            '<w:top w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '<w:left w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '<w:right w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'.
            '</w:tcBorders>';

        return '<w:tc>'.
            '<w:tcPr>'.
            '<w:gridSpan w:val="'.$gridSpan.'"/>'.
            '<w:tcW w:w="'.$widthDxa.'" w:type="dxa"/>'.
            $tcMar.
            $tcBorders.
            '<w:vAlign w:val="top"/>'.
            '</w:tcPr>'.
            $contentXml.
            '</w:tc>';
    }

    /**
     * Clean invalid XML control characters and escape XML entities.
     */
    protected function cleanXmlText(string $text): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }
}
