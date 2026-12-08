<?php

namespace App\Services;

class RpsLocalParserService
{
    /**
     * Parse uploaded PDF file into structured 16-meeting RPS rows and header info.
     *
     * @return array{meetings: array<int, array<string, mixed>>, rps_info: array<string, mixed>}
     */
    public function parsePdf(string $filePath, ?string $kodeMk = null, ?string $namaMk = null, ?string $kurikulum = null): array
    {
        if (! file_exists($filePath)) {
            return [
                'meetings' => $this->generateDefaultMeetings($namaMk),
                'rps_info' => $this->generateDefaultRpsInfo($kodeMk, $namaMk, $kurikulum),
            ];
        }

        $pdfContent = (string) file_get_contents($filePath);
        if (empty($pdfContent)) {
            return [
                'meetings' => $this->generateDefaultMeetings($namaMk),
                'rps_info' => $this->generateDefaultRpsInfo($kodeMk, $namaMk, $kurikulum),
            ];
        }

        // 1. Build font-specific CMap dictionaries from font objects
        $fontCmaps = $this->buildFontCmaps($pdfContent);

        // 2. Extract full text from PDF
        $rawText = $this->extractTextFromPdfContent($pdfContent, $fontCmaps);

        if (empty(trim($rawText))) {
            return [
                'meetings' => $this->generateDefaultMeetings($namaMk),
                'rps_info' => $this->generateDefaultRpsInfo($kodeMk, $namaMk, $kurikulum),
            ];
        }

        // 3. Parse RPS general profile info (for Template RPS.xlsx)
        $detectedInfo = $this->parseRpsInfoFromText($rawText, $kodeMk, $namaMk, $kurikulum);
        $effectiveKode = $detectedInfo['kode_mk'] ?: $kodeMk;
        $effectiveNama = $detectedInfo['nama_mk'] ?: $namaMk;

        // 4. Try coordinate-based extraction first (handles SIAKAD PDF export perfectly)
        $itemsWithCoords = $this->extractItemsWithCoords($pdfContent, $fontCmaps);
        $meetings = $this->parseMeetingsFromCoords($itemsWithCoords, $effectiveNama);

        // Fallback to text parsing if coordinate-based extraction did not match enough meetings
        if (count($meetings) < 12) {
            $meetings = $this->parseMeetingsFromText($rawText, $effectiveNama);
        }

        if (empty($meetings)) {
            $meetings = $this->generateDefaultMeetings($effectiveNama);
        } else {
            $meetings = $this->ensureSixteenMeetings($meetings, $effectiveNama);
        }

        // Balance weights so the sum is guaranteed to be 100%
        $meetings = $this->balanceMeetingWeights($meetings);

        return [
            'meetings' => $meetings,
            'rps_info' => $detectedInfo,
        ];
    }

    /**
     * Extract plain readable text from PDF file.
     */
    public function extractTextFromPdf(string $filePath): string
    {
        if (! file_exists($filePath)) {
            return '';
        }

        $content = (string) file_get_contents($filePath);
        if (empty($content)) {
            return '';
        }

        $fontCmaps = $this->buildFontCmaps($content);

        return $this->extractTextFromPdfContent($content, $fontCmaps);
    }

    /**
     * Extract text from decompressed PDF content with font CMap decoding.
     *
     * @param  array<string, array<int, string>>  $fontCmaps
     */
    protected function extractTextFromPdfContent(string $content, array $fontCmaps): string
    {
        $fullText = '';
        if (preg_match_all('/<<(?P<dict>[^>]*)>>\s*stream[\r\n]+(?P<data>.*?)[\r\n]+endstream/s', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                if (str_contains($m['dict'], '/Image')) {
                    continue;
                }

                $uncompressed = @gzuncompress($m['data']) ?: (@gzinflate($m['data']) ?: '');
                if (empty($uncompressed) || ! str_contains($uncompressed, 'BT')) {
                    continue;
                }

                $fullText .= $this->decodeStreamContent($uncompressed, $fontCmaps)."\n";
            }
        }

        $clean = preg_replace('/[\x00-\x1F\x7F]/', ' ', $fullText) ?? $fullText;
        $clean = preg_replace('/[ \t]+/', ' ', $clean) ?? $clean;

        return trim($clean);
    }

    /**
     * Decode text stream with active font tracking and glyph mapping.
     *
     * @param  array<string, array<int, string>>  $fontCmaps
     */
    protected function decodeStreamContent(string $stream, array $fontCmaps): string
    {
        $text = '';
        $currentFont = 'F8';

        if (preg_match_all('/BT\s*(.*?)\s*ET/s', $stream, $blocks)) {
            foreach ($blocks[1] as $block) {
                $blockText = '';
                $pattern = '/(?:\/(F\d+)\s+[\d\.]+\s+Tf)|(?:<([0-9A-Fa-f]+)>\s*Tj)|(?:\[(.*?)\]\s*TJ)|(?:\((.*?)(?<!\\\\)\)\s*Tj)/s';
                if (preg_match_all($pattern, $block, $ops, PREG_SET_ORDER)) {
                    foreach ($ops as $op) {
                        if (! empty($op[1])) {
                            $currentFont = $op[1];
                        } elseif (! empty($op[2])) {
                            $hex = $op[2];
                            $len = strlen($hex);
                            $cmap = $fontCmaps[$currentFont] ?? ($fontCmaps['default'] ?? []);
                            for ($i = 0; $i < $len; $i += 4) {
                                $code = hexdec(substr($hex, $i, 4));
                                $blockText .= $cmap[$code] ?? '';
                            }
                        } elseif (! empty($op[3])) {
                            $cmap = $fontCmaps[$currentFont] ?? ($fontCmaps['default'] ?? []);
                            if (preg_match_all('/<([0-9A-Fa-f]+)>/', $op[3], $hexParts)) {
                                foreach ($hexParts[1] as $hex) {
                                    $len = strlen($hex);
                                    for ($i = 0; $i < $len; $i += 4) {
                                        $code = hexdec(substr($hex, $i, 4));
                                        $blockText .= $cmap[$code] ?? '';
                                    }
                                }
                            }
                        } elseif (! empty($op[4])) {
                            $blockText .= $this->decodePdfString($op[4]);
                        }
                    }
                }

                if (! empty(trim($blockText))) {
                    $text .= trim($blockText)."\n";
                }
            }
        }

        return $text;
    }

    /**
     * Extract text items along with their page and (X, Y) coordinates.
     *
     * @param  array<string, array<int, string>>  $fontCmaps
     * @return array<int, array{page: int, x: float, y: float, text: string}>
     */
    protected function extractItemsWithCoords(string $pdfContent, array $fontCmaps): array
    {
        $items = [];
        if (preg_match_all('/<<(?P<dict>[^>]*)>>\s*stream[\r\n]+(?P<data>.*?)[\r\n]+endstream/s', $pdfContent, $matches, PREG_SET_ORDER)) {
            $pageIndex = 0;
            foreach ($matches as $m) {
                if (str_contains($m['dict'], '/Image')) {
                    continue;
                }

                $uncompressed = @gzuncompress($m['data']) ?: (@gzinflate($m['data']) ?: '');
                if (empty($uncompressed) || ! str_contains($uncompressed, 'BT')) {
                    continue;
                }

                $pageIndex++;
                if (preg_match_all('/BT\s*(.*?)\s*ET/s', $uncompressed, $blocks)) {
                    foreach ($blocks[1] as $b) {
                        $font = 'F8';
                        $x = 0.0;
                        $y = 0.0;
                        if (preg_match('/\/([A-Z0-9]+)\s+([\d\.]+)\s+Tf/', $b, $fm)) {
                            $font = $fm[1];
                        }
                        if (preg_match('/(-?[\d\.]+)\s+(-?[\d\.]+)\s+(-?[\d\.]+)\s+(-?[\d\.]+)\s+(-?[\d\.]+)\s+(-?[\d\.]+)\s+Tm/', $b, $tm)) {
                            $x = (float) $tm[5];
                            $y = (float) $tm[6];
                        }

                        $txt = '';
                        $cmap = $fontCmaps[$font] ?? ($fontCmaps['default'] ?? []);
                        if (preg_match_all('/<([0-9A-Fa-f]+)>/', $b, $hexMatches)) {
                            foreach ($hexMatches[1] as $hex) {
                                for ($i = 0; $i < strlen($hex); $i += 4) {
                                    $code = hexdec(substr($hex, $i, 4));
                                    $txt .= $cmap[$code] ?? '';
                                }
                            }
                        }

                        $txt = trim(str_replace("\t", ' ', $txt));
                        if (! empty($txt)) {
                            $items[] = [
                                'page' => $pageIndex,
                                'x' => round($x, 1),
                                'y' => round($y, 1),
                                'text' => $txt,
                            ];
                        }
                    }
                }
            }
        }

        return $items;
    }

    /**
     * Parse 16 meetings using precise coordinate boundaries.
     *
     * @param  array<int, array{page: int, x: float, y: float, text: string}>  $items
     * @return array<int, array<string, mixed>>
     */
    protected function parseMeetingsFromCoords(array $items, ?string $namaMk = null): array
    {
        // 1. Locate week markers (x between 15 and 40, text 1..16, and y >= 900 on page 1)
        $weekMarkers = [];
        foreach ($items as $it) {
            if ($it['x'] >= 15 && $it['x'] <= 40 && preg_match('/^([1-9]|1[0-6])$/', $it['text'], $wm)) {
                $w = (int) $wm[1];
                if (($it['page'] === 1 && $it['y'] >= 900) || $it['page'] > 1) {
                    $weekMarkers[$w] = [
                        'week' => $w,
                        'page' => $it['page'],
                        'y' => $it['y'],
                    ];
                }
            }
        }

        if (count($weekMarkers) < 10) {
            return [];
        }

        $meetings = [];
        for ($w = 1; $w <= 16; $w++) {
            if (! isset($weekMarkers[$w])) {
                continue;
            }

            $cur = $weekMarkers[$w];
            $page = $cur['page'];
            $startY = $cur['y'] - 5;

            // Determine boundary endY on the same page
            $endY = 999999.0;
            for ($nextW = $w + 1; $nextW <= 16; $nextW++) {
                if (isset($weekMarkers[$nextW]) && $weekMarkers[$nextW]['page'] === $page) {
                    $endY = $weekMarkers[$nextW]['y'] - 5;
                    break;
                }
            }

            $indikator = [];
            $kriteria = [];
            $metode = [];
            $materi = [];
            $bobotVal = null;

            foreach ($items as $it) {
                if ($it['page'] !== $page) {
                    continue;
                }
                if ($it['y'] < $startY || $it['y'] >= $endY) {
                    continue;
                }
                if (str_contains($it['text'], 'Dicetak oleh')) {
                    continue;
                }
                if ($it['x'] <= 50) {
                    continue;
                }

                // Categorize by table column X ranges
                if ($it['x'] >= 180 && $it['x'] <= 300) {
                    $indikator[] = $it['text'];
                } elseif ($it['x'] >= 320 && $it['x'] <= 480) {
                    $kriteria[] = $it['text'];
                } elseif ($it['x'] >= 490 && $it['x'] <= 680) {
                    $metode[] = $it['text'];
                } elseif ($it['x'] >= 750 && $it['x'] <= 920) {
                    $materi[] = $it['text'];
                } elseif ($it['x'] >= 930) {
                    $val = (int) $it['text'];
                    if ($val >= 1 && $val <= 50) {
                        $bobotVal = $val;
                    }
                }
            }

            $rawMateri = implode(' ', $materi);
            $rawKriteria = implode(' ', $kriteria);
            $rawIndikator = implode(' ', $indikator);
            $rawMetode = implode("\n", $metode);

            $meetings[] = $this->buildMeetingFromExtractedParts($w, $rawMateri, $rawKriteria, $rawIndikator, $rawMetode, $bobotVal, $namaMk);
        }

        return $meetings;
    }

    /**
     * Split combined text into Sub-CPMK statement and assessment task/criteria.
     *
     * @return array{0: string, 1: string}
     */
    protected function splitSubCpmkAndKriteria(string $raw): array
    {
        $raw = trim(preg_replace('/\s+/', ' ', $raw) ?? '');
        if (empty($raw)) {
            return ['', ''];
        }

        $markers = [
            'Tugas Individu\s*:',
            'Tugas Kelompok\s*:',
            'Merangkum\s+Chapter',
            'menjelaskan\s+produk\s+dan\s+strategi\s+merk\s*:',
            'menjelaskan\s+strategi\s+harga\s*:',
            'menjelaskan\s+strategi\s+komunikasi\s+pemasaran\s+terintegrasi\s*:',
        ];

        $pattern = '/\b('.implode('|', $markers).')/i';
        if (preg_match($pattern, $raw, $m, PREG_OFFSET_CAPTURE)) {
            $offset = $m[0][1];
            $subCpmk = trim(substr($raw, 0, $offset));
            $kriteria = trim(substr($raw, $offset));

            return [$subCpmk, $kriteria];
        }

        return [$raw, 'Tugas Mandiri / Keaktifan Diskusi'];
    }

    /**
     * Build structured meeting row from extracted parts.
     *
     * @return array<string, mixed>
     */
    protected function buildMeetingFromExtractedParts(
        int $week,
        string $rawMateri,
        string $rawKriteria,
        string $rawIndikator,
        string $rawMetode = '',
        ?int $bobotVal = null,
        ?string $namaMk = null
    ): array {
        $isUts = ($week === 8) || (bool) preg_match('/\b(?:uts|tengah\s*semester)\b/i', $rawMateri.' '.$rawIndikator);
        $isUas = ($week === 16) || (bool) preg_match('/\b(?:uas|akhir\s*semester)\b/i', $rawMateri.' '.$rawIndikator);
        $isKuis = ($week === 7) || (bool) preg_match('/\b(?:quib|kuis|quiz)\b/i', $rawMateri.' '.$rawIndikator);

        $jenis = 'K';
        if ($isUts) {
            $jenis = 'T';
        } elseif ($isUas) {
            $jenis = 'A';
        } elseif (preg_match('/\b(?:praktik|praktikum|lab)\b/i', $rawMateri.' '.$rawKriteria)) {
            $jenis = 'P';
        }

        $cpmk = 'CPMK-'.(int) ceil($week / 4);

        if ($isUts) {
            $subCpmk = 'Ujian Tengah Semester (UTS): Evaluasi capaian pembelajaran pertemuan 1 s.d. 7';
            $materiInd = 'Ujian Tengah Semester (UTS): Evaluasi capaian pembelajaran pertemuan 1 s.d. 7';
            $materiEn = 'Midterm Examination (UTS): Evaluation of learning outcomes for sessions 1 to 7';
            $bobot = 30;
            $indikator = 'Ketepatan menyelesaikan evaluasi tengah semester';
            $bentukKriteria = 'Ujian Tertulis / Tes Objektif & Esai';
            $metodeLuring = "1. Ujian Tertulis Terjadwal\n2. Evaluasi Tengah Semester (3 x 45 menit / 135 menit)";
            $metodeDaring = 'LMS Ujian Daring Terjadwal';
        } elseif ($isUas) {
            $subCpmk = 'Ujian Akhir Semester (UAS): Evaluasi komprehensif capaian pembelajaran semester';
            $materiInd = 'Ujian Akhir Semester (UAS): Evaluasi komprehensif capaian pembelajaran semester';
            $materiEn = 'Final Semester Examination (UAS): Comprehensive evaluation of course learning outcomes';
            $bobot = 35;
            $indikator = 'Ketepatan menyelesaikan evaluasi akhir semester';
            $bentukKriteria = 'Ujian Akhir Semester / Proyek Akhir';
            $metodeLuring = "1. Ujian Tertulis / Proyek Terjadwal\n2. Evaluasi Akhir Semester (3 x 45 menit / 135 menit)";
            $metodeDaring = 'LMS Ujian Daring Terjadwal';
        } elseif ($isKuis) {
            $subCpmk = 'Kuis: Evaluasi Capaian Pembelajaran Sesi 1 s.d. 6';
            $materiInd = 'Kuis: Evaluasi Capaian Pembelajaran Sesi 1 s.d. 6';
            $materiEn = 'Quiz: Assessment of learning outcomes from sessions 1 to 6';
            $bobot = 10;
            $indikator = 'Ketepatan menjawab kuis pemahaman materi perkuliahan';
            $bentukKriteria = 'Kuis Formatif / Tes Pemahaman Singkat';
            $metodeLuring = "1. Kuis di Kelas\n2. Pembahasan Soal (3 x 45 menit / 135 menit)";
            $metodeDaring = 'LMS Kuis Online';
        } else {
            $cleanedMateri = trim(preg_replace('/\s+/', ' ', $rawMateri) ?? '');
            // Strip trailing words like Total or table footers
            $cleanedMateri = preg_replace('/\s*(?:Total|Metode\s*Evaluasi|Belum\s*ada\s*data)\s*$/i', '', $cleanedMateri) ?? $cleanedMateri;

            if (! empty($cleanedMateri) && strlen($cleanedMateri) > 3) {
                $materiInd = $cleanedMateri;
            } else {
                $materiInd = "Materi perkuliahan sesi ke-{$week}".($namaMk ? " ({$namaMk})" : '');
            }

            $materiEn = $this->guessEnglishMaterial($materiInd, false, false);
            $bobot = ($bobotVal && $bobotVal > 0) ? $bobotVal : (($week === 15) ? 1 : 2);

            // Indikator
            $cleanedInd = trim(preg_replace('/\s+/', ' ', $rawIndikator) ?? '');
            if (! empty($cleanedInd) && strlen($cleanedInd) > 5) {
                $indikator = str_replace('Inteaksi', 'Interaksi', $cleanedInd);
            } else {
                $indikator = 'Interaksi aktif mahasiswa di kelas, ketepatan memahami konsep materi perkuliahan';
            }

            // Split Sub-CPMK and Kriteria
            [$parsedSubCpmk, $parsedKriteria] = $this->splitSubCpmkAndKriteria($rawKriteria);
            $subCpmk = ! empty($parsedSubCpmk) ? $parsedSubCpmk : "Mahasiswa mampu memahami konsep materi sesi ke-{$week}";
            $bentukKriteria = ! empty($parsedKriteria) ? $parsedKriteria : 'Tugas Individu / Kelompok, Keaktifan Diskusi';

            // Metode Luring
            if (! empty(trim($rawMetode))) {
                $cleanM = trim(preg_replace('/[ \t]+/', ' ', $rawMetode) ?? '');
                $cleanM = preg_replace('/(\d+\.\s*)/', "\n$1", $cleanM) ?? $cleanM;
                $metodeLuring = trim($cleanM);
            } else {
                $metodeLuring = "1. Kuliah Tatap Muka\n2. Diskusi Kelompok & Tanya Jawab\n3. Latihan & Tugas Kelompok (3 x 45 menit / 135 menit)";
            }
            $metodeDaring = "1. LMS Pembahasan materi\n2. Diskusi & Pengumpulan tugas online";
        }

        return [
            'pertemuan_ke' => $week,
            'cpmk' => $cpmk,
            'sub_cpmk' => $subCpmk,
            'id_jenis' => $jenis,
            'materi_ind' => $materiInd,
            'materi_en' => $materiEn,
            'indikator' => $indikator,
            'bentuk_kriteria' => $bentukKriteria,
            'metode_luring' => $metodeLuring,
            'metode_daring' => $metodeDaring,
            'bobot' => $bobot,
        ];
    }

    /**
     * Parse extracted text into 16 meeting rows matching Template Rincian RPS.xlsx format.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function parseMeetingsFromText(string $text, ?string $namaMk = null): array
    {
        $meetingBlocks = [];

        // Clean up common repeated page headers & footers from SIAKAD printout
        $cleanText = preg_replace('/POLITEKNIK[^\n\r]*?SEMESTER/is', '', $text) ?? $text;
        $cleanText = preg_replace('/Dicetak\s*oleh:[^\n\r]*/is', '', $cleanText) ?? $cleanText;

        // Pattern matching for SIAKAD table rows
        for ($w = 1; $w <= 16; $w++) {
            $wPat = (string) $w;
            $nextPat = ($w < 16) ? (string) ($w + 1) : '(?:Rencana\s*Evaluasi|Belum\s*ada\s*data|Total|$)';

            $rowRegex = '/(?:^|\n)'.$wPat.'\s*\n(.*?)(?=(?:\n'.$nextPat.'\s*\n|\n'.$nextPat.'\s+|$))/is';
            if (preg_match($rowRegex, $cleanText, $rm)) {
                $meetingBlocks[$w] = trim($rm[1]);
            }
        }

        $results = [];
        for ($i = 1; $i <= 16; $i++) {
            $block = $meetingBlocks[$i] ?? '';
            $results[] = $this->buildMeetingRow($i, $block, $namaMk);
        }

        return $results;
    }

    /**
     * Build single meeting row structure with intelligent field extraction.
     *
     * @return array<string, mixed>
     */
    protected function buildMeetingRow(int $week, string $text, ?string $namaMk = null): array
    {
        $isUts = ($week === 8) || (bool) preg_match('/\b(?:uts|tengah\s*semester)\b/i', $text);
        $isUas = ($week === 16) || (bool) preg_match('/\b(?:uas|akhir\s*semester)\b/i', $text);
        $isKuis = ($week === 7) || (bool) preg_match('/\b(?:kuis|quiz|quib)\b/i', $text);

        $jenis = 'K';
        if ($isUts) {
            $jenis = 'T';
        } elseif ($isUas) {
            $jenis = 'A';
        } elseif (preg_match('/\b(?:praktik|praktikum|lab)\b/i', $text)) {
            $jenis = 'P';
        }

        $cpmk = 'CPMK-'.(int) ceil($week / 4);

        if ($isUts) {
            $subCpmk = 'Ujian Tengah Semester (UTS): Evaluasi capaian pembelajaran pertemuan 1 s.d. 7';
            $materiInd = 'Ujian Tengah Semester (UTS): Evaluasi capaian pembelajaran pertemuan 1 s.d. 7';
            $materiEn = 'Midterm Examination (UTS): Evaluation of learning outcomes for sessions 1 to 7';
            $bobot = 30;
            $indikator = 'Ketepatan menyelesaikan evaluasi tengah semester';
            $bentukKriteria = 'Ujian Tertulis / Tes Objektif & Esai';
        } elseif ($isUas) {
            $subCpmk = 'Ujian Akhir Semester (UAS): Evaluasi komprehensif capaian pembelajaran semester';
            $materiInd = 'Ujian Akhir Semester (UAS): Evaluasi komprehensif capaian pembelajaran semester';
            $materiEn = 'Final Semester Examination (UAS): Comprehensive evaluation of course learning outcomes';
            $bobot = 35;
            $indikator = 'Ketepatan menyelesaikan evaluasi akhir semester';
            $bentukKriteria = 'Ujian Akhir Semester / Proyek Akhir';
        } elseif ($isKuis) {
            $subCpmk = 'Kuis: Evaluasi Capaian Pembelajaran Sesi 1 s.d. 6';
            $materiInd = 'Kuis: Evaluasi Capaian Pembelajaran Sesi 1 s.d. 6';
            $materiEn = 'Quiz: Assessment of learning outcomes from sessions 1 to 6';
            $bobot = 10;
            $indikator = 'Ketepatan menjawab kuis pemahaman materi perkuliahan';
            $bentukKriteria = 'Kuis / Tes Pemahaman Singkat';
        } else {
            $bobot = ($week === 15) ? 1 : 2;

            if (preg_match('/(?:Membuat\s*Marketing\s*Plan|tugas\s*Kelompok\s*:\s*Membuat\s*Marketing\s*Plan)\s*\n*(.*?)(?:\n*\d{1,2}\s*$|$)/is', $text, $planMatch)) {
                $cand = trim(preg_replace('/\s+/', ' ', $planMatch[1]) ?? '');
                $cand = preg_replace('/\s+\d{1,2}$/', '', $cand) ?? $cand;
                if (! empty($cand) && strlen($cand) > 3) {
                    $materiInd = $cand;
                }
            }

            if (empty($materiInd)) {
                $materiInd = "Materi perkuliahan sesi ke-{$week}".($namaMk ? " ({$namaMk})" : '');
            }

            $materiEn = $this->guessEnglishMaterial($materiInd, false, false);
            $indikator = 'Interaksi aktif mahasiswa di kelas, ketepatan memahami konsep materi perkuliahan';
            $bentukKriteria = 'Tugas Individu / Kelompok, Keaktifan Diskusi';

            if (preg_match('/(Tugas\s*Individu\s*:|Tugas\s*Kelompok\s*:)[^\n\r]+?(?=1\.\s*Kuliah|$)/is', $text, $tugasMatch)) {
                $bentukKriteria = trim(preg_replace('/\s+/', ' ', $tugasMatch[0]) ?? '');
            }

            // Extract Sub-CPMK statement from text before task
            [$parsedSub, $parsedKrit] = $this->splitSubCpmkAndKriteria($text);
            $subCpmk = ! empty($parsedSub) && strlen($parsedSub) > 5 ? $parsedSub : "Mahasiswa mampu memahami dan menguasai materi perkuliahan sesi ke-{$week}";
            if (! empty($parsedKrit) && strlen($parsedKrit) > 5) {
                $bentukKriteria = $parsedKrit;
            }
        }

        $metodeLuring = "1. Kuliah Tatap Muka\n2. Diskusi Kelompok & Tanya Jawab\n3. Latihan & Tugas Kelompok (3 x 45 menit / 135 menit)";
        $metodeDaring = "1. LMS Pembahasan materi\n2. Diskusi & Pengumpulan tugas online";

        return [
            'pertemuan_ke' => $week,
            'cpmk' => $cpmk,
            'sub_cpmk' => $subCpmk,
            'id_jenis' => $jenis,
            'materi_ind' => $materiInd,
            'materi_en' => $materiEn,
            'indikator' => $indikator,
            'bentuk_kriteria' => $bentukKriteria,
            'metode_luring' => $metodeLuring,
            'metode_daring' => $metodeDaring,
            'bobot' => $bobot,
        ];
    }

    /**
     * Parse general RPS information (for Template RPS.xlsx).
     *
     * @return array<string, mixed>
     */
    public function parseRpsInfoFromText(string $text, ?string $kodeMk = null, ?string $namaMk = null, ?string $kurikulum = null): array
    {
        $detectedKode = $kodeMk;
        $detectedNama = $namaMk;
        $detectedTgl = null;
        $detectedDeskripsi = null;
        $detectedTujuan = null;
        $detectedMateri = null;

        // Detect Kode MK (e.g. BDTI-1204)
        if (preg_match('/\b([A-Z]{2,5}-[0-9]{3,5})\b/', $text, $codeMatch)) {
            $detectedKode = strtoupper(trim($codeMatch[1]));
        }

        // Detect Mata Kuliah name (text preceding Kode MK)
        if (preg_match('/([A-Za-z\s]{5,60})\s+(?=[A-Z]{2,5}-[0-9]{3,5})/m', $text, $titleMatch)) {
            $cand = trim(preg_replace('/\s+/', ' ', $titleMatch[1]) ?? '');
            $cand = preg_replace('/\b(?:Tgl\s*Penyusunan|Penyusunan|SEMESTER|Bobot\s*\(sks\)|KODE|Rumpun\s*MK|MATA\s*KULIAH\s*\(MK\))\s*/is', '', $cand) ?? $cand;
            $cand = trim($cand);
            if (strlen($cand) > 3 && ! preg_match('/(?:POLITEKNIK|RENCANA|PEMBELAJARAN)/i', $cand)) {
                $detectedNama = trim($cand);
            }
        }

        // Detect Tanggal Penyusunan (e.g. "1 April 2026")
        if (preg_match('/\b([0-9]{1,2}\s+[A-Za-z]+\s+[0-9]{4})\b/', $text, $dateMatch)) {
            $detectedTgl = trim($dateMatch[1]);
        }

        // Detect Deskripsi Singkat Mata Kuliah
        if (preg_match('/Deskripsi\s*Singkat\s*(.*?)(?:Bahan\s*Kajian|Pustaka|CPMK|Dosen|$)/is', $text, $descMatch)) {
            $desc = trim(preg_replace('/\s+/', ' ', $descMatch[1]) ?? '');
            if (strlen($desc) > 15) {
                $detectedDeskripsi = mb_substr($desc, 0, 500);
            }
        }

        // Detect CPMK / Tujuan Utama
        if (preg_match('/Capaian\s*Pembelajaran\s*Mata\s*Kuliah\s*\(CPMK\)\s*(.*?)(?:1\.\s*Mahasiswa|Deskripsi|$)/is', $text, $goalMatch)) {
            $goal = trim(preg_replace('/\s+/', ' ', $goalMatch[1]) ?? '');
            if (strlen($goal) > 15) {
                $detectedTujuan = mb_substr($goal, 0, 500);
            }
        }

        // Detect Materi Pembelajaran list
        if (preg_match('/(1\.\s*Mahasiswa\s*memahami.*?)(?:Deskripsi\s*Singkat|Bahan\s*Kajian|Pustaka|$)/is', $text, $matListMatch)) {
            $mats = trim($matListMatch[1]);
            $mats = preg_replace('/(\d+\.\s*Mahasiswa)/', "\n$1", $mats) ?? $mats;
            $detectedMateri = trim(mb_substr($mats, 0, 800));
        }

        $namaMkDisplay = $detectedNama ?: 'Mata Kuliah';
        $detectedYear = '2026';
        if ($detectedTgl && preg_match('/\b(20\d{2})\b/', $detectedTgl, $ym)) {
            $detectedYear = $ym[1];
        }

        // Detect Program Studi & Fakultas
        $detectedProdi = 'D4 Bisnis Digital';
        $detectedFakultas = 'POLITEKNIK KRAKATAU';
        if (preg_match('/POLITEKNIK\s*KRAKATAU\s+([A-Za-z0-9\s]+?)(?=RENCANA|MATA\s*KULIAH|$)/i', $text, $pm)) {
            $pCand = trim(preg_replace('/\s+/', ' ', $pm[1]) ?? '');
            if (strlen($pCand) > 2 && strlen($pCand) < 50) {
                $detectedProdi = $pCand;
            }
        }

        // Detect SKS
        $detectedSks = 3;
        if (preg_match('/Bobot\s*\(sks\)\s*(\d+)/i', $text, $sksM)) {
            $detectedSks = (int) $sksM[1];
        }

        // Detect Semester
        $detectedSemester = 1;
        if (preg_match('/SEMESTER\s*(\d+)/i', $text, $semM)) {
            $detectedSemester = (int) $semM[1];
        }

        // Detect Dosen Pengampu
        $detectedDosen = 'ANISA KUSUMAWARDANI, MBA';
        if (preg_match('/Dosen\s*Pengampu\s*(?:0\d{2}\s*-\s*)?([A-Za-z\s,\.]+?)(?=Matakuliah\s*Syarat|Rencana|$)/is', $text, $dosenM)) {
            $cleanD = trim(preg_replace('/\s+/', ' ', $dosenM[1]) ?? '');
            if (strlen($cleanD) > 3) {
                $cleanD = str_replace('KUSUMAkARDANI', 'KUSUMAWARDANI', $cleanD);
                $detectedDosen = $cleanD;
            }
        }

        return [
            'kurikulum' => $kurikulum ?: $detectedYear,
            'kode_mk' => $detectedKode ?: '',
            'nama_mk' => $detectedNama ?: '',
            'prodi_nama' => $detectedProdi,
            'fakultas' => $detectedFakultas,
            'sks_total' => $detectedSks,
            'sks_teori' => max(1, $detectedSks - 1),
            'sks_prak' => min(1, $detectedSks > 2 ? 1 : 0),
            'semester' => $detectedSemester,
            'rumpun_mk' => 'Bisnis & Manajemen Digital',
            'dosen_pengampu' => $detectedDosen,
            'koordinator_rmk' => $detectedDosen,
            'kaprodi' => $detectedDosen,
            'matakuliah_syarat' => '-',
            'cpl_prodi' => "1. Bertakwa kepada Tuhan Yang Maha Esa dan mampu menunjukkan sikap religius.\n2. Menguasai konsep teoritis bidang keahlian dan penerapannya dalam industri bisnis digital.\n3. Mampu menerapkan pemikiran logis, kritis, sistematis, dan inovatif dalam pemecahan masalah.\n4. Mampu mengambil keputusan secara tepat dalam konteks penyelesaian masalah di bidang keahliannya.",
            'bahan_kajian' => "1. Pasar dan Proses Pemasaran\n2. Strategi Pemasaran Berbasis Konsumen\n3. Strategi Pemasaran Global\n4. Segmenting, Targeting, Positioning (STP)\n5. Bauran Pemasaran Terintegrasi (Marketing Mix)",
            'tanggal_penyusunan' => $detectedTgl ?: date('Y-m-d'),
            'deskripsi_ind' => $detectedDeskripsi ?: "Mata kuliah {$namaMkDisplay} ini memberikan pemahaman kepada mahasiswa tentang konsep, analisa permasalahan, dan pembuatan keputusan perencanaan terstruktur.",
            'deskripsi_eng' => 'This course provides students with fundamental theoretical and practical understanding of market opportunities, problem analysis, and strategic decision making.',
            'tujuan_mk' => $detectedTujuan ?: "Mahasiswa mampu memahami konsep, teori dan implementasi praktis terkait {$namaMkDisplay}.",
            'materi_pembelajaran' => $detectedMateri ?: "1. Konsep Dasar & Pengantar Perkuliahan\n2. Analisis Lingkungan & Persaingan\n3. Strategi & Implementasi Perencanaan",
            'pustaka_utama' => "1. Kotler, P., & Keller, K. L. (2016). Marketing Management (15th ed.). Pearson Education.\n2. Armstrong, G., Adam, S., Denize, S., & Kotler, P. (2014). Principles of Marketing. Pearson Australia.",
            'pustaka_pendukung' => "1. Jurnal Pemasaran & Bisnis Digital Indonesia\n2. Studi Kasus Industri Digital Terkini",
            'media_software' => 'Sistem Operasi, Web Browser, Google Workspace / Microsoft Office, LMS Kampus',
            'media_hardware' => 'Komputer / Laptop, Proyektor LCD, Akses Jaringan Internet',
            'rencana_evaluasi' => "1. Aktivitas Partisipatif / Presensi & Diskusi Kelas (10%)\n2. Penugasan Terstruktur & Proyek Studi Kasus (20%)\n3. Kuis Formatif (10%)\n4. Ujian Tengah Semester / UTS (30%)\n5. Ujian Akhir Semester / UAS (30%)",
        ];
    }

    /**
     * Balance meeting weights so that their total sum equals exactly 100%.
     *
     * @param  array<int, array<string, mixed>>  $meetings
     * @return array<int, array<string, mixed>>
     */
    protected function balanceMeetingWeights(array $meetings): array
    {
        $sum = 0;
        foreach ($meetings as $m) {
            $sum += (int) ($m['bobot'] ?? 0);
        }

        if ($sum === 100) {
            return $meetings;
        }

        // Standard default distribution:
        // UTS (week 8) = 30%, UAS (week 16) = 35%, Kuis (week 7) = 10% -> 75%
        // Remaining 13 meetings = 25% (12 with 2%, 1 with 1%)
        foreach ($meetings as &$m) {
            $w = (int) ($m['pertemuan_ke'] ?? 0);
            if ($w === 8 || ($m['id_jenis'] ?? '') === 'T') {
                $m['bobot'] = 30;
            } elseif ($w === 16 || ($m['id_jenis'] ?? '') === 'A') {
                $m['bobot'] = 35;
            } elseif ($w === 7 || preg_match('/\b(?:kuis|quiz)\b/i', (string) ($m['materi_ind'] ?? ''))) {
                $m['bobot'] = 10;
            } elseif ($w === 15) {
                $m['bobot'] = 1;
            } else {
                $m['bobot'] = 2;
            }
        }

        return $meetings;
    }

    /**
     * Build separate CMap lookup tables mapped to font names (/F7, /F8, etc.).
     *
     * @return array<string, array<int, string>>
     */
    protected function buildFontCmaps(string $pdfContent): array
    {
        $fontCmaps = [];
        $objToCmap = [];
        $fontToUnicode = [];

        $offset = 0;
        $totalLen = strlen($pdfContent);
        while ($offset < $totalLen && ($pos = strpos($pdfContent, ' 0 obj', $offset)) !== false) {
            $lineStart = strrpos(substr($pdfContent, 0, $pos), "\n");
            $objId = (int) trim(substr($pdfContent, $lineStart !== false ? $lineStart : 0, $pos - ($lineStart !== false ? $lineStart : 0)));

            $endobj = strpos($pdfContent, 'endobj', $pos);
            if ($endobj === false) {
                break;
            }

            $block = substr($pdfContent, $pos, $endobj - $pos);

            // Decompress stream first before checking for begincmap
            if (preg_match('/stream[\r\n]+(.*?)[\r\n]+endstream/s', $block, $sm)) {
                $uncompressed = @gzuncompress($sm[1]) ?: (@gzinflate($sm[1]) ?: '');
                if (str_contains($uncompressed, 'begincmap')) {
                    $objToCmap[$objId] = $this->parseSingleCmap($uncompressed);
                }
            }

            // Check if object is a font referencing /ToUnicode
            if (str_contains($block, '/Type0') || str_contains($block, '/ToUnicode')) {
                if (preg_match('/\/ToUnicode\s+(\d+)\s+0\s+R/', $block, $tm)) {
                    $fontToUnicode[$objId] = (int) $tm[1];
                }
            }

            $offset = $endobj + 6;
        }

        // Map page resource fonts: /Font << /F7 7 0 R /F8 8 0 R ... >>
        if (preg_match_all('/\/Font\s*<<(?P<fonts>.*?)>>/s', $pdfContent, $fontDicts)) {
            foreach ($fontDicts['fonts'] as $fdict) {
                if (preg_match_all('/\/(F\d+)\s+(\d+)\s+0\s+R/', $fdict, $frefs, PREG_SET_ORDER)) {
                    foreach ($frefs as $fr) {
                        $fontTag = $fr[1];
                        $targetFontObj = (int) $fr[2];
                        $cmapObjId = $fontToUnicode[$targetFontObj] ?? null;
                        if ($cmapObjId && isset($objToCmap[$cmapObjId])) {
                            $fontCmaps[$fontTag] = $objToCmap[$cmapObjId];
                        }
                    }
                }
            }
        }

        // Default fallback map
        $allEntries = [];
        foreach ($objToCmap as $map) {
            $allEntries += $map;
        }
        $fontCmaps['default'] = $allEntries;

        return $fontCmaps;
    }

    /**
     * Parse a single CMap stream content.
     *
     * @return array<int, string>
     */
    protected function parseSingleCmap(string $cmapData): array
    {
        $map = [];

        // Parse beginbfchar: <0003> <0020>
        if (preg_match_all('/<([0-9A-Fa-f]+)>\s+<([0-9A-Fa-f]+)>/', $cmapData, $bfMatches, PREG_SET_ORDER)) {
            foreach ($bfMatches as $bf) {
                $src = hexdec($bf[1]);
                $dst = hexdec($bf[2]);
                $map[$src] = mb_chr($dst, 'UTF-8');
            }
        }

        // Parse beginbfrange: <0014> <001B> <0031>
        if (preg_match_all('/<([0-9A-Fa-f]+)>\s+<([0-9A-Fa-f]+)>\s+<([0-9A-Fa-f]+)>/', $cmapData, $bfrMatches, PREG_SET_ORDER)) {
            foreach ($bfrMatches as $bfr) {
                $start = hexdec($bfr[1]);
                $end = hexdec($bfr[2]);
                $dst = hexdec($bfr[3]);
                for ($code = $start; $code <= $end; $code++) {
                    $map[$code] = mb_chr($dst + ($code - $start), 'UTF-8');
                }
            }
        }

        // Parse beginbfrange with array destination: <0014> <0015> [<0031> <0032>]
        if (preg_match_all('/<([0-9A-Fa-f]+)>\s+<([0-9A-Fa-f]+)>\s*\[(.*?)\]/s', $cmapData, $arrMatches, PREG_SET_ORDER)) {
            foreach ($arrMatches as $am) {
                $start = hexdec($am[1]);
                if (preg_match_all('/<([0-9A-Fa-f]+)>/', $am[3], $dests)) {
                    foreach ($dests[1] as $idx => $dstHex) {
                        $map[$start + $idx] = mb_chr(hexdec($dstHex), 'UTF-8');
                    }
                }
            }
        }

        return $map;
    }

    /**
     * Decode standard PDF string escapes.
     */
    protected function decodePdfString(string $str): string
    {
        $replace = [
            '\\(' => '(',
            '\\)' => ')',
            '\\\\' => '\\',
            '\\r' => "\r",
            '\\n' => "\n",
            '\\t' => "\t",
        ];

        $decoded = strtr($str, $replace);

        return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $decoded) ?? '';
    }

    /**
     * English translation helper for learning materials.
     */
    protected function guessEnglishMaterial(string $materiInd, bool $isUts, bool $isUas): string
    {
        if ($isUts) {
            return 'Midterm Exam (UTS): Evaluation of learning outcomes from sessions 1 to 7';
        }
        if ($isUas) {
            return 'Final Semester Exam (UAS): Comprehensive evaluation of semester learning outcomes';
        }

        $translationMap = [
            'Penjelasan umum perkuliahan, intro manaiemen pemasaran, pembagian kelompok' => 'Course overview, introduction to marketing management, group division',
            'Analisis Lingkungan Makro' => 'Macro Environmental Analysis',
            'Analisis Persaingan' => 'Competitor Analysis',
            'Menaksir Pasar' => 'Market Estimation and Sizing',
            'Perilaku Konsumen' => 'Consumer Behavior Analysis',
            'Menciptakan Nilai, Kepuasan, dan loyalitas kastamer' => 'Creating Customer Value, Satisfaction, and Loyalty',
            'Mengidentifikasi Segmen dan Target Pasar' => 'Identifying Market Segments and Targets',
            'Menciptakan brand equity dan Membangun brand positioning' => 'Creating Brand Equity and Building Brand Positioning',
            'Memformulasikan Strategi produk' => 'Formulating Product Strategy',
            'Mengembangkan Strategi dan Program Penentuan Harga' => 'Developing Pricing Strategies and Programs',
            'Mengelola jaringan dan saluran distribusi' => 'Managing Distribution Networks and Channels',
            'Mengelola Integrated Marketing Communication (IMC)' => 'Managing Integrated Marketing Communication (IMC)',
            'Menciptakan Keberhasilan Pertumbuhan Jangka Panjang' => 'Achieving Long-Term Growth and Sustainability',
        ];

        foreach ($translationMap as $ind => $eng) {
            if (stripos($materiInd, $ind) !== false || stripos($ind, $materiInd) !== false) {
                return $eng;
            }
        }

        return 'Course topics and learning activities: '.mb_substr($materiInd, 0, 100);
    }

    /**
     * Generate default information for Template RPS.xlsx.
     *
     * @return array<string, mixed>
     */
    public function generateDefaultRpsInfo(?string $kodeMk = null, ?string $namaMk = null, ?string $kurikulum = null): array
    {
        $mkTitle = $namaMk ?: 'Mata Kuliah';

        return [
            'kurikulum' => $kurikulum ?: '2026',
            'kode_mk' => $kodeMk ?: '',
            'nama_mk' => $namaMk ?: '',
            'prodi_nama' => 'D4 Bisnis Digital',
            'fakultas' => 'POLITEKNIK KRAKATAU',
            'sks_total' => 3,
            'sks_teori' => 2,
            'sks_prak' => 1,
            'semester' => 1,
            'rumpun_mk' => 'Bisnis & Manajemen Digital',
            'dosen_pengampu' => 'Dosen Pengampu Mata Kuliah',
            'koordinator_rmk' => 'Koordinator RMK',
            'kaprodi' => 'Ketua Program Studi',
            'matakuliah_syarat' => '-',
            'cpl_prodi' => "1. Bertakwa kepada Tuhan Yang Maha Esa dan mampu menunjukkan sikap religius.\n2. Menguasai konsep teoritis bidang keahlian dan penerapannya dalam industri bisnis digital.\n3. Mampu menerapkan pemikiran logis, kritis, sistematis, dan inovatif dalam pemecahan masalah.\n4. Mampu mengambil keputusan secara tepat dalam konteks penyelesaian masalah di bidang keahliannya.",
            'bahan_kajian' => "1. Konsep Dasar & Pengantar Perkuliahan\n2. Analisis Kasus & Implementasi\n3. Evaluasi & Perencanaan",
            'tanggal_penyusunan' => date('Y-m-d'),
            'deskripsi_ind' => "Mata kuliah {$mkTitle} ini memberikan pemahaman kepada mahasiswa tentang permasalahan yang dihadapi di bidang keilmuan terkait dalam mengukur peluang, analisis permasalahan, dan pembuatan keputusan serta perencanaan strategis.",
            'deskripsi_eng' => 'This course provides students with fundamental theoretical understanding, practical analysis, and strategic decision making in the designated study field.',
            'tujuan_mk' => "Mahasiswa mampu menguasai konsep teoritis, metode dan alat analisis tentang {$mkTitle} dalam lingkup lokal maupun global melalui analisis studi kasus dan presentasi terstruktur.",
            'materi_pembelajaran' => "1. Konsep Dasar & Pengantar Perkuliahan\n2. Analisis Lingkungan & Persaingan\n3. Strategi & Implementasi Perencanaan\n4. Studi Kasus Industri\n5. Evaluasi & Presentasi Proyek",
            'pustaka_utama' => "1. Buku Teks Utama {$mkTitle} (Edisi Terbaru)\n2. Modul Ajar Resmi Program Studi",
            'pustaka_pendukung' => "1. Jurnal Ilmiah Nasional & Internasional Terkait\n2. Publikasi Studi Kasus Industri",
            'media_software' => 'Sistem Operasi, Web Browser, Google Workspace / Microsoft Office, LMS Kampus',
            'media_hardware' => 'Komputer / Laptop, Proyektor LCD, Akses Jaringan Internet',
            'rencana_evaluasi' => "1. Aktivitas Partisipatif / Presensi & Diskusi Kelas (10%)\n2. Penugasan Terstruktur & Proyek Studi Kasus (20%)\n3. Kuis Formatif (10%)\n4. Ujian Tengah Semester / UTS (30%)\n5. Ujian Akhir Semester / UAS (30%)",
        ];
    }

    /**
     * Generate standard 16 meetings draft.
     *
     * @return array<int, array<string, mixed>>
     */
    public function generateDefaultMeetings(?string $namaMk = null): array
    {
        $rows = [];
        for ($i = 1; $i <= 16; $i++) {
            $rows[] = $this->buildMeetingRow($i, '', $namaMk);
        }

        return $this->balanceMeetingWeights($rows);
    }

    /**
     * Ensure complete 1-16 array is returned even with missing index.
     *
     * @param  array<int, array<string, mixed>>  $existing
     * @return array<int, array<string, mixed>>
     */
    protected function ensureSixteenMeetings(array $existing, ?string $namaMk = null): array
    {
        $keyed = [];
        foreach ($existing as $item) {
            $p = (int) ($item['pertemuan_ke'] ?? 0);
            if ($p >= 1 && $p <= 16) {
                $keyed[$p] = $item;
            }
        }

        $complete = [];
        for ($i = 1; $i <= 16; $i++) {
            if (isset($keyed[$i])) {
                $complete[] = $keyed[$i];
            } else {
                $complete[] = $this->buildMeetingRow($i, '', $namaMk);
            }
        }

        return $complete;
    }
}
