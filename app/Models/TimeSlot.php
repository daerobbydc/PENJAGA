<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = [
        'nama',
        'jam_mulai',
        'jam_selesai',
        'urutan',
        'is_active',
        'keterangan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Get calculated duration in minutes
     */
    public function getDurasiMenitAttribute(): int
    {
        try {
            $start = Carbon::createFromFormat('H:i', $this->jam_mulai);
            $end = Carbon::createFromFormat('H:i', $this->jam_selesai);

            return max(0, $start->diffInMinutes($end));
        } catch (\Exception $e) {
            return 0;
        }
    }

    protected $appends = ['durasi_menit'];
}
