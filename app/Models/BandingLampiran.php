<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BandingLampiran extends Model
{
    protected $table = 'banding_lampiran';

    protected $fillable = ['tindakan_moderasi_id', 'nama_asli', 'path', 'ukuran'];

    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(TindakanModerasi::class, 'tindakan_moderasi_id');
    }
}