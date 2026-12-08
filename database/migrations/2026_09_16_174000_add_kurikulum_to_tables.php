<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mata_kuliahs', function (Blueprint $table) {
            // e.g. "2020", "2022", null = single kurikulum
            $table->string('kurikulum', 20)->nullable()->default(null)->after('semester');
        });

        Schema::table('jadwals', function (Blueprint $table) {
            // tracks which kurikulum block this schedule row came from
            $table->string('kurikulum', 20)->nullable()->default(null)->after('kapasitas');
        });
    }

    public function down(): void
    {
        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->dropColumn('kurikulum');
        });
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropColumn('kurikulum');
        });
    }
};
