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

    protected $fillable = [
        'user_id', 'penulis', 'kampus', 'kota', 'prodi', 'scope', 'konten',
        'foto', 'video', 'lokasi', 'lokasi_nama', 'suka', 'komentar',
    ];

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