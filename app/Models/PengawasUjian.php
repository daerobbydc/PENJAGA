<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengawasUjian extends Model
{
    protected $fillable = [
        'periode_id',
        'jadwal_id',
        'jenis_ujian',
        'tanggal_ujian',
        'jumlah_peserta',
        'pengawas_1_dosen_id',
        'pengawas_1_nama',
        'pengawas_1_status',
        'pengawas_2_dosen_id',
        'pengawas_2_nama',
        'pengawas_2_status',
        'catatan',
        'recorded_by',
    ];

    protected $casts = [
        'tanggal_ujian' => 'date:Y-m-d',
        'jumlah_peserta' => 'integer',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodeAkademik::class, 'periode_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function pengawas1Dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'pengawas_1_dosen_id');
    }

    public function pengawas2Dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'pengawas_2_dosen_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
