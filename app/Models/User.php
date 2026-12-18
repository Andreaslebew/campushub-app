<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'bahasa' => 'id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pengaturan' => 'array',
        ];
    }

    /**
     * Cache foto profil per request agar kartu feed tidak melakukan query berulang.
     *
     * @var array<int, string|null>
     */
    private static array $cacheFotoProfil = [];

    /**
     * Path foto profil (misal /uploads/profil/xxx.jpg) atau null jika belum ada.
     */
    public static function fotoProfilUntuk(?int $id): ?string
    {
        if (! $id) {
            return null;
        }

        if (! array_key_exists($id, self::$cacheFotoProfil)) {
            self::$cacheFotoProfil[$id] = self::query()->whereKey($id)->value('foto_profil');
        }

        return self::$cacheFotoProfil[$id] ?: null;
    }

    public function nilaiPengaturan(string $kunci): bool|string
    {
        return $this->pengaturan[$kunci] ?? self::PENGATURAN_BAWAAN[$kunci];
    }

    /**
     * Jumlah laporan dan banding yang menunggu ditinjau. Selain admin selalu 0.
     */
    public function jumlahPerluTinjau(): int
    {
        if (! $this->isAdmin()) {
            return 0;
        }

        return LaporanPost::where('status', LaporanPost::STATUS_MENUNGGU)->count()
            + LaporanAkun::where('status', LaporanAkun::STATUS_MENUNGGU)->count()
            + TindakanModerasi::where('banding_status', TindakanModerasi::BANDING_MENUNGGU)->count();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Akun yang sedang disuspend atau dihapus (hanya bisa membuka notifikasi dan banding).
     */
    public function tidakAktif(): bool
    {
        return ($this->status_akun ?? 'aktif') !== 'aktif';
    }

    /**
     * Tindakan suspend yang masih berlaku, termasuk yang dijadwalkan untuk dihapus.
     */
    public function tindakanSuspendAktif(): ?TindakanModerasi
    {
        return TindakanModerasi::where('user_id', $this->id)
            ->where('jenis', TindakanModerasi::JENIS_SUSPEND)
            ->where('status', TindakanModerasi::STATUS_BERLAKU)
            ->latest('id')
            ->first();
    }

    public function pesanStatusAkun(): string
    {
        if ($this->status_akun === 'dihapus') {
            return __('app.n_akun_dihapus_admin');
        }

        $tindakan = $this->tindakanSuspendAktif();

        if ($tindakan?->hapus_pada) {
            return __('app.n_akun_suspend_jadwal', ['waktu' => $tindakan->waktuHapus()]);
        }

        return __('app.n_akun_suspend_admin');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function postsDisukai(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_likes')->withTimestamps();
    }

    public function eventDisukai(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_likes')->withTimestamps();
    }

    public function laporanDiterima(): HasManyThrough
    {
        return $this->hasManyThrough(LaporanPost::class, Post::class);
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    /**
     * Notifikasi yang boleh tampil sesuai pilihan pengaturan pengguna.
     */
    public function notifikasiUntukDitampilkan(): Builder
    {
        return Notifikasi::query()
            ->where('user_id', $this->id)
            ->when(
                ! (bool) $this->nilaiPengaturan('notif_balasan'),
                fn (Builder $query) => $query->where('tipe', '!=', Notifikasi::TIPE_KOMENTAR)
            )
            ->when(
                ! (bool) $this->nilaiPengaturan('notif_suka'),
                fn (Builder $query) => $query->where('tipe', '!=', Notifikasi::TIPE_SUKA)
            );
    }

    public function jumlahNotifikasiBelumDibaca(): int
    {
        return (int) $this->notifikasiUntukDitampilkan()->whereNull('dibaca_pada')->count();
    }

    public function scopeDenganJumlahLaporan(Builder $query): Builder
    {
        return $query->withCount([
            'laporanDiterima as laporan_total',
            'laporanDiterima as laporan_ditindak' => fn ($q) => $q->where('laporan_posts.status', LaporanPost::STATUS_DITINDAK),
        ]);
    }
}