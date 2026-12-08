<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MataKuliah extends Model
{
    protected $fillable = [
        'prodi_id',
        'kode_mk',
        'nama_mk',
        'clean_nama',
        'sks_teori',
        'sks_prak',
        'sks_total',
        'semester',
        'kurikulum',
    ];

    protected static function booted(): void
    {
        static::saving(function (MataKuliah $mk) {
            if (empty($mk->clean_nama) && ! empty($mk->nama_mk)) {
                $mk->clean_nama = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $mk->nama_mk));
            }
        });
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function synonyms(): HasMany
    {
        return $this->hasMany(MkSynonym::class, 'target_mk_id');
    }

    public function rps(): HasOne
    {
        return $this->hasOne(Rps::class);
    }
}
