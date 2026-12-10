<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

abstract class Controller
{
    /** Jumlah item per batch infinite scroll. */
    protected const BATAS_FEED = 20;

    /**
     * Halaman feed penuh untuk muatan pertama, atau potongan batch berikutnya untuk infinite scroll.
     */
    protected function responFeed(Request $request, ?string $scope = null): Response|View
    {
        $halaman = DummyData::feedHalaman(
            $request,
            $scope,
            self::BATAS_FEED,
            $request->header('X-Feed-Kursor'),
        );

        if ($request->ajax()) {
            $respon = response()
                ->view('komponen.daftar-feed', ['feed' => $halaman['items']])
                ->header('X-Feed-Habis', $halaman['kursor'] === null ? '1' : '0');

            if ($halaman['kursor'] !== null) {
                $respon->header('X-Feed-Kursor', $halaman['kursor']);
            }

            return $respon;
        }

        return view('home', [
            'feed' => $halaman['items'],
            'kursor' => $halaman['kursor'],
            'daftarProdi' => DummyData::daftarProdi(),
        ]);
    }

    /**
     * Simpan halaman internal terakhir sebagai tujuan pengalihan setelah autentikasi jika belum ada.
     */
    protected function simpanTujuanSebelumAuth(Request $request): void
    {
        if ($request->session()->has('url.intended')) {
            return;
        }

        $referer = $request->headers->get('referer');

        if (! is_string($referer) || $referer === '' || str_starts_with($referer, '//')) {
            return;
        }

        $komponen = parse_url($referer);

        if (! is_array($komponen)) {
            return;
        }

        if (! str_starts_with($referer, '/')) {
            $skema = $komponen['scheme'] ?? '';
            $host = $komponen['host'] ?? '';

            if (! in_array($skema, ['http', 'https'], true) || $host !== $request->getHost()) {
                return;
            }

            if (isset($komponen['port']) && (int) $komponen['port'] !== (int) $request->getPort()) {
                return;
            }
        }

        $jalur = '/'.ltrim($komponen['path'] ?? '/', '/');

        if ($this->apakahJalurAutentikasi($jalur)) {
            return;
        }

        $tujuan = isset($komponen['query']) ? $jalur.'?'.$komponen['query'] : $jalur;

        $request->session()->put('url.intended', $tujuan);
    }

    /**
     * Periksa apakah jalur termasuk rute autentikasi yang tidak boleh menjadi tujuan pengalihan.
     */
    private function apakahJalurAutentikasi(string $jalur): bool
    {
        if (in_array($jalur, ['/login', '/register', '/forgot-password', '/confirm-password', '/logout'], true)) {
            return true;
        }

        return str_starts_with($jalur, '/reset-password') || str_starts_with($jalur, '/verify-email');
    }
}
