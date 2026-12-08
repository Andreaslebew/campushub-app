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
}