<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $fillable = ['nip', 'nama', 'clean_nama'];

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function aliases(): HasMany
    {
        return $this->hasMany(DosenAlias::class, 'target_dosen_id');
    }
}
