<?php

use App\Http\Controllers\AdminBandingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPenggunaController;
use App\Http\Controllers\AdminWilayahController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\BandingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IkutiController;
use App\Http\Controllers\KampusController;
use App\Http\Controllers\KelolaKontenController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\LaporanAkunController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kota', function (Request $request) {
    if (! Auth::check()) {
        return redirect()->guest(route('register'));
    }

    return app(KotaController::class)->index($request);
})->name('kota');

Route::get('/kampus', function (Request $request) {
    if (! Auth::check()) {
        return redirect()->guest(route('register'));
    }

    return app(KampusController::class)->index($request);
})->name('kampus');

Route::get('/event', [EventController::class, 'index'])->name('event');
Route::view('/tentang', 'tentang')->name('tentang');
Route::get('/cari', [SearchController::class, 'index'])->name('cari');

Route::get('/event/{id}', [EventController::class, 'show'])->whereNumber('id')->name('event.show');

Route::get('/post/{id}', [PostController::class, 'show'])->whereNumber('id')->name('post.show');

Route::middleware('auth')->group(function () {
    Route::get('/buat', [PostController::class, 'create'])->name('post.create');
    Route::post('/buat', [PostController::class, 'store'])->name('post.store');
    Route::post('/post/{id}/suka', [PostController::class, 'suka'])->whereNumber('id')->name('post.suka');
    Route::post('/post/{id}/simpan', [PostController::class, 'simpan'])->whereNumber('id')->name('post.simpan');
    Route::post('/post/{id}/lapor', [LaporanController::class, 'store'])->whereNumber('id')->name('post.lapor');
    Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
    Route::get('/pengguna/{id}', [PenggunaController::class, 'show'])->whereNumber('id')->name('pengguna.show');
    Route::post('/pengguna/{id}/lapor', [LaporanAkunController::class, 'store'])->whereNumber('id')->name('pengguna.lapor');
    Route::post('/pengguna/{id}/ikuti', [IkutiController::class, 'toggle'])->whereNumber('id')->name('pengguna.ikuti');
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');

        Route::get('notifikasi', [PengaturanController::class, 'notifikasi'])->name('notifikasi');
        Route::patch('notifikasi', [PengaturanController::class, 'perbaruiNotifikasi'])->name('notifikasi.update');

        Route::get('tema', [PengaturanController::class, 'tema'])->name('tema');
        Route::patch('tema', [PengaturanController::class, 'perbaruiTema'])->name('tema.update');

        Route::get('privasi', [PengaturanController::class, 'privasi'])->name('privasi');
        Route::patch('privasi', [PengaturanController::class, 'perbaruiPrivasi'])->name('privasi.update');

        Route::get('bahasa', [PengaturanController::class, 'bahasa'])->name('bahasa');
        Route::patch('bahasa', [PengaturanController::class, 'perbaruiBahasa'])->name('bahasa.update');
    });
    Route::post('/event/{id}/suka', [EventController::class, 'suka'])->whereNumber('id')->name('event.suka');
    Route::get('/post/{id}/edit', [PostController::class, 'edit'])->whereNumber('id')->name('post.edit');
    Route::put('/post/{id}', [PostController::class, 'update'])->whereNumber('id')->name('post.update');
    Route::delete('/post/{id}', [KelolaKontenController::class, 'hapusPostingan'])->whereNumber('id')->name('post.destroy');
    Route::get('/event/{id}/edit', [EventController::class, 'edit'])->whereNumber('id')->name('event.edit');
    Route::put('/event/{id}', [EventController::class, 'update'])->whereNumber('id')->name('event.update');
    Route::delete('/event/{id}', [EventController::class, 'destroy'])->whereNumber('id')->name('event.destroy');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::get('/notifikasi/terbaru', [NotifikasiController::class, 'terbaru'])->name('notifikasi.terbaru');
    Route::get('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])->whereNumber('id')->name('notifikasi.baca');
    Route::get('/banding/{id}', [BandingController::class, 'show'])->whereNumber('id')->name('banding.show');
    Route::post('/banding/{id}', [BandingController::class, 'store'])->whereNumber('id')->name('banding.store');
    Route::post('/event/{id}/komentar', [EventController::class, 'komentar'])->whereNumber('id')->name('event.komentar');
    Route::post('/post/{id}/komentar', [PostController::class, 'komentar'])->whereNumber('id')->name('post.komentar');
    Route::post('/post/{id}/komentar/{komentar}/jawaban-terbantu', [PostController::class, 'tandaiJawaban'])
        ->whereNumber(['id', 'komentar'])
        ->name('post.jawaban');
    Route::patch('/post/{id}/komentar/{komentar}', [KelolaKontenController::class, 'updateKomentar'])
        ->whereNumber(['id', 'komentar'])
        ->name('post.komentar.update');
    Route::delete('/post/{id}/komentar/{komentar}', [KelolaKontenController::class, 'hapusKomentar'])
        ->whereNumber(['id', 'komentar'])
        ->name('post.komentar.destroy');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/foto', [ProfileController::class, 'updateFoto'])->name('profile.foto.update');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyFoto'])->name('profile.foto.destroy');
});

Route::middleware(['auth', 'admin.only'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/postingan', [AdminController::class, 'postingan'])->name('postingan');
    Route::delete('/postingan/{id}', [AdminController::class, 'hapusPostingan'])->whereNumber('id')->name('postingan.destroy');
    Route::delete('/komentar/{id}', [AdminController::class, 'hapusKomentar'])->whereNumber('id')->name('komentar.destroy');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::patch('/laporan/{id}', [AdminController::class, 'perbaruiLaporan'])->whereNumber('id')->name('laporan.update');
    Route::patch('/laporan-akun/{id}', [AdminController::class, 'perbaruiLaporanAkun'])->whereNumber('id')->name('laporan-akun.update');

    // Manajemen pengguna
    Route::get('/pengguna', [AdminPenggunaController::class, 'index'])->name('pengguna');
    Route::get('/pengguna/{id}', [AdminPenggunaController::class, 'show'])->whereNumber('id')->name('pengguna.show');
    Route::post('/pengguna/{id}/tindak', [AdminPenggunaController::class, 'tindak'])->whereNumber('id')->name('pengguna.tindak');
    Route::post('/pengguna/{id}/aktifkan', [AdminPenggunaController::class, 'aktifkan'])->whereNumber('id')->name('pengguna.aktifkan');

    // Banding
    Route::get('/banding', [AdminBandingController::class, 'index'])->name('banding');
    Route::patch('/banding/{id}', [AdminBandingController::class, 'putuskan'])->whereNumber('id')->name('banding.putuskan');
    Route::get('/banding/lampiran/{id}', [AdminBandingController::class, 'unduhLampiran'])->whereNumber('id')->name('banding.lampiran');

    // Kota, kampus, dan statistik
    Route::get('/wilayah', [AdminWilayahController::class, 'index'])->name('wilayah');
    Route::post('/wilayah/kota', [AdminWilayahController::class, 'simpanKota'])->name('wilayah.kota.store');
    Route::patch('/wilayah/kota/{id}', [AdminWilayahController::class, 'ubahKota'])->whereNumber('id')->name('wilayah.kota.update');
    Route::delete('/wilayah/kota/{id}', [AdminWilayahController::class, 'hapusKota'])->whereNumber('id')->name('wilayah.kota.destroy');
    Route::post('/wilayah/kota/{id}/kampus', [AdminWilayahController::class, 'simpanKampus'])->whereNumber('id')->name('wilayah.kampus.store');
    Route::patch('/wilayah/kampus/{id}', [AdminWilayahController::class, 'ubahKampus'])->whereNumber('id')->name('wilayah.kampus.update');
    Route::delete('/wilayah/kampus/{id}', [AdminWilayahController::class, 'hapusKampus'])->whereNumber('id')->name('wilayah.kampus.destroy');
    Route::get('/statistik', [AdminWilayahController::class, 'statistik'])->name('statistik');
});

require __DIR__.'/auth.php';
