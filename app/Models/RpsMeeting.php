<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RpsMeeting extends Model
{
    protected $fillable = [
        'rps_id',
        'pertemuan_ke',
        'cpmk',
        'sub_cpmk',
        'id_jenis',
        'materi_ind',
        'materi_en',
        'indikator',
        'bentuk_kriteria',
        'metode_luring',
        'metode_daring',
        'bobot',
    ];

    protected $casts = [
        'pertemuan_ke' => 'integer',
        'bobot' => 'float',
    ];

    public function rps(): BelongsTo
    {
        return $this->belongsTo(Rps::class);
    }
}
