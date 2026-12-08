<?php

namespace Database\Seeders\Support;

use Carbon\Carbon;
use Illuminate\Support\Arr;

/**
 * Membuat utas komentar bertingkat untuk postingan maupun event. Penyimpanan dilakukan oleh
 * pemanggil lewat callback, sehingga logika ini tidak terikat pada satu model.
 */
trait BuatKomentarBertingkat
{
    /**
     * @param  callable(array<string, mixed>): int  $simpan  menyimpan satu komentar dan mengembalikan id-nya
     * @param  array<int, int>  $idPengguna
     * @return int  jumlah seluruh komentar yang dibuat, termasuk balasan
     */
    private function buatUtasKomentar(callable $simpan, array $idPengguna, Carbon $waktuInduk, int $jumlahUtama): int
    {
        $total = 0;

        for ($i = 0; $i < $jumlahUtama; $i++) {
            $total += $this->buatKomentar($simpan, $idPengguna, null, $this->waktuSetelah($waktuInduk, 5, 60 * 24 * 10), 0);
        }

        return $total;
    }

    private function buatKomentar(callable $simpan, array $idPengguna, ?int $indukId, Carbon $waktu, int $kedalaman): int
    {
        $id = $simpan([
            'induk_id' => $indukId,
            'user_id' => Arr::random($idPengguna),
            'isi' => BankKonten::komentar($indukId !== null),
            'waktu' => $waktu,
        ]);

        $total = 1;
        $jumlahBalasan = BankKonten::jumlahBalasan($kedalaman);

        for ($i = 0; $i < $jumlahBalasan; $i++) {
            $total += $this->buatKomentar(
                $simpan,
                $idPengguna,
                $id,
                $this->waktuSetelah($waktu, 3, 60 * 48),
                $kedalaman + 1,
            );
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
