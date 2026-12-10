<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Notifikasi extends Model
{
    public const TIPE_KOMENTAR = 'komentar';

    public const TIPE_SUKA = 'suka';

    public const TIPE_PERINGATAN = 'peringatan';

    public const TIPE_BANDING = 'banding';

    public const TIPE_SISTEM = 'sistem';

    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id', 'pelaku_id', 'tipe', 'pesan', 'post_id', 'tindakan_moderasi_id', 'komentar_post_id', 'dibaca_pada',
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

    public function komentar(): BelongsTo
    {
        return $this->belongsTo(KomentarPost::class, 'komentar_post_id')->withTrashed();
    }

    public static function kirim(
        User $penerima,
        string $tipe,
        string $pesan,
        ?int $postId = null,
        ?int $tindakanId = null,
        ?int $pelakuId = null,
        ?int $komentarId = null,
    ): self {
        return self::create([
            'user_id' => $penerima->id,
            'pelaku_id' => $pelakuId,
            'tipe' => $tipe,
            'pesan' => $pesan,
            'post_id' => $postId,
            'tindakan_moderasi_id' => $tindakanId,
            'komentar_post_id' => $komentarId,
        ]);
    }

    /**
     * Teks notifikasi balasan. Dipakai saat balasan dibuat, dan saat ditampilkan
     * (lihat pesanTerkini) agar selalu mengikuti isi balasan yang terakhir.
     */
    public static function pesanKomentar(string $namaPelaku, bool $membalasBalasan, ?string $isi): string
    {
        $bagian = $membalasBalasan ? 'membalas balasanmu' : 'membalas postinganmu';

        return $namaPelaku.' '.$bagian.': '.Str::limit(filled($isi) ? $isi : 'mengirim lampiran', 80);
    }

    /**
     * Pesan sesuai isi balasan saat ini. Notifikasi balasan yang dihapus sudah ikut dihapus
     * (lihat KomentarPost::booted), jadi di sini cukup memakai isi terbaru.
     */
    public function pesanTerkini(): string
    {
        if (! $this->komentar) {
            return $this->pesan;
        }

        return self::pesanKomentar(
            $this->pelaku?->name ?? 'Seseorang',
            $this->komentar->induk_id !== null,
            $this->komentar->isi,
        );
    }
}