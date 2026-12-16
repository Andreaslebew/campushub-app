<?php

use App\Models\KomentarPost;
use App\Models\Notifikasi;
use App\Models\Post;
use App\Models\User;

function buatBalasan(Post $post, User $penulis, string $isi): KomentarPost
{
    return KomentarPost::create([
        'post_id' => $post->id,
        'user_id' => $penulis->id,
        'isi' => $isi,
    ]);
}

test('pengguna bisa membuat pertanyaan dengan topik', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('post.store'), [
        'scope' => 'Kota',
        'jenis' => 'pertanyaan',
        'topik' => 'kos',
        'konten' => 'Ada rekomendasi kos murah dekat kampus di Malang?',
    ])->assertRedirect(route('akun.index', ['tab' => 'postingan']));

    $this->assertDatabaseHas('posts', [
        'user_id' => $user->id,
        'jenis' => 'pertanyaan',
        'topik' => 'kos',
        'jawaban_terbaik_id' => null,
    ]);
});

test('postingan tanpa jenis tetap menjadi diskusi tanpa topik', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('post.store'), [
        'scope' => 'Kampus',
        'konten' => 'Diskusi santai tentang suasana kampus semester ini.',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas('posts', ['user_id' => $user->id, 'jenis' => 'diskusi', 'topik' => null]);
});

test('topik dan jenis di luar daftar ditolak', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('post.store'), [
        'scope' => 'Kota',
        'jenis' => 'iklan',
        'topik' => 'tidak-ada',
        'konten' => 'Konten yang cukup panjang untuk lolos validasi.',
    ])->assertSessionHasErrors(['jenis', 'topik']);
});

test('filter belum terjawab hanya menampilkan pertanyaan tanpa jawaban terbantu', function () {
    $user = User::factory()->create(['kota' => 'Malang']);
    $penjawab = User::factory()->create();

    $belum = Post::factory()->oleh($user)->pertanyaan('kos')->create(['scope' => 'Kota', 'konten' => 'Pertanyaan kos zebra belum dijawab siapa pun']);
    $sudah = Post::factory()->oleh($user)->pertanyaan('kos')->create(['scope' => 'Kota', 'konten' => 'Pertanyaan kos jerapah sudah terjawab tuntas']);
    Post::factory()->oleh($user)->create(['scope' => 'Kota', 'konten' => 'Diskusi biasa tentang kantin musang kampus']);

    $balasan = buatBalasan($sudah, $penjawab, 'Coba cari di dekat gerbang belakang.');
    $sudah->forceFill(['jawaban_terbaik_id' => $balasan->id])->save();

    $this->actingAs($user)->get('/kota?belum_terjawab=1')
        ->assertOk()
        ->assertSee('Pertanyaan kos zebra belum dijawab siapa pun')
        ->assertDontSee('Pertanyaan kos jerapah sudah terjawab tuntas')
        ->assertDontSee('Diskusi biasa tentang kantin musang kampus');
});

test('filter pertanyaan menyembunyikan diskusi biasa', function () {
    $user = User::factory()->create(['kota' => 'Malang']);

    Post::factory()->oleh($user)->pertanyaan()->create(['scope' => 'Kota', 'konten' => 'Pertanyaan umum tentang KRS online semester ini']);
    Post::factory()->oleh($user)->create(['scope' => 'Kota', 'konten' => 'Diskusi biasa tentang parkiran gedung rektorat']);

    $this->actingAs($user)->get('/kota?pertanyaan=1')
        ->assertOk()
        ->assertSee('Pertanyaan umum tentang KRS online semester ini')
        ->assertDontSee('Diskusi biasa tentang parkiran gedung rektorat');
});

test('filter topik hanya menampilkan postingan dengan topik tersebut', function () {
    $user = User::factory()->create(['kota' => 'Malang']);

    Post::factory()->oleh($user)->pertanyaan('beasiswa')->create(['scope' => 'Kota', 'konten' => 'Syarat beasiswa unggulan tahun ini apa saja ya?']);
    Post::factory()->oleh($user)->pertanyaan('kos')->create(['scope' => 'Kota', 'konten' => 'Kos putri sekitar kampus yang aman dan murah di mana?']);

    $this->actingAs($user)->get('/kota?topik=beasiswa')
        ->assertOk()
        ->assertSee('Syarat beasiswa unggulan tahun ini apa saja ya?')
        ->assertDontSee('Kos putri sekitar kampus yang aman dan murah di mana?');
});

test('topik yang tidak dikenal pada filter diabaikan', function () {
    $user = User::factory()->create(['kota' => 'Malang']);

    Post::factory()->oleh($user)->create(['scope' => 'Kota', 'konten' => 'Postingan biasa yang tetap tampil walau filter ngawur']);

    $this->actingAs($user)->get('/kota?topik=ngawur')
        ->assertOk()
        ->assertSee('Postingan biasa yang tetap tampil walau filter ngawur');
});

test('penanya bisa menandai balasan sebagai jawaban terbantu dan penjawab diberi tahu', function () {
    $penanya = User::factory()->create();
    $penjawab = User::factory()->create(['name' => 'Dina']);
    $post = Post::factory()->oleh($penanya)->pertanyaan('akademik')->create();
    $balasan = buatBalasan($post, $penjawab, 'Isi KRS lewat portal SIAKAD sebelum tanggal 10.');

    $this->actingAs($penanya)
        ->post(route('post.jawaban', [$post->id, $balasan->id]))
        ->assertRedirect()
        ->assertSessionHas('sukses');

    expect($post->fresh()->jawaban_terbaik_id)->toEqual($balasan->id);

    $notif = Notifikasi::where('user_id', $penjawab->id)->where('tipe', Notifikasi::TIPE_JAWABAN)->first();
    expect($notif)->not->toBeNull()
        ->and($notif->post_id)->toEqual($post->id)
        ->and($notif->komentar_post_id)->toEqual($balasan->id);

    $this->actingAs($penjawab)
        ->getJson(route('notifikasi.terbaru'))
        ->assertOk()
        ->assertJsonPath('baru.0.tipe', Notifikasi::TIPE_JAWABAN)
        ->assertJsonPath('baru.0.pesan', $penanya->name.' menandai balasanmu sebagai jawaban terbantu.');
});

test('menandai jawaban untuk balasan sendiri tidak mengirim notifikasi', function () {
    $penanya = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasan = buatBalasan($post, $penanya, 'Update: ternyata solusinya cukup reset sandi lewat BAAK.');

    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasan->id]))->assertRedirect();

    expect($post->fresh()->jawaban_terbaik_id)->toEqual($balasan->id)
        ->and(Notifikasi::where('tipe', Notifikasi::TIPE_JAWABAN)->count())->toBe(0);
});

test('hanya penanya yang boleh menandai jawaban', function () {
    $penanya = User::factory()->create();
    $orangLain = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasan = buatBalasan($post, $orangLain, 'Balasan dari orang lain.');

    $this->actingAs($orangLain)->post(route('post.jawaban', [$post->id, $balasan->id]))->assertForbidden();

    expect($post->fresh()->jawaban_terbaik_id)->toBeNull();
});

test('postingan diskusi biasa tidak bisa punya jawaban terbantu', function () {
    $pemilik = User::factory()->create();
    $post = Post::factory()->oleh($pemilik)->create();
    $balasan = buatBalasan($post, User::factory()->create(), 'Sebuah balasan.');

    $this->actingAs($pemilik)->post(route('post.jawaban', [$post->id, $balasan->id]))->assertNotFound();
});

test('balasan dari postingan lain tidak bisa dijadikan jawaban', function () {
    $penanya = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $postLain = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasanLain = buatBalasan($postLain, User::factory()->create(), 'Balasan di postingan lain.');

    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasanLain->id]))->assertNotFound();
});

test('menandai balasan lain memindahkan tanda dan mencabut notifikasi lama', function () {
    $penanya = User::factory()->create();
    $pertama = User::factory()->create();
    $kedua = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasanPertama = buatBalasan($post, $pertama, 'Jawaban pertama.');
    $balasanKedua = buatBalasan($post, $kedua, 'Jawaban kedua yang lebih lengkap.');

    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasanPertama->id]));
    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasanKedua->id]));

    expect($post->fresh()->jawaban_terbaik_id)->toEqual($balasanKedua->id)
        ->and(Notifikasi::where('user_id', $pertama->id)->where('tipe', Notifikasi::TIPE_JAWABAN)->count())->toBe(0)
        ->and(Notifikasi::where('user_id', $kedua->id)->where('tipe', Notifikasi::TIPE_JAWABAN)->count())->toBe(1);
});

test('menandai balasan yang sama sekali lagi melepas tandanya', function () {
    $penanya = User::factory()->create();
    $penjawab = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasan = buatBalasan($post, $penjawab, 'Jawaban yang nanti dilepas tandanya.');

    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasan->id]));
    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasan->id]));

    expect($post->fresh()->jawaban_terbaik_id)->toBeNull()
        ->and(Notifikasi::where('tipe', Notifikasi::TIPE_JAWABAN)->count())->toBe(0);
});

test('menghapus balasan yang ditandai melepas jawaban terbantu pada pertanyaan', function () {
    $penanya = User::factory()->create();
    $penjawab = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasan = buatBalasan($post, $penjawab, 'Jawaban yang kemudian dihapus penulisnya.');

    $this->actingAs($penanya)->post(route('post.jawaban', [$post->id, $balasan->id]));
    expect($post->fresh()->jawaban_terbaik_id)->toEqual($balasan->id);

    $this->actingAs($penjawab)->delete(route('post.komentar.destroy', [$post->id, $balasan->id]))->assertRedirect();

    expect($post->fresh()->jawaban_terbaik_id)->toBeNull()
        ->and(Notifikasi::where('tipe', Notifikasi::TIPE_JAWABAN)->count())->toBe(0);
});

test('mengubah pertanyaan menjadi diskusi menghapus jawaban terbantu', function () {
    $penanya = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan('kos')->create(['scope' => 'Kota']);
    $balasan = buatBalasan($post, User::factory()->create(), 'Jawaban sebelum jenis diubah.');
    $post->forceFill(['jawaban_terbaik_id' => $balasan->id])->save();

    $this->actingAs($penanya)->put(route('post.update', $post->id), [
        'scope' => 'Kota',
        'jenis' => 'diskusi',
        'topik' => 'kos',
        'konten' => 'Sekarang ini hanya diskusi biasa tentang kos.',
    ])->assertRedirect();

    expect($post->fresh()->jenis)->toBe('diskusi')
        ->and($post->fresh()->jawaban_terbaik_id)->toBeNull();
});

test('halaman detail menampilkan ringkasan jawaban terbantu dan tombol tandai hanya untuk penanya', function () {
    $penanya = User::factory()->create();
    $penjawab = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan('magang')->create();
    $balasan = buatBalasan($post, $penjawab, 'Daftar magang lewat portal kampus paling lambat Jumat.');
    $post->forceFill(['jawaban_terbaik_id' => $balasan->id])->save();

    $this->actingAs($penanya)->get(route('post.show', $post->id))
        ->assertOk()
        ->assertSee('Jawaban yang membantu penanya')
        ->assertSee('Daftar magang lewat portal kampus paling lambat Jumat.')
        ->assertSee('Lepas tanda jawaban');

    $this->actingAs($penjawab)->get(route('post.show', $post->id))
        ->assertOk()
        ->assertSee('Jawaban yang membantu penanya')
        ->assertDontSee('Lepas tanda jawaban')
        ->assertDontSee('Tandai jawaban terbantu');
});

test('pengguna yang belum login tidak bisa menandai jawaban', function () {
    $penanya = User::factory()->create();
    $post = Post::factory()->oleh($penanya)->pertanyaan()->create();
    $balasan = buatBalasan($post, User::factory()->create(), 'Balasan apa saja.');

    $this->post(route('post.jawaban', [$post->id, $balasan->id]))->assertRedirect(route('login'));
});
