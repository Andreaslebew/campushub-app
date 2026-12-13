<?php

use App\Models\Notifikasi;
use App\Models\User;

test('endpoint notifikasi terbaru hanya mengirim notifikasi yang lebih baru dari id terakhir', function () {
    $user = User::factory()->create();
    $lama = Notifikasi::kirim($user, Notifikasi::TIPE_SISTEM, 'Pesan lama');
    $baru = Notifikasi::kirim($user, Notifikasi::TIPE_SISTEM, 'Pesan baru');

    $this->actingAs($user)
        ->getJson(route('notifikasi.terbaru', ['sejak' => $lama->id]))
        ->assertOk()
        ->assertJsonPath('jumlah_belum_dibaca', 2)
        ->assertJsonPath('id_terakhir', $baru->id)
        ->assertJsonCount(1, 'baru')
        ->assertJsonPath('baru.0.id', $baru->id)
        ->assertJsonPath('baru.0.pesan', 'Pesan baru');
});

test('notifikasi balasan tidak ikut dikirim jika pengaturan balasan dimatikan', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('pengaturan.notifikasi.update'), ['notif_suka' => '1'])
        ->assertRedirect(route('pengaturan.notifikasi'));

    Notifikasi::kirim($user, Notifikasi::TIPE_KOMENTAR, 'Budi membalas postinganmu: halo');
    Notifikasi::kirim($user, Notifikasi::TIPE_SISTEM, 'Pesan sistem');

    $this->actingAs($user)
        ->getJson(route('notifikasi.terbaru'))
        ->assertOk()
        ->assertJsonPath('jumlah_belum_dibaca', 1)
        ->assertJsonCount(1, 'baru')
        ->assertJsonPath('baru.0.tipe', Notifikasi::TIPE_SISTEM);
});

test('endpoint notifikasi terbaru hanya bisa diakses pengguna yang sudah login', function () {
    $this->getJson(route('notifikasi.terbaru'))->assertUnauthorized();
});
