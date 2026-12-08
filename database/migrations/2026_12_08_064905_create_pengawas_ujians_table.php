<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengawas_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->nullable()->constrained('periode_akademiks')->nullOnDelete();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->string('jenis_ujian', 10)->default('UTS'); // UTS | UAS
            $table->date('tanggal_ujian')->nullable();

            // Pengawas 1 (Utama / Pengganti)
            $table->foreignId('pengawas_1_dosen_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->string('pengawas_1_nama')->nullable();
            $table->string('pengawas_1_status', 20)->default('hadir'); // hadir | pengganti

            // Pengawas 2 (Opsional, jika 1 ruang 2 pengawas)
            $table->foreignId('pengawas_2_dosen_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->string('pengawas_2_nama')->nullable();
            $table->string('pengawas_2_status', 20)->default('hadir'); // hadir | pengganti

            $table->text('catatan')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['jadwal_id', 'jenis_ujian'], 'pengawas_ujian_jadwal_jenis_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengawas_ujians');
    }
};
