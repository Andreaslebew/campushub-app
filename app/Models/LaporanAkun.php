<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanAkun extends Model
{
    public const ALASAN = ['Spam', 'Ujaran kebencian', 'Profil tidak pantas', 'Penipuan', 'Akun palsu', 'Lainnya'];

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIABAIKAN = 'diabaikan';

    public const STATUS_DITINDAK = 'ditindak';

    public const STATUS = [self::STATUS_MENUNGGU, self::STATUS_DIABAIKAN, self::STATUS_DITINDAK];

    protected $fillable = ['terlapor_id', 'pelapor_id', 'alasan', 'keterangan', 'status'];

    public function terlapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'terlapor_id');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }
}
