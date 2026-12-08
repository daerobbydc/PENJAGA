<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MkSynonym extends Model
{
    protected $fillable = ['prodi_id', 'raw_name', 'clean_name', 'target_mk_id'];

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function targetMk(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'target_mk_id');
    }
}
