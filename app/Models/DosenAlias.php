<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DosenAlias extends Model
{
    protected $fillable = ['alias_name', 'clean_alias', 'target_dosen_id'];

    public function targetDosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'target_dosen_id');
    }
}
