<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class KomentarPost extends Model
{
    use SoftDeletes;

    protected $table = 'komentar_posts';

    protected $fillable = ['post_id', 'induk_id', 'user_id', 'isi', 'foto', 'video', 'lokasi', 'lokasi_nama', 'diedit_pada'];

    protected function casts(): array
    {
        return [
            'diedit_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        $hapusNotifikasi = function (KomentarPost $komentar): void {
            $idKomentar = $komentar->keturunan()->pluck('id')->push($komentar->id);
            Notifikasi::whereIn('komentar_post_id', $idKomentar)->delete();
        };

        // Jika balasan (atau induknya) dihapus, postingan tidak boleh menunjuk ke jawaban yang sudah hilang
        $lepasJawaban = function (KomentarPost $komentar): void {
            $idKomentar = $komentar->keturunan()->pluck('id')->push($komentar->id);
            Post::withTrashed()->whereIn('jawaban_terbaik_id', $idKomentar)->update(['jawaban_terbaik_id' => null]);
        };

        static::deleting($hapusNotifikasi);
        static::forceDeleting($hapusNotifikasi);
        static::deleting($lepasJawaban);
        static::forceDeleting($lepasJawaban);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu batch komentar utama untuk sebuah postingan, diurutkan dari yang paling lama.
     * Setiap komentar membawa seluruh balasannya (bertingkat) lewat kunci 'balasan'.
     * Kursor berupa id komentar utama terakhir pada batch.
     *
     * @return array{items: array<int, array<string, mixed>>, kursor: ?int}
     */
    public static function halamanUntukPost(int $postId, int $batas, int $setelahId = 0): array
    {
        $daftar = static::with('user')
            ->where('post_id', $postId)
            ->whereNull('induk_id')
            ->where('id', '>', $setelahId)
            ->orderBy('id')
            ->limit($batas + 1)
            ->get();

        $ambil = $daftar->take($batas);

        $turunan = static::with('user')
            ->where('post_id', $postId)
            ->whereNotNull('induk_id')
            ->orderBy('id')
            ->get()
            ->groupBy('induk_id');

        return [
            'items' => $ambil->map(fn (KomentarPost $k) => $k->keArrayDenganBalasan($turunan))->values()->all(),
            'kursor' => $daftar->count() > $batas ? $ambil->last()->id : null,
        ];
    }

    /**
     * Bentuk komentar beserta seluruh balasannya secara rekursif.
     *
     * @param  Collection<int|string, Collection<int, KomentarPost>>  $turunan  balasan dikelompokkan per id induk
     */
    public function keArrayDenganBalasan(Collection $turunan): array
    {
        $data = $this->keArray();
        $data['balasan'] = ($turunan->get($this->id) ?? collect())
            ->map(fn (KomentarPost $anak) => $anak->keArrayDenganBalasan($turunan))
            ->values()
            ->all();

        return $data;
    }

    /**
     * Seluruh balasan di bawah komentar ini, termasuk yang sudah dihapus lunak.
     *
     * @return Collection<int, KomentarPost>
     */
    public function keturunan(): Collection
    {
        $hasil = collect();
        $induk = [$this->id];

        while ($induk) {
            $anak = static::withTrashed()->whereIn('induk_id', $induk)->get();
            $hasil = $hasil->merge($anak);
            $induk = $anak->pluck('id')->all();
        }

        return $hasil;
    }

    /**
     * Bentuk data yang dipakai komponen kartu-komentar.
     *
     * @return array{id: int, penulis: string, isi: string, waktu: string, diedit: bool, milik_saya: bool, foto: ?string, video: ?string, lokasi: ?string, lokasi_nama: ?string}
     */
    public function keArray(): array
    {
        return [
            'id' => $this->id,
            'penulis' => $this->user?->name ?? 'Pengguna',
            'isi' => $this->isi ?? '',
            'waktu' => $this->created_at->diffForHumans(),
            'diedit' => $this->diedit_pada !== null,
            'milik_saya' => Auth::check() && Auth::id() === $this->user_id,
            'foto' => $this->foto,
            'video' => $this->video,
            'lokasi' => $this->lokasi,
            'lokasi_nama' => $this->lokasi_nama,
        ];
    }
}