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
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jam_mulai', 10);
            $table->string('jam_selesai', 10);
            $table->integer('urutan')->default(1);
            $table->boolean('is_active')->default(true);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // Seed standard academic sessions of Politeknik Krakatau matching template Excel
        $defaultSlots = [
            ['nama' => 'Sesi 1 Pagi (2 SKS)', 'jam_mulai' => '08:00', 'jam_selesai' => '09:30', 'urutan' => 1, 'is_active' => true, 'keterangan' => 'Pagi (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 1 Pagi (3 SKS)', 'jam_mulai' => '08:00', 'jam_selesai' => '10:15', 'urutan' => 2, 'is_active' => true, 'keterangan' => 'Pagi (Kuliah 3 SKS)'],
            ['nama' => 'Sesi 2 Pagi A (2 SKS)', 'jam_mulai' => '10:00', 'jam_selesai' => '11:30', 'urutan' => 3, 'is_active' => true, 'keterangan' => 'Pagi Lanjutan (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 2 Pagi A (3 SKS)', 'jam_mulai' => '10:00', 'jam_selesai' => '12:15', 'urutan' => 4, 'is_active' => true, 'keterangan' => 'Pagi Lanjutan (Kuliah 3 SKS)'],
            ['nama' => 'Sesi 2 Pagi B (2 SKS)', 'jam_mulai' => '10:30', 'jam_selesai' => '12:00', 'urutan' => 5, 'is_active' => true, 'keterangan' => 'Pagi Lanjutan Opsi B (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 2 Pagi B (3 SKS)', 'jam_mulai' => '10:30', 'jam_selesai' => '12:45', 'urutan' => 6, 'is_active' => true, 'keterangan' => 'Pagi Lanjutan Opsi B (Kuliah 3 SKS)'],
            ['nama' => 'Sesi 3 Siang (2 SKS)', 'jam_mulai' => '13:00', 'jam_selesai' => '14:30', 'urutan' => 7, 'is_active' => true, 'keterangan' => 'Siang Ba\'da Dzuhur (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 3 Siang (3 SKS)', 'jam_mulai' => '13:00', 'jam_selesai' => '15:15', 'urutan' => 8, 'is_active' => true, 'keterangan' => 'Siang Ba\'da Dzuhur (Kuliah 3 SKS)'],
            ['nama' => 'Sesi 4 Sore (2 SKS)', 'jam_mulai' => '15:30', 'jam_selesai' => '17:00', 'urutan' => 9, 'is_active' => true, 'keterangan' => 'Sore Ba\'da Ashar (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 4 Sore (Praktikum)', 'jam_mulai' => '15:30', 'jam_selesai' => '17:30', 'urutan' => 10, 'is_active' => true, 'keterangan' => 'Sore / Praktikum (120 Menit)'],
            ['nama' => 'Sesi 1 Malam (2 SKS)', 'jam_mulai' => '18:30', 'jam_selesai' => '19:45', 'urutan' => 11, 'is_active' => true, 'keterangan' => 'Reguler Sore / Malam (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 1 Malam (3 SKS)', 'jam_mulai' => '18:30', 'jam_selesai' => '20:15', 'urutan' => 12, 'is_active' => true, 'keterangan' => 'Reguler Sore / Malam (Kuliah 3 SKS)'],
            ['nama' => 'Sesi 2 Malam (2 SKS)', 'jam_mulai' => '20:15', 'jam_selesai' => '21:30', 'urutan' => 13, 'is_active' => true, 'keterangan' => 'Reguler Sore / Malam Lanjutan (Kuliah 2 SKS)'],
            ['nama' => 'Sesi 2 Malam (3 SKS)', 'jam_mulai' => '20:15', 'jam_selesai' => '22:00', 'urutan' => 14, 'is_active' => true, 'keterangan' => 'Reguler Sore / Malam Lanjutan (Kuliah 3 SKS)'],
        ];

        $now = now();
        foreach ($defaultSlots as $slot) {
            DB::table('time_slots')->insert(array_merge($slot, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
