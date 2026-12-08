<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class KomentarPost extends Model
{
    use SoftDeletes;

    protected $table = 'komentar_posts';

    protected $fillable = ['post_id', 'user_id', 'isi', 'foto', 'video', 'lokasi', 'lokasi_nama', 'diedit_pada'];

    protected function casts(): array
    {
        return [
            'diedit_pada' => 'datetime',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu batch balasan untuk sebuah postingan, diurutkan dari yang paling lama.
     * Kursor berupa id balasan terakhir pada batch, sehingga pengambilan selanjutnya
     * tidak perlu melewati balasan yang sudah tampil.
     *
     * @return array{items: array<int, array<string, mixed>>, kursor: ?int}
     */
    public static function halamanUntukPost(int $postId, int $batas, int $setelahId = 0): array
    {
        $daftar = static::with('user')
            ->where('post_id', $postId)
            ->where('id', '>', $setelahId)
            ->orderBy('id')
            ->limit($batas + 1)
            ->get();

        $ambil = $daftar->take($batas);

        return [
            'items' => $ambil->map(fn (KomentarPost $k) => $k->keArray())->values()->all(),
            'kursor' => $daftar->count() > $batas ? $ambil->last()->id : null,
        ];
    }

    /**
     * Bentuk data yang dipakai komponen kartu-komentar.
     *
     * @return array{id: int, penulis: string, isi: string, waktu: string, diedit: bool, milik_saya: bool, foto: ?string, video: ?string, lokasi: ?string, lokasi_nama: ?string}
     */
    public function keArray(): array
    {
        return [
            'id' => $this->id,
            'penulis' => $this->user?->name ?? 'Pengguna',
            'isi' => $this->isi ?? '',
            'waktu' => $this->created_at->diffForHumans(),
            'diedit' => $this->diedit_pada !== null,
            'milik_saya' => Auth::check() && Auth::id() === $this->user_id,
            'foto' => $this->foto,
            'video' => $this->video,
            'lokasi' => $this->lokasi,
            'lokasi_nama' => $this->lokasi_nama,
        ];
    }
}