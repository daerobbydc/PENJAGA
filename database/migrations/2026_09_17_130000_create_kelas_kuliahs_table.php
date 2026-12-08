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
        Schema::create('kelas_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')->constrained('prodis')->onDelete('cascade');
            $table->string('nama_kelas');
            $table->integer('semester')->default(1);
            $table->string('id_kelas_mhs', 20)->nullable(); // e.g. AP, BP, AS, BS
            $table->integer('sistem_kuliah')->default(1); // 1 = Reguler Pagi, 2 = Reguler Sore/Malam, 3 = Hybrid
            $table->integer('jumlah_mahasiswa')->default(20);
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['prodi_id', 'nama_kelas']);
        });

        // Seed existing distinct classes from jadwals table
        if (Schema::hasTable('jadwals')) {
            $existingClasses = DB::table('jadwals')
                ->select('prodi_id', 'nama_kelas', 'id_kelas_mhs', 'sistem_kuliah', 'kapasitas')
                ->whereNotNull('nama_kelas')
                ->where('nama_kelas', '!=', '')
                ->groupBy('prodi_id', 'nama_kelas', 'id_kelas_mhs', 'sistem_kuliah', 'kapasitas')
                ->get();

            $now = now();
            $inserted = [];

            foreach ($existingClasses as $c) {
                $key = "{$c->prodi_id}_{$c->nama_kelas}";
                if (isset($inserted[$key])) {
                    continue;
                }

                // Detect semester from class name (e.g. "TREM 1A" -> 1, "RPL 3A" -> 3)
                $semester = 1;
                if (preg_match('/\b([1-8])\b/', $c->nama_kelas, $m)) {
                    $semester = (int) $m[1];
                } elseif (preg_match('/([1-8])[A-Za-z]/', $c->nama_kelas, $m)) {
                    $semester = (int) $m[1];
                }

                DB::table('kelas_kuliahs')->insert([
                    'prodi_id' => $c->prodi_id,
                    'nama_kelas' => $c->nama_kelas,
                    'semester' => $semester,
                    'id_kelas_mhs' => $c->id_kelas_mhs ?: 'AP',
                    'sistem_kuliah' => $c->sistem_kuliah ?: 1,
                    'jumlah_mahasiswa' => $c->kapasitas ?: 20,
                    'keterangan' => 'Rombel aktif perkuliahan',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $inserted[$key] = true;
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas_kuliahs');
    }
};
