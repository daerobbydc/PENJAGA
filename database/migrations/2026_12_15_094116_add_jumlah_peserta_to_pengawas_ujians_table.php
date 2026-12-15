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
        Schema::table('pengawas_ujians', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_peserta')->nullable()->after('tanggal_ujian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengawas_ujians', function (Blueprint $table) {
            $table->dropColumn('jumlah_peserta');
        });
    }
};
