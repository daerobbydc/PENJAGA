<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeAkademik extends Model
{
    use HasFactory;

    protected $table = 'periode_akademiks';

    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
        'is_locked',
        'keterangan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_locked' => 'boolean',
        'tanggal_mulai' => 'date:Y-m-d',
        'tanggal_selesai' => 'date:Y-m-d',
    ];

    /**
     * Scope to retrieve the active academic period.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
