<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed prodis
        Prodi::create(['id' => 1, 'kode' => 'TREM', 'nama' => 'Teknik Rekayasa Elektro Medis', 'jenjang' => 'D4']);
        Prodi::create(['id' => 2, 'kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak Aplikasi', 'jenjang' => 'D3']);
    }

    public function test_superadmin_can_access_restricted_administrative_areas(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $responsePeriode = $this->actingAs($superadmin)->get('/periode-akademik');
        $responsePeriode->assertStatus(200);

        $responseMapping = $this->actingAs($superadmin)->get('/mapping');
        $responseMapping->assertStatus(200);
    }

    public function test_admin_prodi_cannot_access_periode_akademik(): void
    {
        $adminProdi = User::factory()->create([
            'role' => 'admin_prodi',
            'prodi_id' => 2, // RPL
        ]);

        $response = $this->actingAs($adminProdi)->get('/periode-akademik');
        $response->assertStatus(403);
    }

    public function test_admin_prodi_cannot_access_mapping_mk(): void
    {
        $adminProdi = User::factory()->create([
            'role' => 'admin_prodi',
            'prodi_id' => 2, // RPL
        ]);

        $response = $this->actingAs($adminProdi)->get('/mapping');
        $response->assertStatus(403);
    }

    public function test_admin_prodi_cannot_modify_schedules_of_other_prodi(): void
    {
        $adminProdiRpl = User::factory()->create([
            'role' => 'admin_prodi',
            'prodi_id' => 2, // RPL
        ]);

        // Attempt to create schedule in TREM (prodi_id: 1)
        $response = $this->actingAs($adminProdiRpl)->post('/schedules', [
            'prodi_id' => 1,
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'kapasitas' => 30,
            'sistem_kuliah' => 1,
            'nama_kelas' => 'TM-1A',
        ]);

        $response->assertStatus(403);
    }
}
