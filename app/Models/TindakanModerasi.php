<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class TindakanModerasi extends Model
{
    public const JENIS_POSTINGAN = 'hapus_postingan';

    public const JENIS_SUSPEND = 'suspend';

    /** Jenis lama, tetap dipertahankan agar data yang sudah ada tetap terbaca. */
    public const JENIS_HAPUS_AKUN = 'hapus_akun';

    public const STATUS_BERLAKU = 'berlaku';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_DIHAPUS = 'dihapus';

    public const BANDING_MENUNGGU = 'menunggu';

    public const BANDING_DITERIMA = 'diterima';

    public const BANDING_DITOLAK = 'ditolak';

    protected $table = 'tindakan_moderasi';

    protected $fillable = ['user_id', 'post_id', 'jenis', 'alasan', 'status', 'hapus_pada'];

    protected function casts(): array
    {
        return [
            'banding_pada' => 'datetime',
            'diputuskan_pada' => 'datetime',
            'hapus_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class)->withTrashed();
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(BandingLampiran::class, 'tindakan_moderasi_id');
    }

    /**
     * Banding hanya bisa diajukan saat akun masih disuspend dan belum melewati jadwal penghapusan.
     */
    public function bisaBanding(): bool
    {
        return $this->jenis === self::JENIS_SUSPEND
            && $this->status === self::STATUS_BERLAKU
            && $this->banding_status === null
            && ($this->hapus_pada === null || $this->hapus_pada->isFuture());
    }

    public function labelJenis(): string
    {
        return match ($this->jenis) {
            self::JENIS_POSTINGAN => 'Postingan dihapus',
            self::JENIS_SUSPEND => $this->hapus_pada ? 'Akun disuspend dan dijadwalkan dihapus' : 'Akun disuspend',
            self::JENIS_HAPUS_AKUN => 'Akun dihapus',
        };
    }

    public function labelBanding(): string
    {
        return match ($this->banding_status) {
            self::BANDING_MENUNGGU => 'Banding menunggu tinjauan',
            self::BANDING_DITERIMA => 'Banding diterima',
            self::BANDING_DITOLAK => 'Banding ditolak',
            default => 'Belum dibanding',
        };
    }

    public function waktuHapus(): string
    {
        if (! $this->hapus_pada) {
            return '-';
        }

        return $this->hapus_pada->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB';
    }

    /**
     * Menghapus akun yang jadwal penghapusannya sudah lewat. Dijalankan oleh scheduler.
     */
    public static function eksekusiHapusJatuhTempo(): int
    {
        $jatuhTempo = self::with('user')
            ->where('jenis', self::JENIS_SUSPEND)
            ->where('status', self::STATUS_BERLAKU)
            ->whereNotNull('hapus_pada')
            ->where('hapus_pada', '<=', now())
            ->get();

        foreach ($jatuhTempo as $tindakan) {
            DB::transaction(function () use ($tindakan) {
                $tindakan->user->forceFill(['status_akun' => 'dihapus'])->save();
                $tindakan->forceFill(['status' => self::STATUS_DIHAPUS])->save();

                Notifikasi::kirim(
                    $tindakan->user,
                    Notifikasi::TIPE_SISTEM,
                    'Akunmu telah dihapus sesuai jadwal yang ditentukan admin.',
                    tindakanId: $tindakan->id,
                );
            });
        }

        return $jatuhTempo->count();
    }
}