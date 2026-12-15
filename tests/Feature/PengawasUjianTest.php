<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\PengawasUjian;
use App\Models\Prodi;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengawasUjianTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodi;

    private Dosen $dosen;

    private Ruangan $ruangan;

    private MataKuliah $mataKuliah;

    private Jadwal $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodi = Prodi::create([
            'kode' => 'RPL',
            'nama' => 'Rekayasa Perangkat Lunak',
            'jenjang' => 'D4',
        ]);

        $this->dosen = Dosen::create([
            'nip' => '198801012020011001',
            'nama' => 'Dr. Andi Wijaya',
            'clean_nama' => 'andi wijaya',
        ]);

        $this->ruangan = Ruangan::create([
            'kode_siakad' => 'R201',
            'nama' => 'Ruang 201',
            'kapasitas' => 40,
        ]);

        $this->mataKuliah = MataKuliah::create([
            'prodi_id' => $this->prodi->id,
            'kode_mk' => 'RPL201',
            'nama_mk' => 'Pemrograman Web',
            'clean_nama' => 'pemrograman web',
            'sks_teori' => 2,
            'sks_prak' => 1,
            'sks_total' => 3,
            'semester' => 2,
        ]);

        $this->jadwal = Jadwal::create([
            'prodi_id' => $this->prodi->id,
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_id' => $this->dosen->id,
            'ruangan_id' => $this->ruangan->id,
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'nama_kelas' => '2A',
            'kapasitas' => 30,
        ]);
    }

    public function test_public_form_requires_and_persists_jumlah_peserta(): void
    {
        $missingResponse = $this->post(route('pengawas-ujian.public.store'), [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ]);

        $missingResponse->assertSessionHasErrors('jumlah_peserta');

        $negativeResponse = $this->post(route('pengawas-ujian.public.store'), [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'jumlah_peserta' => -1,
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ]);

        $negativeResponse->assertSessionHasErrors('jumlah_peserta');

        $validResponse = $this->post(route('pengawas-ujian.public.store'), [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'tanggal_ujian' => '2026-12-15',
            'jumlah_peserta' => 27,
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ]);

        $validResponse->assertRedirect();
        $validResponse->assertSessionHas('success');

        $this->assertDatabaseHas('pengawas_ujians', [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'jumlah_peserta' => 27,
        ]);

        $formResponse = $this->get(route('pengawas-ujian.public', ['jenis_ujian' => 'UTS']));
        $formResponse->assertStatus(200);
        $formResponse->assertInertia(fn ($page) => $page
            ->component('PengawasUjian/PublicForm')
            ->where('sessions.0.recorded_jumlah_peserta', 27)
            ->where('sessions.0.kapasitas', 30)
        );
    }

    public function test_public_form_allows_zero_jumlah_peserta(): void
    {
        $response = $this->post(route('pengawas-ujian.public.store'), [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UAS',
            'jumlah_peserta' => 0,
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $record = PengawasUjian::where('jadwal_id', $this->jadwal->id)
            ->where('jenis_ujian', 'UAS')
            ->first();

        $this->assertNotNull($record);
        $this->assertSame(0, $record->jumlah_peserta);
    }

    public function test_admin_index_and_store_handle_jumlah_peserta_and_joint_class_recap(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        // Quick mark without jumlah_peserta remains supported
        $quickResponse = $this->actingAs($user)->post(route('pengawas-ujian.store'), [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ]);
        $quickResponse->assertRedirect();

        $this->assertDatabaseHas('pengawas_ujians', [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'jumlah_peserta' => null,
        ]);

        // Update via modal with jumlah_peserta and mark as joint class
        $this->jadwal->update(['is_joint_class' => true]);
        $jointJadwal = Jadwal::create([
            'prodi_id' => $this->prodi->id,
            'mata_kuliah_id' => $this->mataKuliah->id,
            'dosen_id' => $this->dosen->id,
            'ruangan_id' => $this->ruangan->id,
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'nama_kelas' => '2B',
            'kapasitas' => 25,
            'is_joint_class' => true,
        ]);

        $this->actingAs($user)->post(route('pengawas-ujian.store'), [
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'jumlah_peserta' => 24,
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('pengawas-ujian.store'), [
            'jadwal_id' => $jointJadwal->id,
            'jenis_ujian' => 'UTS',
            'jumlah_peserta' => 16,
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_status' => 'hadir',
        ])->assertRedirect();

        $indexResponse = $this->actingAs($user)->get(route('pengawas-ujian.index', ['jenis_ujian' => 'UTS']));
        $indexResponse->assertStatus(200);
        $indexResponse->assertInertia(fn ($page) => $page
            ->component('PengawasUjian/Index')
            ->where('sessions.0.record.jumlah_peserta', 24)
            ->where('sessions.1.record.jumlah_peserta', 16)
            ->where('rekap.0.total_hadir', 1)
            ->where('rekap.0.total_peserta', 40)
            ->where('rekap.0.peserta_tercatat', 2)
            ->where('rekap.0.items.0.jumlah_peserta', 40)
        );
    }

    public function test_export_csv_includes_jumlah_peserta_summary_and_session_recap(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        PengawasUjian::create([
            'jadwal_id' => $this->jadwal->id,
            'jenis_ujian' => 'UTS',
            'tanggal_ujian' => '2026-12-15',
            'jumlah_peserta' => 28,
            'pengawas_1_dosen_id' => $this->dosen->id,
            'pengawas_1_nama' => $this->dosen->nama,
            'pengawas_1_status' => 'hadir',
        ]);

        $response = $this->actingAs($user)->get(route('pengawas-ujian.export', [
            'jenis_ujian' => 'UTS',
            'tarif' => 50000,
        ]));

        $response->assertStatus(200);
        $csvContent = $response->streamedContent();

        $this->assertStringContainsString('Total Peserta Hadir', $csvContent);
        $this->assertStringContainsString('REKAP SESI UJIAN & PESERTA HADIR UTS', $csvContent);
        $this->assertStringContainsString('Jumlah Peserta Hadir', $csvContent);
        $this->assertStringContainsString('28', $csvContent);
    }
}
