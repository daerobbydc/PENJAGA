<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $fillable = ['kode_siakad', 'nama', 'kapasitas'];

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
