<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kampus extends Model
{
    protected $table = 'kampus';

    protected $fillable = ['kota_id', 'nama'];

    public function kota(): BelongsTo
    {
        return $this->belongsTo(Kota::class);
    }
}