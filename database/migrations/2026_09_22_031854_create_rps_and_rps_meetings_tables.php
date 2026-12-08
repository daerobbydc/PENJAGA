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
        Schema::create('rps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->nullable()->constrained('mata_kuliahs')->cascadeOnDelete();
            $table->string('kurikulum')->nullable();
            $table->string('kode_mk');
            $table->string('nama_mk')->nullable();
            $table->string('tanggal_penyusunan')->nullable();
            $table->text('deskripsi_ind')->nullable();
            $table->text('deskripsi_eng')->nullable();
            $table->text('tujuan_mk')->nullable();
            $table->text('materi_pembelajaran')->nullable();
            $table->text('pustaka_utama')->nullable();
            $table->text('pustaka_pendukung')->nullable();
            $table->text('media_software')->nullable();
            $table->text('media_hardware')->nullable();
            $table->timestamps();

            $table->index(['kode_mk', 'kurikulum']);
        });

        Schema::create('rps_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rps_id')->constrained('rps')->cascadeOnDelete();
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->string('cpmk', 50)->nullable();
            $table->string('id_jenis', 10)->default('K');
            $table->text('materi_ind')->nullable();
            $table->text('materi_en')->nullable();
            $table->text('indikator')->nullable();
            $table->text('bentuk_kriteria')->nullable();
            $table->text('metode_luring')->nullable();
            $table->text('metode_daring')->nullable();
            $table->decimal('bobot', 5, 2)->default(0);
            $table->timestamps();

            $table->index(['rps_id', 'pertemuan_ke']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rps_meetings');
        Schema::dropIfExists('rps');
    }
};
