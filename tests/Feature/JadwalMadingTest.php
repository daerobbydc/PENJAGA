<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\Prodi;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalMadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/jadwal-mading');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_jadwal_mading_index(): void
    {
        $user = User::factory()->create();
        $prodi = Prodi::create(['kode' => 'BD', 'nama' => 'D4 Bisnis Digital']);
        $dosen = Dosen::create(['nama' => 'Dosen Pengampu Mading', 'clean_nama' => 'dosen pengampu mading', 'nip' => '12345678']);
        $ruang = Ruangan::create(['nama' => 'Ruang Lab 1', 'kode_siakad' => 'LAB1', 'kapasitas' => 30]);

        $mk = MataKuliah::create([
            'prodi_id' => $prodi->id,
            'kode_mk' => 'BD101',
            'nama_mk' => 'Pengantar Bisnis Digital',
            'sks_teori' => 2,
            'sks_prak' => 1,
            'sks_total' => 3,
            'semester' => 1,
            'kurikulum' => '2024',
        ]);

        Jadwal::create([
            'prodi_id' => $prodi->id,
            'mata_kuliah_id' => $mk->id,
            'dosen_id' => $dosen->id,
            'ruangan_id' => $ruang->id,
            'hari' => 1, // Senin
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'nama_kelas' => '1A',
            'sistem_kuliah' => 1,
            'kurikulum' => '2024',
        ]);

        $response = $this->actingAs($user)->get('/jadwal-mading');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('JadwalMading/Index')
            ->has('prodis')
            ->has('classSheets', 1)
            ->where('classSheets.0.nama_kelas', '1A')
            ->where('classSheets.0.total_sks', 3)
            ->has('timeSlots')
            ->has('days')
            ->has('periodeInfo')
        );
    }

    public function test_filter_by_prodi_and_kelas(): void
    {
        $user = User::factory()->create();
        $prodi1 = Prodi::create(['kode' => 'BD', 'nama' => 'D4 Bisnis Digital']);
        $prodi2 = Prodi::create(['kode' => 'TI', 'nama' => 'Teknik Informatika']);

        $dosen = Dosen::create(['nama' => 'Dosen Test', 'clean_nama' => 'dosen test', 'nip' => '99999999']);
        $ruang = Ruangan::create(['nama' => 'Ruang 101', 'kode_siakad' => 'R101']);

        $mk1 = MataKuliah::create([
            'prodi_id' => $prodi1->id,
            'kode_mk' => 'BD101',
            'nama_mk' => 'Bisnis Digital 1',
            'sks_total' => 3,
            'semester' => 1,
            'kurikulum' => '2024',
        ]);

        $mk2 = MataKuliah::create([
            'prodi_id' => $prodi2->id,
            'kode_mk' => 'TI201',
            'nama_mk' => 'Struktur Data',
            'sks_total' => 3,
            'semester' => 3,
            'kurikulum' => '2024',
        ]);

        Jadwal::create([
            'prodi_id' => $prodi1->id,
            'mata_kuliah_id' => $mk1->id,
            'dosen_id' => $dosen->id,
            'ruangan_id' => $ruang->id,
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'nama_kelas' => '1A',
        ]);

        Jadwal::create([
            'prodi_id' => $prodi2->id,
            'mata_kuliah_id' => $mk2->id,
            'dosen_id' => $dosen->id,
            'ruangan_id' => $ruang->id,
            'hari' => 2,
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:40',
            'nama_kelas' => '3B',
        ]);

        // Filter prodi 1
        $response1 = $this->actingAs($user)->get("/jadwal-mading?prodi_id={$prodi1->id}");
        $response1->assertStatus(200);
        $response1->assertInertia(fn ($page) => $page
            ->has('classSheets', 1)
            ->where('classSheets.0.prodi_id', $prodi1->id)
            ->where('classSheets.0.nama_kelas', '1A')
        );

        // Filter kelas 3B
        $response2 = $this->actingAs($user)->get('/jadwal-mading?kelas=3B');
        $response2->assertStatus(200);
        $response2->assertInertia(fn ($page) => $page
            ->has('classSheets', 1)
            ->where('classSheets.0.nama_kelas', '3B')
        );
    }

    public function test_filter_by_sistem_kuliah(): void
    {
        $user = User::factory()->create();
        $prodi = Prodi::create(['kode' => 'RPL', 'nama' => 'Teknologi Rekayasa Perangkat Lunak', 'jenjang' => 'D4']);
        $dosen = Dosen::create(['nama' => 'Dosen RPL', 'clean_nama' => 'dosen rpl', 'nip' => '88888888']);
        $ruang = Ruangan::create(['nama' => 'Lab RPL', 'kode_siakad' => 'LRPL']);

        $mk = MataKuliah::create([
            'prodi_id' => $prodi->id,
            'kode_mk' => 'RPL101',
            'nama_mk' => 'Algoritma',
            'sks_total' => 3,
            'semester' => 1,
            'kurikulum' => '2024',
        ]);

        // Reguler Pagi
        Jadwal::create([
            'prodi_id' => $prodi->id,
            'mata_kuliah_id' => $mk->id,
            'dosen_id' => $dosen->id,
            'ruangan_id' => $ruang->id,
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'nama_kelas' => 'R1-1A',
            'sistem_kuliah' => 1,
        ]);

        // Reguler Sore
        Jadwal::create([
            'prodi_id' => $prodi->id,
            'mata_kuliah_id' => $mk->id,
            'dosen_id' => $dosen->id,
            'ruangan_id' => $ruang->id,
            'hari' => 1,
            'jam_mulai' => '17:00',
            'jam_selesai' => '18:40',
            'nama_kelas' => 'R2-1A',
            'sistem_kuliah' => 2,
        ]);

        // Filter sistem 2 (Reguler Sore)
        $response = $this->actingAs($user)->get('/jadwal-mading?sistem_kuliah=2');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('classSheets', 1)
            ->where('classSheets.0.sistem_kuliah', 'Reguler Sore')
            ->where('classSheets.0.nama_kelas', 'R2-1A')
            ->where('classSheets.0.prodi_nama_full', 'D4 Teknologi Rekayasa Perangkat Lunak')
        );
    }
}
