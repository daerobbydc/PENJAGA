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
        Schema::table('rps', function (Blueprint $table) {
            $table->string('prodi_nama')->nullable()->after('nama_mk');
            $table->string('fakultas')->nullable()->after('prodi_nama');
            $table->unsignedTinyInteger('sks_teori')->nullable()->after('fakultas');
            $table->unsignedTinyInteger('sks_prak')->nullable()->after('sks_teori');
            $table->unsignedTinyInteger('sks_total')->nullable()->after('sks_prak');
            $table->unsignedTinyInteger('semester')->nullable()->after('sks_total');
            $table->string('rumpun_mk')->nullable()->after('semester');
            $table->string('dosen_pengampu')->nullable()->after('rumpun_mk');
            $table->string('koordinator_rmk')->nullable()->after('dosen_pengampu');
            $table->string('kaprodi')->nullable()->after('koordinator_rmk');
            $table->string('matakuliah_syarat')->nullable()->after('kaprodi');
            $table->text('cpl_prodi')->nullable()->after('matakuliah_syarat');
            $table->text('bahan_kajian')->nullable()->after('cpl_prodi');
            $table->text('rencana_evaluasi')->nullable()->after('media_hardware');
        });

        Schema::table('rps_meetings', function (Blueprint $table) {
            $table->text('sub_cpmk')->nullable()->after('cpmk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rps_meetings', function (Blueprint $table) {
            $table->dropColumn('sub_cpmk');
        });

        Schema::table('rps', function (Blueprint $table) {
            $table->dropColumn([
                'prodi_nama',
                'fakultas',
                'sks_teori',
                'sks_prak',
                'sks_total',
                'semester',
                'rumpun_mk',
                'dosen_pengampu',
                'koordinator_rmk',
                'kaprodi',
                'matakuliah_syarat',
                'cpl_prodi',
                'bahan_kajian',
                'rencana_evaluasi',
            ]);
        });
    }
};
