<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Notifikasi extends Model
{
    public const TIPE_KOMENTAR = 'komentar';

    public const TIPE_SUKA = 'suka';

    public const TIPE_PERINGATAN = 'peringatan';

    public const TIPE_BANDING = 'banding';

    public const TIPE_SISTEM = 'sistem';

    public const TIPE_JAWABAN = 'jawaban';

    public const TIPE_IKUTI = 'ikuti';

    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id', 'pelaku_id', 'tipe', 'pesan', 'post_id', 'tindakan_moderasi_id', 'komentar_post_id', 'dibaca_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelaku_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(TindakanModerasi::class, 'tindakan_moderasi_id');
    }

    public function komentar(): BelongsTo
    {
        return $this->belongsTo(KomentarPost::class, 'komentar_post_id')->withTrashed();
    }

    public static function kirim(
        User $penerima,
        string $tipe,
        string $pesan,
        ?int $postId = null,
        ?int $tindakanId = null,
        ?int $pelakuId = null,
        ?int $komentarId = null,
    ): self {
        return self::create([
            'user_id' => $penerima->id,
            'pelaku_id' => $pelakuId,
            'tipe' => $tipe,
            'pesan' => $pesan,
            'post_id' => $postId,
            'tindakan_moderasi_id' => $tindakanId,
            'komentar_post_id' => $komentarId,
        ]);
    }

    public static function pesanIkuti(string $namaPelaku): string
    {
        return $namaPelaku.' mulai mengikutimu.';
    }

    public static function pesanJawabanTerbantu(string $namaPelaku): string
    {
        return $namaPelaku.' menandai balasanmu sebagai jawaban terbantu.';
    }

    /**
     * Teks notifikasi balasan. Dipakai saat balasan dibuat, dan saat ditampilkan
     * (lihat pesanTerkini) agar selalu mengikuti isi balasan yang terakhir.
     */
    public static function pesanKomentar(string $namaPelaku, bool $membalasBalasan, ?string $isi): string
    {
        $bagian = $membalasBalasan ? 'membalas balasanmu' : 'membalas postinganmu';

        return $namaPelaku.' '.$bagian.': '.Str::limit(filled($isi) ? $isi : 'mengirim lampiran', 80);
    }

    /**
     * Pesan sesuai isi balasan saat ini. Notifikasi balasan yang dihapus sudah ikut dihapus
     * (lihat KomentarPost::booted), jadi di sini cukup memakai isi terbaru.
     */
    public function pesanTerkini(): string
    {
        if ($this->tipe !== self::TIPE_KOMENTAR || ! $this->komentar) {
            return self::terjemahkanPesan($this->pesan);
        }

        return self::terjemahkanPesan(self::pesanKomentar(
            $this->pelaku?->name ?? 'Seseorang',
            $this->komentar->induk_id !== null,
            $this->komentar->isi,
        ));
    }

    /**
     * Menerjemahkan teks notifikasi sistem yang tersimpan dalam Bahasa Indonesia
     * sesuai bahasa aktif pengguna. Teks yang tidak dikenali dikembalikan apa adanya.
     */
    public static function terjemahkanPesan(string $pesan): string
    {
        $tetap = [
            'Akunmu telah dihapus sesuai jadwal yang ditentukan admin.' => 'n_akun_dihapus_jadwal',
            'Akunmu telah diaktifkan kembali oleh admin.' => 'n_akun_aktif_kembali',
            'Akunmu telah dihapus oleh admin.' => 'n_akun_dihapus_admin',
            'Akunmu disuspend oleh admin.' => 'n_akun_suspend_admin',
            'Bandinganmu ditolak. Tindakan tetap berlaku.' => 'n_banding_ditolak',
        ];

        if (isset($tetap[$pesan])) {
            return __('app.'.$tetap[$pesan]);
        }

        if (preg_match('/^(.+) menyukai postinganmu\.$/us', $pesan, $cocok)) {
            return __('app.n_suka', ['nama' => self::namaTerjemahan($cocok[1])]);
        }

        if (preg_match('/^(.+) menandai balasanmu sebagai jawaban terbantu\.$/us', $pesan, $cocok)) {
            return __('app.n_jawaban_terbantu', ['nama' => self::namaTerjemahan($cocok[1])]);
        }

        if (preg_match('/^(.+) mulai mengikutimu\.$/us', $pesan, $cocok)) {
            return __('app.n_ikuti', ['nama' => self::namaTerjemahan($cocok[1])]);
        }

        if (preg_match('/^(.+) (membalas balasanmu|membalas postinganmu): (.*)$/us', $pesan, $cocok)) {
            return __('app.n_balas', [
                'nama' => self::namaTerjemahan($cocok[1]),
                'bagian' => __($cocok[2] === 'membalas balasanmu' ? 'app.n_bagian_balasanmu' : 'app.n_bagian_postinganmu'),
                'isi' => $cocok[3] === 'mengirim lampiran' ? __('app.n_lampiran') : $cocok[3],
            ]);
        }

        if (preg_match('/^Postinganmu dihapus oleh admin\. Alasan: (.*)$/us', $pesan, $cocok)) {
            return __('app.n_postingan_dihapus', ['alasan' => $cocok[1]]);
        }

        if (preg_match('/^Balasanmu dihapus oleh admin\. Alasan: (.*)$/us', $pesan, $cocok)) {
            return __('app.n_balasan_dihapus', ['alasan' => $cocok[1]]);
        }

        if (preg_match('/^Akunmu telah disuspend oleh admin\. Alasan: (.*) Akun akan dihapus pada (.*)\. Kamu bisa mengajukan banding sebelum waktu tersebut\.$/us', $pesan, $cocok)) {
            return __('app.n_suspend_jadwal', ['alasan' => $cocok[1], 'waktu' => $cocok[2]]);
        }

        if (preg_match('/^Akunmu telah disuspend oleh admin\. Alasan: (.*) Kamu bisa mengajukan banding\.$/us', $pesan, $cocok)) {
            return __('app.n_suspend', ['alasan' => $cocok[1]]);
        }

        if (preg_match('/^Bandinganmu diterima\. (Postinganmu|Balasanmu|Akunmu) dipulihkan\.$/u', $pesan, $cocok)) {
            $tujuan = match ($cocok[1]) {
                'Postinganmu' => 'app.n_tujuan_postingan',
                'Balasanmu' => 'app.n_tujuan_balasan',
                default => 'app.n_tujuan_akun',
            };

            return __('app.n_banding_diterima', ['tujuan' => __($tujuan)]);
        }

        return $pesan;
    }

    private static function namaTerjemahan(string $nama): string
    {
        return $nama === 'Seseorang' ? __('app.c_seseorang') : $nama;
    }
}