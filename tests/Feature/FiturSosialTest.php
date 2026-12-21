<?php

use App\Models\KomentarPost;
use App\Models\Notifikasi;
use App\Models\Post;
use App\Models\User;

function tandaiJawabanTerbantu(Post $pertanyaan, User $penjawab): void
{
    $jawaban = KomentarPost::create([
        'post_id' => $pertanyaan->id,
        'user_id' => $penjawab->id,
        'isi' => 'Jawaban yang cukup membantu untuk pertanyaan ini.',
    ]);

    $pertanyaan->forceFill(['jawaban_terbaik_id' => $jawaban->id])->save();
}

test('pengguna bisa mengikuti lalu berhenti mengikuti pengguna lain', function () {
    $pengikut = User::factory()->create();
    $diikuti = User::factory()->create();

    $this->actingAs($pengikut)->post(route('pengguna.ikuti', $diikuti->id))->assertRedirect();

    $this->assertDatabaseHas('ikuti_pengguna', ['pengikut_id' => $pengikut->id, 'diikuti_id' => $diikuti->id]);
    $this->assertDatabaseHas('notifikasi', [
        'user_id' => $diikuti->id,
        'tipe' => Notifikasi::TIPE_IKUTI,
        'pelaku_id' => $pengikut->id,
    ]);

    $this->actingAs($pengikut)->post(route('pengguna.ikuti', $diikuti->id))->assertRedirect();

    $this->assertDatabaseMissing('ikuti_pengguna', ['pengikut_id' => $pengikut->id, 'diikuti_id' => $diikuti->id]);
    $this->assertDatabaseMissing('notifikasi', ['user_id' => $diikuti->id, 'tipe' => Notifikasi::TIPE_IKUTI]);
});

test('pengguna tidak bisa mengikuti dirinya sendiri', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('pengguna.ikuti', $user->id))->assertForbidden();

    $this->assertDatabaseCount('ikuti_pengguna', 0);
});

test('filter mengikuti hanya menampilkan postingan dari akun yang diikuti', function () {
    $saya = User::factory()->create();
    $diikuti = User::factory()->create();
    $lainnya = User::factory()->create();
    $saya->mengikuti()->attach($diikuti->id);

    $postDiikuti = Post::factory()->oleh($diikuti)->create();
    $postLainnya = Post::factory()->oleh($lainnya)->create();

    $feed = collect($this->actingAs($saya)->get(route('home', ['mengikuti' => 1]))->viewData('feed'))
        ->pluck('data.id')
        ->all();

    expect($feed)->toContain($postDiikuti->id)->not->toContain($postLainnya->id);
});

test('pengguna bisa menyimpan postingan dan melihatnya di tab tersimpan', function () {
    $pembaca = User::factory()->create();
    $post = Post::factory()->oleh(User::factory()->create())->create();

    $this->actingAs($pembaca)->post(route('post.simpan', $post->id))->assertRedirect();
    $this->assertDatabaseHas('post_simpan', ['user_id' => $pembaca->id, 'post_id' => $post->id]);

    $this->actingAs($pembaca)
        ->get(route('akun.index', ['tab' => 'tersimpan']))
        ->assertOk()
        ->assertSee('id="post-'.$post->id.'"', false);

    $this->actingAs($pembaca)->post(route('post.simpan', $post->id))->assertRedirect();
    $this->assertDatabaseMissing('post_simpan', ['user_id' => $pembaca->id, 'post_id' => $post->id]);
});

test('lencana ahli diberikan setelah tiga jawaban terbantu di satu topik', function () {
    $penjawab = User::factory()->create();
    $penanya = User::factory()->create();

    for ($i = 0; $i < 3; $i++) {
        $pertanyaan = Post::factory()->oleh($penanya)->pertanyaan('beasiswa')->create();
        tandaiJawabanTerbantu($pertanyaan, $penjawab);
    }

    expect($penjawab->lencanaTopik())->toBe([['topik' => 'beasiswa', 'jumlah' => 3]]);
});

test('dua jawaban terbantu belum memberi lencana ahli', function () {
    $penjawab = User::factory()->create();
    $penanya = User::factory()->create();

    for ($i = 0; $i < 2; $i++) {
        $pertanyaan = Post::factory()->oleh($penanya)->pertanyaan('kos')->create();
        tandaiJawabanTerbantu($pertanyaan, $penjawab);
    }

    expect($penjawab->lencanaTopik())->toBe([]);
});

test('profil pengguna menampilkan lencana keahliannya', function () {
    $penjawab = User::factory()->create();
    $penanya = User::factory()->create();
    $pembaca = User::factory()->create();

    for ($i = 0; $i < 3; $i++) {
        $pertanyaan = Post::factory()->oleh($penanya)->pertanyaan('beasiswa')->create();
        tandaiJawabanTerbantu($pertanyaan, $penjawab);
    }

    $this->actingAs($pembaca)
        ->get(route('pengguna.show', $penjawab->id))
        ->assertOk()
        ->assertSee(__('app.lencana_ahli', ['topik' => __('app.tj_topik_beasiswa')]));
});
