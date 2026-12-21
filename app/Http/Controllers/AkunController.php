<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $semuaPosts = DummyData::posts();
        $semuaEvents = DummyData::events();
        $idPostDisukai = $user->postsDisukai()->pluck('posts.id')->all();

        // Postingan saya (post biasa dan event yang diposting oleh user)
        $userPosts = array_map(fn ($p) => ['tipe' => 'post', 'data' => $p, 'dibuat' => $p['dibuat'] ?? 0],
            array_values(array_filter($semuaPosts, fn ($p) => (int) ($p['user_id'] ?? 0) === $user->id))
        );

        $userEvents = array_map(fn ($e) => ['tipe' => 'event', 'data' => $e, 'dibuat' => $e['dibuat'] ?? 0],
            array_values(array_filter($semuaEvents, fn ($e) => (int) ($e['user_id'] ?? 0) === $user->id))
        );

        $postingan = array_merge($userPosts, $userEvents);
        usort($postingan, fn ($a, $b) => ($b['dibuat'] ?? 0) <=> ($a['dibuat'] ?? 0));

        // Disukai list (posts dan events dari database)
        $likedPosts = array_map(fn ($p) => ['tipe' => 'post', 'data' => $p, 'dibuat' => $p['dibuat'] ?? 0],
            array_values(array_filter($semuaPosts, fn ($p) => in_array($p['id'], $idPostDisukai, true)))
        );

        $likedEvents = array_map(fn ($e) => ['tipe' => 'event', 'data' => $e, 'dibuat' => $e['dibuat'] ?? 0],
            array_values(array_filter($semuaEvents, fn ($e) => $e['disukai']))
        );

        $disukaiList = array_merge($likedPosts, $likedEvents);
        usort($disukaiList, fn ($a, $b) => ($b['dibuat'] ?? 0) <=> ($a['dibuat'] ?? 0));

        // Tersimpan: penanda pribadi, sudah terurut dari yang paling baru disimpan
        $tersimpanList = array_map(fn ($p) => ['tipe' => 'post', 'data' => $p, 'dibuat' => $p['dibuat'] ?? 0],
            DummyData::postsDisimpan($user)
        );

        $tab = match ($request->query('tab')) {
            'disukai' => 'disukai',
            'tersimpan' => 'tersimpan',
            default => 'postingan',
        };

        $daftar = match ($tab) {
            'disukai' => $disukaiList,
            'tersimpan' => $tersimpanList,
            default => $postingan,
        };

        return view('akun.index', compact('user', 'tab', 'daftar', 'postingan', 'disukaiList', 'tersimpanList'));
    }
}
