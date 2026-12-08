<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'penulis', 'penyelenggara', 'kampus', 'kota', 'kategori', 'scope', 'judul',
        'tanggal', 'tanggal_selesai', 'waktu', 'lokasi', 'lokasi_url', 'biaya', 'deskripsi',
        'foto', 'video', 'status', 'suka', 'komentar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function komentarEvent(): HasMany
    {
        return $this->hasMany(KomentarEvent::class);
    }

    public function peminat(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_likes')->withTimestamps();
    }
}
