<?php

use App\Models\User;

test('profile page links to the settings page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('akun.index'));

    $response->assertStatus(200);
    $response->assertSee(route('pengaturan.index'), false);
    $response->assertDontSee('Edit profil');
    $response->assertDontSee('>Keluar<', false);
});

test('settings page links to every settings section', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('pengaturan.index'));

    $response->assertStatus(200);
    $response->assertSee(route('profile.edit'), false);
    $response->assertSee(route('pengaturan.notifikasi'), false);
    $response->assertSee(route('pengaturan.tema'), false);
    $response->assertSee(route('pengaturan.privasi'), false);
    $response->assertSee('Keluar');
    $response->assertDontSee('Segera hadir');
});

test('settings page requires authentication', function () {
    $this->get(route('pengaturan.index'))->assertRedirect(route('login'));
});

test('edit account page shows the account form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Simpan')
        ->assertSee('name="prodi"', false);
});

test('notification preferences can be saved', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('pengaturan.notifikasi.update'), ['notif_suka' => '1'])
        ->assertRedirect(route('pengaturan.notifikasi'));

    $user->refresh();

    expect($user->nilaiPengaturan('notif_suka'))->toBeTrue();
    expect($user->nilaiPengaturan('notif_balasan'))->toBeFalse();
});

test('theme preference can be saved', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('pengaturan.tema.update'), ['tema' => 'gelap'])
        ->assertRedirect(route('pengaturan.tema'));

    expect($user->refresh()->nilaiPengaturan('tema'))->toBe('gelap');
});

test('privacy preference can be saved', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('pengaturan.privasi.update'), [])
        ->assertRedirect(route('pengaturan.privasi'));

    expect($user->refresh()->nilaiPengaturan('tampilkan_detail_profil'))->toBeFalse();
});