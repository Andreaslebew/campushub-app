<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Menampilkan daftar menu pengaturan.
     */
    public function index(): View
    {
        return view('pengaturan.index');
    }

    /**
     * Menampilkan pilihan jenis notifikasi.
     */
    public function notifikasi(): View
    {
        return view('pengaturan.notifikasi');
    }

    /**
     * Menyimpan pilihan jenis notifikasi.
     */
    public function perbaruiNotifikasi(Request $request): RedirectResponse
    {
        $this->simpanPengaturan($request->user(), [
            'notif_suka' => $request->boolean('notif_suka'),
            'notif_balasan' => $request->boolean('notif_balasan'),
        ]);

        return redirect()->route('pengaturan.notifikasi')->with('sukses', __('app.notifikasi_disimpan'));
    }

    /**
     * Menampilkan pilihan tema tampilan.
     */
    public function tema(): View
    {
        return view('pengaturan.tema');
    }

    /**
     * Menyimpan pilihan tema tampilan.
     */
    public function perbaruiTema(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tema' => ['required', 'in:terang,gelap,sistem'],
        ]);

        $this->simpanPengaturan($request->user(), ['tema' => $data['tema']]);

        return redirect()->route('pengaturan.tema')->with('sukses', __('app.tema_disimpan'));
    }

    /**
     * Menampilkan pengaturan privasi akun.
     */
    public function privasi(): View
    {
        return view('pengaturan.privasi');
    }

    /**
     * Menyimpan pengaturan privasi akun.
     */
    public function perbaruiPrivasi(Request $request): RedirectResponse
    {
        $this->simpanPengaturan($request->user(), [
            'tampilkan_detail_profil' => $request->boolean('tampilkan_detail_profil'),
        ]);

        return redirect()->route('pengaturan.privasi')->with('sukses', __('app.privasi_disimpan'));
    }

    /**
     * Menampilkan pilihan bahasa aplikasi.
     */
    public function bahasa(): View
    {
        return view('pengaturan.bahasa');
    }

    /**
     * Menyimpan pilihan bahasa aplikasi.
     */
    public function perbaruiBahasa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bahasa' => ['required', 'in:otomatis,id,en'],
        ]);

        $this->simpanPengaturan($request->user(), ['bahasa' => $data['bahasa']]);
        app()->setLocale(in_array($data['bahasa'], ['id', 'en'], true)
            ? $data['bahasa']
            : \App\Http\Middleware\AturBahasa::dariBrowser($request->header('Accept-Language')));

        return redirect()->route('pengaturan.bahasa')->with('sukses', __('app.bahasa_disimpan'));
    }

    /**
     * @param  array<string, bool|string>  $nilai
     */
    private function simpanPengaturan(User $user, array $nilai): void
    {
        $user->pengaturan = array_merge($user->pengaturan ?? [], $nilai);
        $user->save();
    }
}