<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekStatusAkun
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user || $user->isAdmin()) {
            return $next($request);
        }

        if ($user->tindakanJatuhTempo()) {
            $user->jalankanTindakan();
        }

        if ($user->exists && $user->status_akun !== 'suspend') {
            return $next($request);
        }

        $pesan = ($user->exists
            ? 'Akunmu disuspend oleh admin.'
            : 'Akunmu telah dihapus oleh admin.').' Alasan: '.$user->alasan_tindakan;

        if ($user->exists) {
            Auth::guard('web')->logout();
        } else {
            /** @var \Illuminate\Auth\SessionGuard $guard */
            $guard = Auth::guard('web');
            $guard->forgetUser();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['email' => $pesan]);
    }
}