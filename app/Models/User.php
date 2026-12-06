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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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
            'tindakan_pada' => 'datetime',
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

    public function laporanDiterima(): HasManyThrough
    {
        return $this->hasManyThrough(LaporanPost::class, Post::class);
    }

    public function scopeDenganJumlahLaporan(Builder $query): Builder
    {
        return $query->withCount([
            'laporanDiterima as laporan_total',
            'laporanDiterima as laporan_ditindak' => fn ($q) => $q->where('laporan_posts.status', LaporanPost::STATUS_DITINDAK),
        ]);
    }

    public function tindakanJatuhTempo(): bool
    {
        return $this->tindakan_dijadwalkan !== null
            && $this->tindakan_pada !== null
            && $this->tindakan_pada->isPast();
    }

    public function jalankanTindakan(): void
    {
        if ($this->tindakan_dijadwalkan === 'hapus') {
            $this->delete();

            return;
        }

        if ($this->tindakan_dijadwalkan === 'suspend') {
            $this->forceFill([
                'status_akun' => 'suspend',
                'tindakan_dijadwalkan' => null,
                'tindakan_pada' => null,
            ])->save();
        }
    }

    public function labelTindakan(): string
    {
        return $this->tindakan_dijadwalkan === 'hapus' ? 'dihapus' : 'disuspend';
    }

    public function waktuTindakan(): string
    {
        if (! $this->tindakan_pada) {
            return '-';
        }

        return $this->tindakan_pada->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB';
    }

    public function teksPeringatan(): ?string
    {
        if (! $this->tindakan_dijadwalkan || ! $this->tindakan_pada) {
            return null;
        }

        return "Peringatan dari admin: akunmu akan {$this->labelTindakan()} pada {$this->waktuTindakan()}. Alasan: {$this->alasan_tindakan}";
    }
}