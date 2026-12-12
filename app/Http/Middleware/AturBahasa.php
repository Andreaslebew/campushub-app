<?php

namespace App\Http\Middleware;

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
     * Menerapkan bahasa dari pengaturan pengguna. Tamu memakai Bahasa Indonesia.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bahasa = $request->user()?->nilaiPengaturan('bahasa');

        if (! in_array($bahasa, self::BAHASA_DIDUKUNG, true)) {
            $bahasa = 'id';
        }

        app()->setLocale($bahasa);

        return $next($request);
    }
}
