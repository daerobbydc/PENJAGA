<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rps extends Model
{
    protected $table = 'rps';

    protected $fillable = [
        'mata_kuliah_id',
        'kurikulum',
        'kode_mk',
        'nama_mk',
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
        'tanggal_penyusunan',
        'deskripsi_ind',
        'deskripsi_eng',
        'tujuan_mk',
        'materi_pembelajaran',
        'pustaka_utama',
        'pustaka_pendukung',
        'media_software',
        'media_hardware',
        'rencana_evaluasi',
    ];

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(RpsMeeting::class)->orderBy('pertemuan_ke');
    }
}
