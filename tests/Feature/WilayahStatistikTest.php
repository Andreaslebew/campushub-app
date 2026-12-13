<?php

use App\Models\Kampus;
use App\Models\Kota;
use App\Models\Post;
use App\Models\User;

test('admin bisa menambah kota dan kampus dari panel wilayah', function () {
    $admin = User::where('role', 'admin')->firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.wilayah.kota.store'), ['nama' => 'Kota Uji'])
        ->assertSessionHas('sukses');

    $kota = Kota::where('nama', 'Kota Uji')->firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.wilayah.kampus.store', $kota->id), ['nama' => 'Kampus Uji'])
        ->assertSessionHas('sukses');

    $this->assertDatabaseHas('kampus', [
        'kota_id' => $kota->id,
        'nama' => 'Kampus Uji',
    ]);
});

test('nama kota tidak boleh sama dengan kota yang sudah ada', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    Kota::create(['nama' => 'Kota Uji']);

    $this->actingAs($admin)
        ->post(route('admin.wilayah.kota.store'), ['nama' => 'Kota Uji'])
        ->assertSessionHasErrors('nama');

    expect(Kota::where('nama', 'Kota Uji')->count())->toBe(1);
});

test('mengubah nama kota ikut memperbarui pengguna dan postingan di kota tersebut', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    $kota = Kota::create(['nama' => 'Kota Lama']);
    $pengguna = User::factory()->create(['kota' => 'Kota Lama']);
    $post = Post::factory()->create(['kota' => 'Kota Lama', 'scope' => 'Kota']);

    $this->actingAs($admin)
        ->patch(route('admin.wilayah.kota.update', $kota->id), ['nama' => 'Kota Baru'])
        ->assertSessionHasNoErrors();

    expect($kota->refresh()->nama)->toBe('Kota Baru');
    expect($pengguna->refresh()->kota)->toBe('Kota Baru');
    expect($post->refresh()->kota)->toBe('Kota Baru');
});

test('kota yang masih dipakai pengguna tidak bisa dihapus', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    $kota = Kota::create(['nama' => 'Kota Pakai']);
    User::factory()->create(['kota' => 'Kota Pakai']);

    $this->actingAs($admin)
        ->delete(route('admin.wilayah.kota.destroy', $kota->id))
        ->assertSessionHasErrors('kota');

    $this->assertDatabaseHas('kota', ['id' => $kota->id]);
});

test('kota yang tidak dipakai dan tidak punya kampus bisa dihapus', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    $kota = Kota::create(['nama' => 'Kota Kosong']);

    $this->actingAs($admin)
        ->delete(route('admin.wilayah.kota.destroy', $kota->id))
        ->assertSessionHas('sukses');

    $this->assertDatabaseMissing('kota', ['id' => $kota->id]);
});

test('statistik menghitung pengguna per kota dan per kampus', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    $kota = Kota::create(['nama' => 'Kota Statistik']);
    Kampus::create(['kota_id' => $kota->id, 'nama' => 'Kampus Statistik']);

    User::factory()->count(2)->create([
        'kota' => 'Kota Statistik',
        'kampus' => 'Kampus Statistik',
    ]);
    User::factory()->create(['kota' => 'Kota Statistik', 'kampus' => null]);

    $respon = $this->actingAs($admin)
        ->get(route('admin.statistik'))
        ->assertOk();

    expect($respon->viewData('statKota')->firstWhere('nama', 'Kota Statistik')['total'])->toEqual(3);
    expect($respon->viewData('statKampus')->firstWhere('nama', 'Kampus Statistik')['total'])->toEqual(2);
});

test('pengguna biasa tidak bisa membuka statistik atau panel wilayah', function () {
    $pengguna = User::factory()->create();

    $this->actingAs($pengguna)->get(route('admin.statistik'))->assertForbidden();
    $this->actingAs($pengguna)->get(route('admin.wilayah'))->assertForbidden();
});
