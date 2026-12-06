<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    public const TIPE_KOMENTAR = 'komentar';

    public const TIPE_SUKA = 'suka';

    public const TIPE_PERINGATAN = 'peringatan';

    public const TIPE_BANDING = 'banding';

    public const TIPE_SISTEM = 'sistem';

    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id', 'pelaku_id', 'tipe', 'pesan', 'post_id', 'tindakan_moderasi_id', 'dibaca_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelaku_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(TindakanModerasi::class, 'tindakan_moderasi_id');
    }

    public static function kirim(
        User $penerima,
        string $tipe,
        string $pesan,
        ?int $postId = null,
        ?int $tindakanId = null,
        ?int $pelakuId = null,
    ): self {
        return self::create([
            'user_id' => $penerima->id,
            'pelaku_id' => $pelakuId,
            'tipe' => $tipe,
            'pesan' => $pesan,
            'post_id' => $postId,
            'tindakan_moderasi_id' => $tindakanId,
        ]);
    }
}