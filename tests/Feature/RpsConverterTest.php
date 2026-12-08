<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RpsConverterTest extends TestCase
{
    use RefreshDatabase;

    public function test_extract_returns_default_sixteen_meetings_when_no_file_uploaded(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/kurikulum/rps/extract', [
            'kode_mk' => 'RPL101',
            'nama_mk' => 'Algoritma dan Pemrograman',
            'kurikulum' => '2024',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'kode_mk' => 'RPL101',
                'nama_mk' => 'Algoritma dan Pemrograman',
            ]);

        $data = $response->json('data');
        $this->assertIsArray($data);
        $this->assertCount(16, $data);

        // Check meeting 8 is UTS (T) and meeting 16 is UAS (A)
        $this->assertEquals(8, $data[7]['pertemuan_ke']);
        $this->assertEquals('T', $data[7]['id_jenis']);
        $this->assertEquals(16, $data[15]['pertemuan_ke']);
        $this->assertEquals('A', $data[15]['id_jenis']);

        // Check rps_info
        $rpsInfo = $response->json('rps_info');
        $this->assertIsArray($rpsInfo);
        $this->assertEquals('RPL101', $rpsInfo['kode_mk']);
        $this->assertNotEmpty($rpsInfo['deskripsi_ind']);
    }

    public function test_export_excel_generates_valid_spreadsheet_download(): void
    {
        $user = User::factory()->create();

        $meetings = [];
        for ($i = 1; $i <= 16; $i++) {
            $jenis = ($i === 8) ? 'T' : (($i === 16) ? 'A' : 'K');
            $meetings[] = [
                'pertemuan_ke' => $i,
                'cpmk' => 'CPMK-1',
                'id_jenis' => $jenis,
                'materi_ind' => "Materi Perkuliahan Pertemuan {$i}",
                'materi_en' => "Lecture Topics for Week {$i}",
                'indikator' => 'Ketepatan pemahaman mahasiswa',
                'bentuk_kriteria' => 'Kuis dan Tugas',
                'metode_luring' => 'Kuliah Tatap Muka',
                'metode_daring' => 'E-Learning',
                'bobot' => 5,
            ];
        }

        $response = $this->actingAs($user)->post('/kurikulum/rps/export-excel', [
            'kode_mk' => 'TIF201',
            'nama_mk' => 'Basis Data',
            'meetings' => $meetings,
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_export_header_excel_generates_valid_template_rps_download(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/kurikulum/rps/export-header-excel', [
            'kurikulum' => '2024',
            'kode_mk' => 'RPL202',
            'tanggal_penyusunan' => '2026-09-21',
            'deskripsi_ind' => 'Deskripsi mata kuliah Indonesia.',
            'deskripsi_eng' => 'Course description in English.',
            'tujuan_mk' => 'Tujuan mata kuliah.',
            'materi_pembelajaran' => 'Materi pembelajaran ringkas.',
            'pustaka_utama' => 'Buku Referensi Utama',
            'pustaka_pendukung' => 'Jurnal Ilmiah',
            'media_software' => 'VS Code, MySQL',
            'media_hardware' => 'Laptop, Proyektor',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_extract_parses_real_laporan_rps_pdf_file(): void
    {
        $realPdfPath = base_path('Laporan RPS Mata Kuliah.pdf');
        if (! file_exists($realPdfPath)) {
            $this->markTestSkipped('Laporan RPS Mata Kuliah.pdf not found in root.');
        }

        $user = User::factory()->create();
        $uploaded = new UploadedFile(
            $realPdfPath,
            'Laporan RPS Mata Kuliah.pdf',
            'application/pdf',
            null,
            true
        );

        $response = $this->actingAs($user)->post('/kurikulum/rps/extract', [
            'pdf_file' => $uploaded,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $data = $response->json('data');
        $this->assertCount(16, $data);

        // Check UTS on week 8 has T and UAS on week 16 has A
        $this->assertEquals('T', $data[7]['id_jenis']);
        $this->assertEquals('A', $data[15]['id_jenis']);

        // Check meeting contents
        $this->assertStringContainsString('Analisis Lingkungan Makro', $data[1]['materi_ind']);
        $this->assertStringContainsString('Analisis Persaingan', $data[2]['materi_ind']);

        // Check total weight equals 100%
        $totalWeight = array_sum(array_column($data, 'bobot'));
        $this->assertEquals(100, $totalWeight);

        // Check rps_info has detected Kode MK and Nama MK
        $rpsInfo = $response->json('rps_info');
        $this->assertEquals('BDTI-1204', $rpsInfo['kode_mk']);
        $this->assertEquals('Manajemen Pemasaran Digital Dasar', $rpsInfo['nama_mk']);
        $this->assertStringContainsString('pemasaran', strtolower($rpsInfo['deskripsi_ind']));
        $this->assertNotEmpty($rpsInfo['materi_pembelajaran']);
    }

    public function test_export_docx_generates_valid_word_download(): void
    {
        $user = User::factory()->create();

        $meetings = [];
        for ($i = 1; $i <= 16; $i++) {
            $meetings[] = [
                'pertemuan_ke' => $i,
                'cpmk' => 'CPMK-1',
                'id_jenis' => ($i === 8) ? 'T' : (($i === 16) ? 'A' : 'K'),
                'materi_ind' => "Materi Sesi {$i}",
                'materi_en' => "Session {$i} Topic",
                'indikator' => 'Indikator Penilaian',
                'bentuk_kriteria' => 'Bentuk Kriteria',
                'metode_luring' => 'Metode Luring',
                'metode_daring' => 'Metode Daring',
                'bobot' => ($i === 8) ? 30 : (($i === 16) ? 35 : 2),
            ];
        }

        $rpsInfo = [
            'kurikulum' => '2024',
            'kode_mk' => 'BDTI-1204',
            'nama_mk' => 'Manajemen Pemasaran Digital Dasar',
            'tanggal_penyusunan' => '1 April 2026',
            'deskripsi_ind' => 'Deskripsi bahasa Indonesia',
            'deskripsi_eng' => 'English description',
            'tujuan_mk' => 'Tujuan perkuliahan',
            'materi_pembelajaran' => 'Materi pokok',
            'pustaka_utama' => 'Pustaka Utama',
            'pustaka_pendukung' => 'Pustaka Pendukung',
            'media_software' => 'Media Software',
            'media_hardware' => 'Media Hardware',
        ];

        $response = $this->actingAs($user)->post('/kurikulum/rps/export-docx', [
            'rps_info' => $rpsInfo,
            'meetings' => $meetings,
            'kode_mk' => 'BDTI-1204',
            'nama_mk' => 'Manajemen Pemasaran Digital Dasar',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    }
}
