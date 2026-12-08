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
        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('jenjang')->default('D4');
            $table->string('template_filename')->nullable();
            $table->timestamps();
        });

        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 50)->unique();
            $table->string('nama');
            $table->string('clean_nama')->index();
            $table->timestamps();
        });

        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_siakad', 50)->unique();
            $table->string('nama');
            $table->integer('kapasitas')->default(30);
            $table->timestamps();
        });

        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->constrained('prodis')->cascadeOnDelete();
            $table->string('kode_mk', 50);
            $table->string('nama_mk');
            $table->string('clean_nama')->index();
            $table->integer('sks_teori')->default(0);
            $table->integer('sks_prak')->default(0);
            $table->integer('sks_total')->default(2);
            $table->integer('semester')->default(1);
            $table->timestamps();
        });

        Schema::create('mk_synonyms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->nullable()->constrained('prodis')->cascadeOnDelete();
            $table->string('raw_name');
            $table->string('clean_name')->index();
            $table->foreignId('target_mk_id')->constrained('mata_kuliahs')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('dosen_aliases', function (Blueprint $table) {
            $table->id();
            $table->string('alias_name');
            $table->string('clean_alias')->index();
            $table->foreignId('target_dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->constrained('prodis')->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')->nullable()->constrained('mata_kuliahs')->nullOnDelete();
            $table->foreignId('dosen_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->foreignId('ruangan_id')->nullable()->constrained('ruangans')->nullOnDelete();
            $table->integer('hari')->default(1); // 1 = Senin ... 7 = Minggu
            $table->string('jam_mulai', 10)->default('');
            $table->string('jam_selesai', 10)->default('');
            $table->string('nama_kelas')->default('');
            $table->string('id_kelas_mhs', 20)->default('AP');
            $table->string('sebaran_kelas', 20)->default('AP');
            $table->integer('sistem_kuliah')->default(1);
            $table->integer('kapasitas')->default(20);
            $table->string('raw_mk')->nullable();
            $table->string('raw_dosen')->nullable();
            $table->string('raw_ruang')->nullable();
            $table->string('raw_waktu')->nullable();
            $table->boolean('is_complete')->default(false);
            $table->boolean('has_conflict')->default(false);
            $table->json('conflict_reasons')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
        Schema::dropIfExists('dosen_aliases');
        Schema::dropIfExists('mk_synonyms');
        Schema::dropIfExists('mata_kuliahs');
        Schema::dropIfExists('ruangans');
        Schema::dropIfExists('dosens');
        Schema::dropIfExists('prodis');
    }
};
