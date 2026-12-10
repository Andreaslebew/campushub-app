<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'nim' => '2026000001',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('home', absolute: false));

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'nim' => '2026000001',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
    ]);
});

test('registration requires nim, prodi, kota, and kampus', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors(['nim', 'prodi', 'kota', 'kampus']);
    $this->assertGuest();
});

test('registration rejects a nim that is already used', function () {
    User::factory()->create(['nim' => '2026000002']);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'nim' => '2026000002',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'baru@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('nim');
});

test('kampus must belong to the selected kota', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'nim' => '2026000003',
        'prodi' => 'Informatika',
        'kota' => 'Surabaya',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'salahkota@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('kampus');
});

test('new users are redirected to kota after registering from kota forum', function () {
    $this->get('/kota')->assertRedirect(route('register'));

    $response = $this->post('/register', [
        'name' => 'Pengguna Kota',
        'nim' => '2026000004',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'kota@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('kota'));
});

test('new users are redirected to kampus after registering from kampus forum', function () {
    $this->get('/kampus')->assertRedirect(route('register'));

    $response = $this->post('/register', [
        'name' => 'Pengguna Kampus',
        'nim' => '2026000005',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'kampus@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('kampus'));
});

test('new users are redirected to protected page visited before opening register via login', function () {
    $this->get('/buat')->assertRedirect(route('login'));
    $this->get('/register')->assertOk();

    $response = $this->post('/register', [
        'name' => 'Pengguna Buat',
        'nim' => '2026000006',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'buat@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('post.create'));
});

test('new users are redirected back to public page visited before clicking register', function () {
    $this->from('/event')->get('/register')->assertOk();

    $response = $this->post('/register', [
        'name' => 'Pengguna Event',
        'nim' => '2026000007',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'event@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect('/event');
});

test('external referers are ignored when opening register', function () {
    $this->withHeader('Referer', 'https://evil.example/phish')
        ->get('/register')
        ->assertOk();

    $response = $this->post('/register', [
        'name' => 'Pengguna Aman',
        'nim' => '2026000008',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'aman@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('home', absolute: false));
});

test('registration rejects non numeric nim with indonesian warning', function () {
    $response = $this->from('/register')->post('/register', [
        'name' => 'Test User',
        'nim' => '2026ABC',
        'prodi' => 'Teknik Informatika',
        'kota' => 'Malang',
        'kampus' => 'Universitas Brawijaya',
        'email' => 'huruf@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors([
        'nim' => 'NIM hanya boleh berisi angka.',
    ]);
    $this->assertGuest();
});

test('registration view renders inline validation constraints for nim and password confirmation', function () {
    $response = $this->get('/register');

    $response->assertOk();
    $response->assertSee('pattern="[0-9]+"', false);
    $response->assertSee('data-pesan-pola="NIM hanya boleh berisi angka."', false);
    $response->assertSee('data-cocok-dengan="password"', false);
});
