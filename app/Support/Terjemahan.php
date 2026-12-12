<?php

namespace App\Support;

use Illuminate\Support\Str;

class Terjemahan
{
    /**
     * Label kategori event sesuai bahasa aktif. Nilai asli tetap disimpan apa adanya.
     */
    public static function kategori(string $kategori): string
    {
        return self::terjemahkan('kategori_', $kategori);
    }

    /**
     * Label alasan laporan sesuai bahasa aktif. Nilai asli tetap disimpan apa adanya.
     */
    public static function alasanLaporan(string $alasan): string
    {
        return self::terjemahkan('alasan_', $alasan);
    }

    private static function terjemahkan(string $awalan, string $nilai): string
    {
        $kunci = 'app.'.$awalan.Str::slug($nilai, '_');

        return __($kunci) === $kunci ? $nilai : __($kunci);
    }
}
