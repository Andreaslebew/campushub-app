<?php

use App\Http\Middleware\AturBahasa;
use App\Models\User;

test('bahasa browser dipilih dari prioritas Accept-Language yang didukung', function () {
    expect(AturBahasa::dariBrowser('en-US,en;q=0.9,id;q=0.8'))->toBe('en')
        ->and(AturBahasa::dariBrowser('id-ID,en;q=0.8'))->toBe('id')
        ->and(AturBahasa::dariBrowser('en;q=0.5, id;q=0.9'))->toBe('id')
        ->and(AturBahasa::dariBrowser('fr-FR,de;q=0.8'))->toBe('id')
        ->and(AturBahasa::dariBrowser(null))->toBe('id');
});

test('pengguna dengan pilihan otomatis melihat bahasa dari browser', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withHeader('Accept-Language', 'en-US,en;q=0.9')
        ->get(route('pengaturan.bahasa'))
        ->assertOk()
        ->assertSee('Follow browser');
});

test('pilihan bahasa manual tetap dihormati walaupun browser berbeda', function () {
    $user = User::factory()->create(['pengaturan' => ['bahasa' => 'id']]);

    $this->actingAs($user)
        ->withHeader('Accept-Language', 'en-US,en;q=0.9')
        ->get(route('pengaturan.bahasa'))
        ->assertOk()
        ->assertSee('Ikuti browser');
});

test('pengguna bisa menyimpan pilihan ikuti browser', function () {
    $user = User::factory()->create(['pengaturan' => ['bahasa' => 'en']]);

    $this->actingAs($user)
        ->patch(route('pengaturan.bahasa.update'), ['bahasa' => 'otomatis'])
        ->assertRedirect(route('pengaturan.bahasa'));

    expect($user->fresh()->nilaiPengaturan('bahasa'))->toBe('otomatis');
});
