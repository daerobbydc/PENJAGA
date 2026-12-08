<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $fillable = [
        'prodi_id',
        'mata_kuliah_id',
        'dosen_id',
        'ruangan_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'nama_kelas',
        'id_kelas_mhs',
        'sebaran_kelas',
        'sistem_kuliah',
        'kapasitas',
        'kurikulum',
        'raw_mk',
        'raw_dosen',
        'raw_ruang',
        'raw_waktu',
        'is_complete',
        'has_conflict',
        'conflict_reasons',
        'is_joint_class',
        'joint_class_info',
    ];

    protected $casts = [
        'is_complete' => 'boolean',
        'has_conflict' => 'boolean',
        'conflict_reasons' => 'array',
        'is_joint_class' => 'boolean',
        'joint_class_info' => 'array',
        'hari' => 'integer',
        'sistem_kuliah' => 'integer',
        'kapasitas' => 'integer',
    ];

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }
}
