<?php

namespace Tests\Feature;

use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RpsStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_has_rps_false_when_not_saved(): void
    {
        $user = User::factory()->create();
        $prodi = Prodi::create(['kode' => 'TI', 'nama' => 'Teknik Informatika']);
        $mk = MataKuliah::create([
            'prodi_id' => $prodi->id,
            'kode_mk' => 'TI101',
            'nama_mk' => 'Dasar Pemrograman',
            'sks_teori' => 2,
            'sks_prak' => 1,
            'sks_total' => 3,
            'semester' => 1,
            'kurikulum' => '2024',
        ]);

        $response = $this->actingAs($user)->getJson("/kurikulum/{$mk->id}/rps");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'has_rps' => false,
                'kode_mk' => 'TI101',
                'data' => [],
            ]);
    }

    public function test_save_and_show_rps_with_meetings(): void
    {
        $user = User::factory()->create();
        $prodi = Prodi::create(['kode' => 'TI', 'nama' => 'Teknik Informatika']);
        $mk = MataKuliah::create([
            'prodi_id' => $prodi->id,
            'kode_mk' => 'TI101',
            'nama_mk' => 'Dasar Pemrograman',
            'sks_teori' => 2,
            'sks_prak' => 1,
            'sks_total' => 3,
            'semester' => 1,
            'kurikulum' => '2024',
        ]);

        $meetings = [];
        for ($i = 1; $i <= 16; $i++) {
            $meetings[] = [
                'pertemuan_ke' => $i,
                'cpmk' => 'CPMK-1',
                'sub_cpmk' => "Sub-CPMK Ke-{$i}: Mahasiswa mampu memahami topik",
                'id_jenis' => $i === 8 ? 'T' : ($i === 16 ? 'A' : 'K'),
                'materi_ind' => "Materi Ke-{$i}",
                'materi_en' => "Topic {$i}",
                'indikator' => 'Memahami konsep',
                'bentuk_kriteria' => 'Kuis',
                'metode_luring' => 'Kuliah Tatap Muka',
                'metode_daring' => 'LMS',
                'bobot' => 5.0,
            ];
        }

        $payload = [
            'mata_kuliah_id' => $mk->id,
            'kode_mk' => 'TI101',
            'nama_mk' => 'Dasar Pemrograman',
            'kurikulum' => '2024',
            'rps_info' => [
                'kode_mk' => 'TI101',
                'nama_mk' => 'Dasar Pemrograman',
                'kurikulum' => '2024',
                'prodi_nama' => 'Teknik Informatika',
                'fakultas' => 'Fakultas Ilmu Komputer',
                'sks_total' => 3,
                'sks_teori' => 2,
                'sks_prak' => 1,
                'semester' => 1,
                'rumpun_mk' => 'Pemrograman Dasar',
                'dosen_pengampu' => 'Dosen Pengampu TI',
                'cpl_prodi' => 'CPL Prodi TI',
                'bahan_kajian' => 'Bahan Kajian Algoritma',
                'tanggal_penyusunan' => '2026-09-22',
                'deskripsi_ind' => 'Deskripsi Bahasa Indonesia',
                'deskripsi_eng' => 'Description in English',
                'tujuan_mk' => 'Tujuan Pembelajaran',
                'materi_pembelajaran' => 'Materi Pembelajaran Lengkap',
                'pustaka_utama' => 'Buku Utama',
                'pustaka_pendukung' => 'Buku Pendukung',
                'media_software' => 'VSCode, Git',
                'media_hardware' => 'Laptop PC',
            ],
            'meetings' => $meetings,
        ];

        // 1. Save
        $saveResponse = $this->actingAs($user)->postJson('/kurikulum/rps/save', $payload);

        $saveResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'mata_kuliah_id' => $mk->id,
            ]);

        $this->assertDatabaseHas('rps', [
            'mata_kuliah_id' => $mk->id,
            'kode_mk' => 'TI101',
            'kurikulum' => '2024',
            'deskripsi_ind' => 'Deskripsi Bahasa Indonesia',
        ]);

        $this->assertDatabaseCount('rps_meetings', 16);

        // 2. Fetch via show
        $showResponse = $this->actingAs($user)->getJson("/kurikulum/{$mk->id}/rps");
        $showResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'has_rps' => true,
                'kode_mk' => 'TI101',
            ]);

        $this->assertCount(16, $showResponse->json('data'));
        $this->assertEquals('Buku Utama', $showResponse->json('rps_info.pustaka_utama'));
        $this->assertEquals('Teknik Informatika', $showResponse->json('rps_info.prodi_nama'));
        $this->assertEquals('CPL Prodi TI', $showResponse->json('rps_info.cpl_prodi'));
        $this->assertEquals('Sub-CPMK Ke-1: Mahasiswa mampu memahami topik', $showResponse->json('data.0.sub_cpmk'));

        // 3. Update existing without duplicates
        $payload['rps_info']['deskripsi_ind'] = 'Deskripsi Terupdate';
        $updateResponse = $this->actingAs($user)->postJson('/kurikulum/rps/save', $payload);
        $updateResponse->assertStatus(200);

        $this->assertDatabaseCount('rps', 1);
        $this->assertDatabaseCount('rps_meetings', 16);
        $this->assertDatabaseHas('rps', [
            'mata_kuliah_id' => $mk->id,
            'deskripsi_ind' => 'Deskripsi Terupdate',
        ]);
    }
}
