<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasKuliah extends Model
{
    protected $fillable = [
        'prodi_id',
        'nama_kelas',
        'semester',
        'id_kelas_mhs',
        'sistem_kuliah',
        'jumlah_mahasiswa',
        'keterangan',
    ];

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    /**
     * Jadwal yang menggunakan nama kelas ini pada prodi terkait
     */
    public function jadwals(): HasMany
    {
        $relation = $this->hasMany(Jadwal::class, 'nama_kelas', 'nama_kelas');
        if ($this->exists && $this->prodi_id) {
            $relation->where('jadwals.prodi_id', $this->prodi_id);
        }

        return $relation;
    }
}
