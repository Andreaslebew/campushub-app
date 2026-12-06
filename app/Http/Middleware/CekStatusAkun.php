<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekStatusAkun
{
    /**
     * Rute yang tetap bisa dibuka saat akun disuspend atau dihapus, supaya pengguna bisa membaca notifikasi dan membanding.
     */
    private const RUTE_TERBATAS = ['notifikasi', 'notifikasi.*', 'banding.*', 'logout'];

    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user || $user->isAdmin() || ! $user->tidakAktif()) {
            return $next($request);
        }

        if ($request->routeIs(self::RUTE_TERBATAS)) {
            return $next($request);
        }

        $pesan = $user->pesanStatusAkun().' Alasan: '.$user->alasan_tindakan;

        return redirect()->route('notifikasi')->with('gagal', $pesan);
    }
}