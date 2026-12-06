<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomentarPost extends Model
{
    protected $table = 'komentar_posts';

    protected $fillable = ['post_id', 'user_id', 'isi', 'foto', 'video', 'lokasi', 'lokasi_nama'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Bentuk data yang dipakai komponen kartu-komentar.
     *
     * @return array{penulis: string, isi: string, waktu: string, foto: ?string, video: ?string, lokasi: ?string, lokasi_nama: ?string}
     */
    public function keArray(): array
    {
        return [
            'penulis' => $this->user?->name ?? 'Pengguna',
            'isi' => $this->isi ?? '',
            'waktu' => $this->created_at->diffForHumans(),
            'foto' => $this->foto,
            'video' => $this->video,
            'lokasi' => $this->lokasi,
            'lokasi_nama' => $this->lokasi_nama,
        ];
    }
}