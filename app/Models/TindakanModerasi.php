<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakanModerasi extends Model
{
    public const JENIS_POSTINGAN = 'hapus_postingan';

    public const JENIS_SUSPEND = 'suspend';

    public const JENIS_HAPUS_AKUN = 'hapus_akun';

    public const STATUS_BERLAKU = 'berlaku';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const BANDING_MENUNGGU = 'menunggu';

    public const BANDING_DITERIMA = 'diterima';

    public const BANDING_DITOLAK = 'ditolak';

    protected $table = 'tindakan_moderasi';

    protected $fillable = ['user_id', 'post_id', 'jenis', 'alasan', 'status'];

    protected function casts(): array
    {
        return [
            'banding_pada' => 'datetime',
            'diputuskan_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class)->withTrashed();
    }

    public function bisaBanding(): bool
    {
        return $this->status === self::STATUS_BERLAKU && $this->banding_status === null;
    }

    public function labelJenis(): string
    {
        return match ($this->jenis) {
            self::JENIS_POSTINGAN => 'Postingan dihapus',
            self::JENIS_SUSPEND => 'Akun disuspend',
            self::JENIS_HAPUS_AKUN => 'Akun dihapus',
        };
    }

    public function labelBanding(): string
    {
        return match ($this->banding_status) {
            self::BANDING_MENUNGGU => 'Banding menunggu tinjauan',
            self::BANDING_DITERIMA => 'Banding diterima',
            self::BANDING_DITOLAK => 'Banding ditolak',
            default => 'Belum dibanding',
        };
    }
}