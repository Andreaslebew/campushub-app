<?php

use App\Models\Event;
use App\Models\Post;
use App\Models\User;

test('tab navigasi beranda tampil di halaman fyp, forum kota, forum kampus, dan event', function (string $url) {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get($url);

    $response->assertOk();
    $response->assertSee('tab-bar-wrapper', false);
    $response->assertSee('grid-cols-[2.5rem_minmax(0,1fr)_2.5rem]', false);
    $response->assertSee('ml-auto', false);
    $response->assertSee('mr-auto', false);
    $response->assertSee('FYP');
    $response->assertSee('Forum Kota');
    $response->assertSee('Forum Kampus');
    $response->assertSee('Event');
})->with([
    'fyp' => '/',
    'forum kota' => '/kota',
    'forum kampus' => '/kampus',
    'event' => '/event',
]);

test('tab navigasi beranda disembunyikan di halaman selain beranda', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $admin = User::where('role', 'admin')->firstOrFail();
    $post = Post::factory()->create();
    $event = Event::factory()->create();

    $nonBerandaUrls = [
        '/buat',
        '/akun',
        '/cari',
        '/notifikasi',
        '/pengaturan',
        '/profile',
        '/pengguna/'.$otherUser->id,
        '/post/'.$post->id,
        '/event/'.$event->id,
    ];

    foreach ($nonBerandaUrls as $url) {
        $response = $this->actingAs($user)->get($url);

        $response->assertOk();
        $response->assertDontSee('tab-bar-wrapper', false);
        $response->assertDontSee('tab-bar-tabs', false);
    }

    $adminResponse = $this->actingAs($admin)->get('/admin');

    $adminResponse->assertOk();
    $adminResponse->assertDontSee('tab-bar-wrapper', false);
    $adminResponse->assertDontSee('tab-bar-tabs', false);
});
