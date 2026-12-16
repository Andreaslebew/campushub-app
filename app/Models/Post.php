<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    public const JENIS_DISKUSI = 'diskusi';

    public const JENIS_PERTANYAAN = 'pertanyaan';

    protected $fillable = [
        'user_id', 'penulis', 'kampus', 'kota', 'prodi', 'scope', 'jenis', 'topik', 'konten',
        'foto', 'video', 'lokasi', 'lokasi_nama', 'suka', 'komentar',
    ];

    public function adalahPertanyaan(): bool
    {
        return $this->jenis === self::JENIS_PERTANYAAN;
    }

    /**
     * Balasan yang ditandai penanya sebagai jawaban paling membantu.
     */
    public function jawabanTerbaik(): BelongsTo
    {
        return $this->belongsTo(KomentarPost::class, 'jawaban_terbaik_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(LaporanPost::class);
    }

    public function komentarPost(): HasMany
    {
        return $this->hasMany(KomentarPost::class);
    }

    public function tindakan(): HasMany
    {
        return $this->hasMany(TindakanModerasi::class);
    }
}