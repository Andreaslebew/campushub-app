<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AturBahasa
{
    /**
     * Bahasa yang didukung aplikasi.
     */
    public const BAHASA_DIDUKUNG = ['id', 'en'];

    /**
     * Bahasa cadangan jika browser tidak meminta bahasa yang didukung.
     */
    public const BAHASA_CADANGAN = 'id';

    /**
     * Menerapkan bahasa pilihan pengguna. Jika pengguna memilih "otomatis" atau belum login,
     * bahasa mengikuti pengaturan browser (header Accept-Language).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $pilihan = $request->user()?->nilaiPengaturan('bahasa');

        $bahasa = in_array($pilihan, self::BAHASA_DIDUKUNG, true)
            ? $pilihan
            : self::dariBrowser($request->header('Accept-Language'));

        app()->setLocale($bahasa);
        Carbon::setLocale($bahasa);

        return $next($request);
    }

    /**
     * Memilih bahasa yang didukung dari header Accept-Language, sesuai urutan prioritas (q) browser.
     * Contoh: "en-US,en;q=0.9,id;q=0.8" menghasilkan "en". Tanpa kecocokan, dipakai bahasa cadangan.
     */
    public static function dariBrowser(?string $header): string
    {
        if (! filled($header)) {
            return self::BAHASA_CADANGAN;
        }

        $daftar = [];
        foreach (explode(',', $header) as $urutan => $bagian) {
            $bagian = trim($bagian);
            if ($bagian === '') {
                continue;
            }

            [$tag, $parameter] = array_pad(explode(';', $bagian, 2), 2, '');
            $kualitas = 1.0;
            if (preg_match('/q=([0-9.]+)/', $parameter, $cocok)) {
                $kualitas = (float) $cocok[1];
            }

            $daftar[] = ['bahasa' => strtolower(explode('-', trim($tag))[0]), 'q' => $kualitas, 'urutan' => $urutan];
        }

        usort($daftar, fn (array $a, array $b) => [$b['q'], $a['urutan']] <=> [$a['q'], $b['urutan']]);

        foreach ($daftar as $item) {
            if (in_array($item['bahasa'], self::BAHASA_DIDUKUNG, true)) {
                return $item['bahasa'];
            }
        }

        return self::BAHASA_CADANGAN;
    }
}
