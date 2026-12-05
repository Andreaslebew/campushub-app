<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password', 'nim', 'prodi', 'kota', 'kampus'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nilai bawaan setiap pengaturan akun.
     *
     * @var array<string, bool|string>
     */
    public const PENGATURAN_BAWAAN = [
        'notif_suka' => true,
        'notif_balasan' => true,
        'tema' => 'sistem',
        'tampilkan_detail_profil' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pengaturan' => 'array',
        ];
    }

    public function nilaiPengaturan(string $kunci): bool|string
    {
        return $this->pengaturan[$kunci] ?? self::PENGATURAN_BAWAAN[$kunci];
    }

    /**
     * Menyaring daftar notifikasi sesuai pilihan jenis notifikasi pengguna.
     *
     * @param  array<int, array{tipe: string}>  $daftar
     * @return array<int, array{tipe: string}>
     */
    public function notifikasiTerfilter(array $daftar): array
    {
        return array_values(array_filter($daftar, fn (array $notif) => match ($notif['tipe']) {
            'suka' => (bool) $this->nilaiPengaturan('notif_suka'),
            'balasan' => (bool) $this->nilaiPengaturan('notif_balasan'),
            default => true,
        }));
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function postsDisukai(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_likes')->withTimestamps();
    }
}