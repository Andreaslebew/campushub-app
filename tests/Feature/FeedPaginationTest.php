<?php

use App\Models\KomentarPost;
use App\Models\Post;
use App\Models\User;
use App\Support\DummyData;
use Illuminate\Http\Request;

/**
 * Jumlah event yang tampil di beranda, yaitu event berjangkauan Umum.
 */
function jumlahEventBeranda(): int
{
    return count(array_filter(DummyData::events(), fn (array $event): bool => DummyData::sesuaiLingkupEvent($event, null)));
}

/**
 * Mengambil seluruh feed batch demi batch sampai kursor habis.
 *
 * @return array{items: array<int, array<string, mixed>>, batch: int}
 */
function ambilSemuaFeedBatch(int $batas, string $urut = 'teramai'): array
{
    $semua = [];
    $kursor = null;
    $batch = 0;

    do {
        $request = Request::create('/', 'GET', ['urut' => $urut]);
        $halaman = DummyData::feedHalaman($request, null, $batas, $kursor);

        $semua = array_merge($semua, $halaman['items']);
        $kursor = $halaman['kursor'];
        $batch++;
    } while ($kursor !== null && $batch < 1000);

    return ['items' => $semua, 'batch' => $batch];
}

it('memuat feed per batch tanpa duplikat dan tanpa item yang hilang', function () {
    Post::factory()->count(45)->create();

    // Event Umum ikut masuk beranda, jadi total dihitung dari postingan + event Umum
    $total = Post::count() + jumlahEventBeranda();

    $hasil = ambilSemuaFeedBatch(20);
    $idUnik = collect($hasil['items'])->map(fn ($i) => $i['tipe'].'-'.$i['data']['id'])->unique();

    expect($hasil['items'])->toHaveCount($total);
    expect($idUnik)->toHaveCount($total);
    expect($hasil['batch'])->toBe((int) ceil($total / 20));
});

it('batch pertama berisi tepat sesuai batas dan memberi kursor untuk batch berikutnya', function () {
    Post::factory()->count(30)->create();

    $halaman = DummyData::feedHalaman(Request::create('/', 'GET'), null, 20, null);

    expect($halaman['items'])->toHaveCount(20);
    expect($halaman['kursor'])->not->toBeNull();
});

it('batch terakhir tidak memberi kursor lagi', function () {
    Post::factory()->count(5)->create();

    $total = Post::count() + jumlahEventBeranda();
    $halaman = DummyData::feedHalaman(Request::create('/', 'GET'), null, $total + 10, null);

    expect($halaman['items'])->toHaveCount($total);
    expect($halaman['kursor'])->toBeNull();
});

it('mode terbaru tetap terurut dari yang paling baru di seluruh batch', function () {
    Post::factory()->count(30)->create();

    $hasil = ambilSemuaFeedBatch(7, 'terbaru');
    $waktu = collect($hasil['items'])->pluck('dibuat')->values()->all();

    expect($waktu)->toBe(collect($waktu)->sortDesc()->values()->all());
});

it('postingan dengan waktu dan skor yang sama tidak saling tumpang tindih antar batch', function () {
    Post::factory()->count(30)->create([
        'created_at' => now()->subDay(),
        'suka' => 1,
        'komentar' => 1,
    ]);

    $hasil = ambilSemuaFeedBatch(8);
    $idPostingan = collect($hasil['items'])
        ->filter(fn ($i) => $i['tipe'] === 'post')
        ->pluck('data.id')
        ->unique();

    expect($idPostingan)->toHaveCount(30);
});

it('permintaan AJAX batch tengah mengembalikan kursor di header', function () {
    // 45 postingan + 1 event Umum = 46 item, jadi batch kedua masih punya batch lanjutan
    Post::factory()->count(45)->create();

    $kursor = DummyData::feedHalaman(Request::create('/', 'GET'), null, 20, null)['kursor'];

    $respon = $this->get('/', [
        'X-Requested-With' => 'XMLHttpRequest',
        'X-Feed-Kursor' => $kursor,
    ]);

    $respon->assertOk();
    $respon->assertHeader('X-Feed-Habis', '0');
    $respon->assertHeader('X-Feed-Kursor');
    expect($respon->getContent())->not->toContain('<html');
});

it('permintaan AJAX batch terakhir menandai feed habis tanpa kursor', function () {
    // 25 postingan + 1 event Umum = 26 item, batch kedua adalah batch terakhir
    Post::factory()->count(25)->create();

    $kursor = DummyData::feedHalaman(Request::create('/', 'GET'), null, 20, null)['kursor'];

    $respon = $this->get('/', [
        'X-Requested-With' => 'XMLHttpRequest',
        'X-Feed-Kursor' => $kursor,
    ]);

    $respon->assertOk();
    $respon->assertHeader('X-Feed-Habis', '1');
    expect($respon->headers->has('X-Feed-Kursor'))->toBeFalse();
});

it('halaman utama biasa tetap berhasil dirender dengan batch pertama', function () {
    Post::factory()->count(25)->create();

    $this->get('/')->assertOk();
});

it('balasan postingan dimuat per batch dengan kursor id', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    for ($i = 1; $i <= 25; $i++) {
        KomentarPost::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'isi' => "Balasan ke-{$i}",
        ]);
    }

    $batchPertama = KomentarPost::halamanUntukPost($post->id, 20);
    expect($batchPertama['items'])->toHaveCount(20);
    expect($batchPertama['kursor'])->not->toBeNull();

    $batchKedua = KomentarPost::halamanUntukPost($post->id, 20, $batchPertama['kursor']);
    expect($batchKedua['items'])->toHaveCount(5);
    expect($batchKedua['kursor'])->toBeNull();

    $idPertama = collect($batchPertama['items'])->pluck('id');
    $idKedua = collect($batchKedua['items'])->pluck('id');
    expect($idPertama->intersect($idKedua))->toHaveCount(0);
});

it('halaman detail postingan berhasil dibuka', function () {
    $post = Post::factory()->create();

    $this->get(route('post.show', $post->id))->assertOk();
});