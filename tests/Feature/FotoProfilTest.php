<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;

test('pengguna bisa mengunggah lalu menghapus foto profil', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('profile.foto.update'), ['foto_profil' => UploadedFile::fake()->image('profil.jpg', 200, 200)])
        ->assertSessionHas('sukses');

    $user->refresh();
    expect($user->foto_profil)->toStartWith('/uploads/profil/');
    $this->assertFileExists(public_path(ltrim($user->foto_profil, '/')));

    $this->actingAs($user)
        ->delete(route('profile.foto.destroy'))
        ->assertSessionHas('sukses');

    expect($user->fresh()->foto_profil)->toBeNull();
});

test('file yang bukan gambar ditolak', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('profile.foto.update'), ['foto_profil' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')])
        ->assertSessionHasErrors('foto_profil');

    expect($user->fresh()->foto_profil)->toBeNull();
});

test('foto profil tampil di kartu postingan dan halaman profil', function () {
    $pengguna = User::factory()->create(['foto_profil' => '/uploads/profil/contoh.jpg']);

    expect(User::fotoProfilUntuk($pengguna->id))->toBe('/uploads/profil/contoh.jpg');
    expect(User::fotoProfilUntuk(null))->toBeNull();

    $this->actingAs(User::factory()->create())
        ->get(route('pengguna.show', $pengguna->id))
        ->assertSee('/uploads/profil/contoh.jpg', false);
});
