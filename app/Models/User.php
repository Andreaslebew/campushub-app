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
        'bahasa' => 'otomatis',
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

    /**
     * Pengguna yang diikuti oleh pengguna ini.
     */
    public function mengikuti(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ikuti_pengguna', 'pengikut_id', 'diikuti_id')->withTimestamps();
    }

    /**
     * Pengguna yang mengikuti pengguna ini.
     */
    public function pengikut(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ikuti_pengguna', 'diikuti_id', 'pengikut_id')->withTimestamps();
    }

    /**
     * Postingan yang disimpan pengguna sebagai penanda pribadi.
     */
    public function postsDisimpan(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_simpan')->withTimestamps();
    }

    /**
     * Lencana keahlian pengguna per topik.
     *
     * @return array<int, array{topik: string, jumlah: int}>
     */
    public function lencanaTopik(): array
    {
        return self::lencanaTopikUntukBanyak([$this->id])[$this->id] ?? [];
    }

    /**
     * Lencana "Ahli" per topik untuk banyak pengguna sekaligus. Lencana diberikan saat jumlah jawaban
     * yang ditandai terbantu di satu topik mencapai ambang di config/akademik.php. Dihitung langsung
     * dari data, jadi tidak perlu disimpan dan tidak bisa tertinggal dari kondisi sebenarnya.
     *
     * @param  array<int, int|null>  $idPengguna
     * @return array<int, array<int, array{topik: string, jumlah: int}>>
     */
    public static function lencanaTopikUntukBanyak(array $idPengguna): array
    {
        $idPengguna = array_values(array_unique(array_filter($idPengguna)));

        if ($idPengguna === []) {
            return [];
        }

        $ambang = (int) config('akademik.ambang_lencana_ahli', 3);
        $topikDikenal = config('akademik.topik', []);

        $baris = Post::query()
            ->join('komentar_posts', 'komentar_posts.id', '=', 'posts.jawaban_terbaik_id')
            ->whereIn('komentar_posts.user_id', $idPengguna)
            ->whereNull('komentar_posts.deleted_at')
            ->whereNotNull('posts.topik')
            ->groupBy('komentar_posts.user_id', 'posts.topik')
            ->selectRaw('komentar_posts.user_id as user_id, posts.topik as topik, count(*) as jumlah')
            ->get();

        $lencana = [];

        foreach ($baris as $item) {
            $jumlah = (int) $item->jumlah;

            if ($jumlah < $ambang || ! in_array($item->topik, $topikDikenal, true)) {
                continue;
            }

            $lencana[(int) $item->user_id][] = ['topik' => $item->topik, 'jumlah' => $jumlah];
        }

        foreach ($lencana as $idUser => $daftar) {
            usort($daftar, fn (array $a, array $b) => $b['jumlah'] <=> $a['jumlah']);
            $lencana[$idUser] = $daftar;
        }

        return $lencana;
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