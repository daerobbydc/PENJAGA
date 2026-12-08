<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('periode_akademiks', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran', 20); // e.g. 2026/2027
            $table->enum('semester', ['Ganjil', 'Genap', 'Antara'])->default('Ganjil');
            $table->string('nama', 100); // e.g. 2026/2027 Ganjil
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['tahun_ajaran', 'semester']);
        });

        // Seed default academic periods
        DB::table('periode_akademiks')->insert([
            [
                'tahun_ajaran' => '2026/2027',
                'semester' => 'Ganjil',
                'nama' => '2026/2027 Ganjil',
                'tanggal_mulai' => '2026-09-01',
                'tanggal_selesai' => '2027-02-15',
                'is_active' => true,
                'is_locked' => false,
                'keterangan' => 'Tahun Akademik berjalan saat ini.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tahun_ajaran' => '2025/2026',
                'semester' => 'Genap',
                'nama' => '2025/2026 Genap',
                'tanggal_mulai' => '2026-02-16',
                'tanggal_selesai' => '2026-08-31',
                'is_active' => false,
                'is_locked' => true,
                'keterangan' => 'Periode telah selesai dan diarsipkan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tahun_ajaran' => '2026/2027',
                'semester' => 'Genap',
                'nama' => '2026/2027 Genap',
                'tanggal_mulai' => '2027-02-16',
                'tanggal_selesai' => '2027-08-31',
                'is_active' => false,
                'is_locked' => false,
                'keterangan' => 'Periode mendatang (persiapan).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_akademiks');
    }
};
