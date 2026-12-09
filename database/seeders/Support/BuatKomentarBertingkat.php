<?php

namespace Database\Seeders\Support;

use Carbon\Carbon;
use Illuminate\Support\Arr;

/**
 * Menyimpan utas komentar bertingkat untuk postingan maupun event. Penyimpanan dilakukan oleh
 * pemanggil lewat callback, sehingga logika ini tidak terikat pada satu model.
 */
trait BuatKomentarBertingkat
{
    /**
     * @param  callable(array<string, mixed>): int  $simpan  menyimpan satu komentar dan mengembalikan id-nya
     * @param  array<int, int>  $idPengguna
     * @param  array<int, array{isi: string, balasan: array}>  $struktur
     * @return int  jumlah seluruh komentar yang disimpan, termasuk balasan
     */
    private function simpanUtas(callable $simpan, array $idPengguna, Carbon $waktuInduk, array $struktur, ?int $indukId = null): int
    {
        $total = 0;

        foreach ($struktur as $node) {
            $waktu = $indukId === null
                ? $this->waktuSetelah($waktuInduk, 5, 60 * 24 * 10)
                : $this->waktuSetelah($waktuInduk, 3, 60 * 48);

            $id = $simpan([
                'induk_id' => $indukId,
                'user_id' => Arr::random($idPengguna),
                'isi' => $node['isi'],
                'waktu' => $waktu,
            ]);

            $total++;
            $total += $this->simpanUtas($simpan, $idPengguna, $waktu, $node['balasan'] ?? [], $id);
        }

        return $total;
    }

    /** Waktu acak setelah $dari, tetapi tidak pernah melewati waktu sekarang. */
    private function waktuSetelah(Carbon $dari, int $menitMin, int $menitMaks): Carbon
    {
        $hasil = $dari->copy()->addMinutes(random_int($menitMin, $menitMaks));
        $sekarang = now();

        return $hasil->greaterThan($sekarang) ? $sekarang->copy() : $hasil;
    }
}
