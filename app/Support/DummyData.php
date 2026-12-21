<?php

namespace App\Support;

use App\Models\Event;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DummyData
{
    public static function postsDasar(): array
    {
        return [
            [
                'id' => 1,
                'penulis' => 'Budi_Teknik',
                'kampus' => 'Universitas Brawijaya',
                'scope' => 'Kota',
                'waktu' => '2 jam lalu',
                'konten' => 'Cari teman sekelompok buat hackathon minggu depan, sisa 1 orang lagi khusus anak koding frontend.',
                'prodi' => 'Teknik Informatika',
                'suka' => 0,
                'komentar' => 8,
            ],
            [
                'id' => 2,
                'penulis' => 'Rian_Informatika',
                'kampus' => 'Universitas Bhinneka Nusantara',
                'scope' => 'Kota',
                'waktu' => '3 jam lalu',
                'konten' => 'Ada yang tahu beli komponen ESP32 terdekat di sekitar Malang kota di mana yang stoknya lengkap?',
                'prodi' => 'Teknik Informatika',
                'suka' => 0,
                'komentar' => 5,
                'lokasi' => 'https://www.google.com/maps/search/?api=1&query=Jl.+Soekarno+Hatta,+Kota+Malang',
                'lokasi_nama' => 'Jl. Soekarno Hatta, Kota Malang',
            ],
            [
                'id' => 3,
                'penulis' => 'Siti_Bisnis',
                'kampus' => 'Universitas Negeri Malang',
                'scope' => 'Kampus',
                'waktu' => '5 jam lalu',
                'konten' => 'Mau tanya karakteristik dosen pengampu Statistik Bisnis semester ini gimana ya? Tips lulus tugasnya apa aja?',
                'prodi' => 'Administrasi Bisnis',
                'suka' => 0,
                'komentar' => 3,
            ],
            [
                'id' => 4,
                'penulis' => 'Alya_Psikologi',
                'kampus' => 'UIN Maulana Malik Ibrahim',
                'scope' => 'Kampus',
                'waktu' => '1 hari lalu',
                'konten' => 'Lagi cari teman satu tim untuk lomba karya tulis ilmiah tingkat nasional. Ada yang berminat?',
                'prodi' => 'Psikologi',
                'suka' => 0,
                'komentar' => 2,
            ],
        ];
    }

    public static function waktuRelatif(int $ts): string
    {
        $selisih = max(0, time() - $ts);

        if ($selisih < 60) {
            return 'baru saja';
        }
        if ($selisih < 3600) {
            return intdiv($selisih, 60).' menit lalu';
        }
        if ($selisih < 86400) {
            return intdiv($selisih, 3600).' jam lalu';
        }

        return intdiv($selisih, 86400).' hari lalu';
    }

    /**
     * Pengguna yang sedang login, atau null jika tamu.
     */
    private static function penggunaLogin(): ?\App\Models\User
    {
        return Auth::user();
    }

    public static function posts(): array
    {
        $pengguna = self::penggunaLogin();
        $daftar = Post::query()->latest()->get();
        $konteks = self::konteksUntuk($daftar, $pengguna);

        return $daftar
            ->map(fn (Post $p) => self::formatPost($p, $konteks))
            ->all();
    }

/**
 * Satu postingan berdasarkan id, dalam bentuk yang sama dengan posts().
 *
 * @return array<string, mixed>|null
 */
public static function postById(int $id): ?array
{
    $post = Post::find($id);

    if (! $post) {
        return null;
    }

    $pengguna = self::penggunaLogin();
    $konteks = self::konteksUntuk(collect([$post]), $pengguna);

    return self::formatPost($post, $konteks);
}

    /**
     * @param  array{disukai: array<int, int>, disimpan: array<int, int>, lencana: array<int, array<int, array{topik: string, jumlah: int}>>}  $konteks
     * @return array<string, mixed>
     */
    private static function formatPost(Post $p, array $konteks): array
    {
        return [
            'id' => $p->id,
            'user_id' => $p->user_id,
            'penulis' => $p->penulis,
            'kampus' => $p->kampus,
            'kota' => $p->kota,
            'prodi' => $p->prodi,
            'scope' => $p->scope,
            'jenis' => $p->jenis ?? Post::JENIS_DISKUSI,
            'topik' => $p->topik,
            'jawaban_terbaik_id' => $p->jawaban_terbaik_id !== null ? (int) $p->jawaban_terbaik_id : null,
            'terjawab' => $p->jawaban_terbaik_id !== null,
            'konten' => $p->konten,
            'foto' => $p->foto,
            'video' => $p->video,
            'lokasi' => $p->lokasi,
            'lokasi_nama' => $p->lokasi_nama,
            'suka' => $p->suka,
            'komentar' => $p->komentar,
            'waktu' => $p->created_at->diffForHumans(),
            'dibuat' => $p->created_at->timestamp,
            'disukai' => in_array($p->id, $konteks['disukai'], true),
            'disimpan' => in_array($p->id, $konteks['disimpan'], true),
            'lencana' => $konteks['lencana'][$p->user_id] ?? [],
        ];
    }

    /**
     * Semua event dari database, dalam bentuk yang dipakai tampilan dan feed.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function events(): array
    {
        $pengguna = self::penggunaLogin();
        $idDisukai = $pengguna
            ? $pengguna->eventDisukai()->pluck('events.id')->all()
            : [];

        return Event::query()
            ->get()
            ->map(fn (Event $e) => self::formatEvent($e, $idDisukai))
            ->all();
    }

    /**
     * @param  array<int, int>  $idDisukai
     * @return array<string, mixed>
     */
    private static function formatEvent(Event $e, array $idDisukai): array
    {
        return [
            'id' => $e->id,
            'user_id' => $e->user_id,
            'penulis' => $e->penulis,
            'penyelenggara' => $e->penyelenggara,
            'kampus' => $e->kampus,
            'kota' => $e->kota,
            'kategori' => $e->kategori,
            'scope' => $e->scope,
            'judul' => $e->judul,
            'tanggal' => $e->tanggal->format('Y-m-d'),
            'tanggal_selesai' => $e->tanggal_selesai?->format('Y-m-d'),
            'waktu' => $e->waktu,
            'lokasi' => $e->lokasi,
            'lokasi_url' => $e->lokasi_url,
            'biaya' => $e->biaya,
            'deskripsi' => $e->deskripsi,
            'foto' => $e->foto,
            'video' => $e->video,
            'status' => $e->status,
            'suka' => $e->suka,
            'komentar' => $e->komentar,
            'dibuat' => $e->created_at->timestamp,
            'disukai' => in_array($e->id, $idDisukai, true),
        ];
    }

    public static function feed(Request $request, ?string $scope = null): array
    {
        $items = [];

        foreach (self::filterPosts(self::posts(), $request, $scope) as $p) {
            $items[] = self::itemPost($p);
        }

        foreach (self::eventFeed($request, $scope) as $e) {
            $items[] = self::itemEvent($e);
        }

        $terbaru = $request->query('urut') === 'terbaru';

        usort($items, function ($a, $b) use ($terbaru) {
            if ($terbaru) {
                return $b['dibuat'] <=> $a['dibuat'];
            }

            if ($b['skor'] !== $a['skor']) {
                return $b['skor'] <=> $a['skor'];
            }

            return $b['dibuat'] <=> $a['dibuat'];
        });

        return $items;
    }

    /**
     * Mengambil satu batch feed untuk infinite scroll. Postingan diambil langsung dari
     * database per batch (keyset pagination) sehingga tidak perlu memuat seluruh tabel,
     * sedangkan event digabung dari daftar yang memang kecil.
     *
     * @return array{items: array<int, array<string, mixed>>, kursor: ?string}
     */
    public static function feedHalaman(Request $request, ?string $scope, int $batas, ?string $kursor = null): array
    {
        $terbaru = $request->query('urut') === 'terbaru';
        $posisi = self::bacaKursor($kursor);

        $postingan = self::postinganSetelah($request, $scope, $terbaru, $posisi, $batas + 1);

        $event = array_values(array_filter(
            self::eventFeed($request, $scope),
            fn ($e) => $posisi === null || self::urutan(self::itemEvent($e), $terbaru) < $posisi,
        ));

        $gabungan = array_merge(
            array_map(fn (array $p) => self::itemPost($p), $postingan),
            array_map(fn (array $e) => self::itemEvent($e), $event),
        );

        usort($gabungan, fn ($a, $b) => self::urutan($b, $terbaru) <=> self::urutan($a, $terbaru));

        $halaman = array_slice($gabungan, 0, $batas);
        $masihAdaLanjutan = count($gabungan) > $batas;

        return [
            'items' => $halaman,
            'kursor' => $masihAdaLanjutan
                ? self::tulisKursor(self::urutan($halaman[array_key_last($halaman)], $terbaru))
                : null,
        ];
    }

    /**
     * Postingan yang berada setelah posisi kursor, sudah terurut dan dibatasi sebanyak $jumlah.
     *
     * @param  array{0: int, 1: int, 2: int, 3: int}|null  $posisi
     * @return array<int, array<string, mixed>>
     */
    private static function postinganSetelah(Request $request, ?string $scope, bool $terbaru, ?array $posisi, int $jumlah): array
    {
        $pengguna = self::penggunaLogin();
        $query = Post::query();

        if ($scope) {
            $query->where('scope', $scope);

            if ($pengguna && $scope === 'Kota' && $pengguna->kota) {
                $query->where('kota', $pengguna->kota);
            }
            if ($pengguna && $scope === 'Kampus' && $pengguna->kampus) {
                $query->where('kampus', $pengguna->kampus);
            }
        }

        if ($request->boolean('hanya_prodi') && $pengguna?->prodi) {
            $query->where('prodi', $pengguna->prodi);
        }

        $tanyaJawab = self::filterTanyaJawab($request);
        if ($tanyaJawab['topik']) {
            $query->where('topik', $tanyaJawab['topik']);
        }
        if ($tanyaJawab['pertanyaan']) {
            $query->where('jenis', Post::JENIS_PERTANYAAN);
        }
        if ($tanyaJawab['belum_terjawab']) {
            $query->whereNull('jawaban_terbaik_id');
        }

        // Filter mengikuti: hanya postingan dari akun yang diikuti pengguna login
        if (self::filterMengikuti($request) && $pengguna) {
            $query->whereIn('user_id', $pengguna->mengikuti()->pluck('users.id')->all());
        }

        // Filter media: tampilkan hanya postingan yang memiliki foto dan/atau video
        $jenisMedia = self::filterMedia($request);
        if ($jenisMedia !== []) {
            $query->where(function (Builder $w) use ($jenisMedia): void {
                foreach ($jenisMedia as $kolom) {
                    $w->orWhere(fn (Builder $s) => $s->whereNotNull($kolom)->where($kolom, '!=', ''));
                }
            });
        }

        $q = strtolower(trim((string) $request->query('q', '')));
        if ($q !== '') {
            $query->where(function (Builder $w) use ($q): void {
                $pola = '%'.$q.'%';
                $w->whereRaw('LOWER(konten) LIKE ?', [$pola])
                    ->orWhereRaw('LOWER(penulis) LIKE ?', [$pola])
                    ->orWhereRaw('LOWER(kampus) LIKE ?', [$pola]);
            });
        }

        if ($posisi !== null) {
            [$skorPos, $dibuatPos, $rankPos, $idPos] = $posisi;
            $waktuPos = Carbon::createFromTimestamp($dibuatPos);

            $query->where(function (Builder $w) use ($terbaru, $skorPos, $waktuPos, $rankPos, $idPos): void {
                $sejajarSkor = fn (Builder $s): Builder => $terbaru
                    ? $s
                    : $s->whereRaw('(suka + komentar) = ?', [$skorPos]);

                if (! $terbaru) {
                    $w->whereRaw('(suka + komentar) < ?', [$skorPos]);
                }

                $w->orWhere(fn (Builder $s) => $sejajarSkor($s)->where('created_at', '<', $waktuPos));

                if ($rankPos === 1) {
                    $w->orWhere(fn (Builder $s) => $sejajarSkor($s)
                        ->where('created_at', $waktuPos)
                        ->where('id', '<', $idPos));
                }
            });
        }

        if ($terbaru) {
            $query->orderByDesc('created_at')->orderByDesc('id');
        } else {
            $query->orderByRaw('(suka + komentar) DESC')->orderByDesc('created_at')->orderByDesc('id');
        }

        $daftar = $query->limit($jumlah)->get();

        $konteks = self::konteksUntuk($daftar, $pengguna);

        return $daftar
            ->map(fn (Post $p) => self::formatPost($p, $konteks))
            ->all();
    }

    /**
     * Event yang lolos filter, sama seperti perilaku feed sebelumnya.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function eventFeed(Request $request, ?string $scope): array
    {
        // Event disembunyikan saat filter "prodi saya" atau "mengikuti" aktif, karena event tidak punya prodi maupun pengikut
        if ($request->boolean('hanya_prodi') || self::filterMengikuti($request)) {
            return [];
        }

        // Event tidak punya topik maupun status jawaban, jadi disembunyikan saat filter tanya-jawab aktif
        $tanyaJawab = self::filterTanyaJawab($request);
        if ($tanyaJawab['topik'] || $tanyaJawab['pertanyaan']) {
            return [];
        }

        $jenisMedia = self::filterMedia($request);

        return array_values(array_filter(
            self::filterEvents(self::events(), $request),
            fn ($e) => self::sesuaiLingkupEvent($e, $scope)
                && self::sesuaiForum($e, $scope)
                && self::punyaMedia($e, $jenisMedia)
        ));
    }

    /**
     * Filter tanya-jawab pada feed: ?topik=kos, ?pertanyaan=1, ?belum_terjawab=1.
     * Topik di luar daftar diabaikan. "Belum terjawab" otomatis hanya untuk pertanyaan.
     *
     * @return array{topik: ?string, pertanyaan: bool, belum_terjawab: bool}
     */
    public static function filterTanyaJawab(Request $request): array
    {
        $topik = (string) $request->query('topik', '');
        $belumTerjawab = $request->boolean('belum_terjawab');

        return [
            'topik' => in_array($topik, config('akademik.topik', []), true) ? $topik : null,
            'pertanyaan' => $belumTerjawab || $request->boolean('pertanyaan'),
            'belum_terjawab' => $belumTerjawab,
        ];
    }

    /**
     * Jenis media yang dipilih pada filter feed (parameter ?media=foto, video, atau foto,video).
     * Nilai di luar daftar diabaikan; hasil kosong berarti filter media tidak aktif.
     *
     * @return array<int, string>
     */
    public static function filterMedia(Request $request): array
    {
        $dipilih = array_map('trim', explode(',', strtolower((string) $request->query('media', ''))));

        return array_values(array_intersect(['foto', 'video'], $dipilih));
    }

    /**
     * Apakah item memiliki salah satu jenis media yang dipilih. Tanpa pilihan, semua item lolos.
     *
     * @param  array<string, mixed>  $item
     * @param  array<int, string>  $jenisMedia
     */
    private static function punyaMedia(array $item, array $jenisMedia): bool
    {
        if ($jenisMedia === []) {
            return true;
        }

        foreach ($jenisMedia as $kolom) {
            if (! empty($item[$kolom])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Postingan yang disimpan pengguna, dari yang paling baru disimpan.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function postsDisimpan(\App\Models\User $pengguna): array
    {
        $daftar = $pengguna->postsDisimpan()->orderByPivot('created_at', 'desc')->get();
        $konteks = self::konteksUntuk($daftar, $pengguna);

        return $daftar
            ->map(fn (Post $p) => self::formatPost($p, $konteks))
            ->all();
    }

    /**
     * Filter "mengikuti" pada feed (?mengikuti=1). Hanya berlaku untuk pengguna yang sudah login.
     */
    public static function filterMengikuti(Request $request): bool
    {
        return $request->boolean('mengikuti') && Auth::check();
    }

    /**
     * Data pengguna yang dibutuhkan kartu postingan, diambil sekaligus untuk satu daftar
     * agar tidak ada kueri berulang untuk setiap kartu.
     *
     * @param  \Illuminate\Support\Collection<int, Post>  $daftar
     * @return array{disukai: array<int, int>, disimpan: array<int, int>, lencana: array<int, array<int, array{topik: string, jumlah: int}>>}
     */
    private static function konteksUntuk(\Illuminate\Support\Collection $daftar, ?\App\Models\User $pengguna): array
    {
        $idPost = $daftar->pluck('id')->all();

        return [
            'disukai' => $pengguna
                ? $pengguna->postsDisukai()->whereIn('posts.id', $idPost)->pluck('posts.id')->all()
                : [],
            'disimpan' => $pengguna
                ? $pengguna->postsDisimpan()->whereIn('posts.id', $idPost)->pluck('posts.id')->all()
                : [],
            'lencana' => \App\Models\User::lencanaTopikUntukBanyak($daftar->pluck('user_id')->all()),
        ];
    }

    /** @return array<string, mixed> */
    private static function itemPost(array $p): array
    {
        return [
            'tipe' => 'post',
            'data' => $p,
            'skor' => $p['suka'] + $p['komentar'],
            'dibuat' => $p['dibuat'],
        ];
    }

    /** @return array<string, mixed> */
    private static function itemEvent(array $e): array
    {
        return [
            'tipe' => 'event',
            'data' => $e,
            'skor' => $e['suka'] + $e['komentar'],
            'dibuat' => $e['dibuat'],
        ];
    }

    /**
     * Kunci urutan total: skor, waktu buat, jenis (postingan lebih dulu), lalu id.
     * Dipakai bersama oleh pengurutan dan kursor agar hasil halaman tidak tumpang tindih.
     *
     * @param  array<string, mixed>  $item
     * @return array{0: int, 1: int, 2: int, 3: int}
     */
    private static function urutan(array $item, bool $terbaru): array
    {
        return [
            $terbaru ? 0 : $item['skor'],
            $item['dibuat'],
            $item['tipe'] === 'post' ? 1 : 0,
            $item['data']['id'],
        ];
    }

    /** @return array{0: int, 1: int, 2: int, 3: int}|null */
    private static function bacaKursor(?string $kursor): ?array
    {
        if (! $kursor) {
            return null;
        }

        $data = json_decode((string) base64_decode($kursor, true), true);

        if (! is_array($data) || count($data) !== 4) {
            return null;
        }

        foreach ($data as $nilai) {
            if (! is_int($nilai)) {
                return null;
            }
        }

        return array_values($data);
    }

    /** @param  array{0: int, 1: int, 2: int, 3: int}  $urutan */
    private static function tulisKursor(array $urutan): string
    {
        return base64_encode(json_encode($urutan));
    }

    /**
     * Cek apakah postingan atau event berada di kota (forum kota) atau kampus (forum kampus)
     * yang sama dengan pengguna yang sedang login. Tamu dan pengguna tanpa data tersebut tidak difilter.
     *
     * @param  array<string, mixed>  $item
     */
    public static function sesuaiForum(array $item, ?string $scope): bool
    {
        $pengguna = self::penggunaLogin();

        if (! $scope || ! $pengguna) {
            return true;
        }

        if ($scope === 'Kota') {
            return ! $pengguna->kota || ($item['kota'] ?? null) === $pengguna->kota;
        }

        return ! $pengguna->kampus || ($item['kampus'] ?? null) === $pengguna->kampus;
    }

    /**
     * Jika tanggal selesai sama dengan tanggal mulai (atau hanya satu hari), jam selesai harus setelah jam mulai.
     */
    public static function waktuTidakMundur(string $tanggal, ?string $tanggalSelesai, string $waktu): bool
    {
        if (! preg_match('/^(\d{2})\.(\d{2})\s*-\s*(\d{2})\.(\d{2})/', $waktu, $cocok)) {
            return true;
        }

        if (! empty($tanggalSelesai) && $tanggalSelesai !== $tanggal) {
            return true;
        }

        return ((int) $cocok[3] * 60 + (int) $cocok[4]) > ((int) $cocok[1] * 60 + (int) $cocok[2]);
    }

    /**
     * Event Umum tampil di beranda dan kedua forum. Event Kampus hanya tampil di Forum Kampus.
     *
     * @param  array<string, mixed>  $event
     */
    public static function sesuaiLingkupEvent(array $event, ?string $scope): bool
    {
        if (($event['scope'] ?? 'Umum') === 'Kampus') {
            return $scope === 'Kampus';
        }

        return true;
    }

    public static function daftarProdi(): array
    {
        return config('akademik.prodi');
    }

    /**
     * Kunci topik tanya-jawab (label ada di lang dengan awalan tj_topik_).
     *
     * @return array<int, string>
     */
    public static function daftarTopik(): array
    {
        return config('akademik.topik', []);
    }

    public static function daftarKota(): array
    {
        return \App\Models\Kota::orderBy('nama')->pluck('nama')->all();
    }

    public static function daftarKampus(): array
    {
        return \App\Models\Kampus::orderBy('nama')->pluck('nama')->all();
    }

    public static function filterPosts(array $posts, Request $request, ?string $scope = null): array
    {
        $q = strtolower(trim((string) $request->query('q', '')));
        $prodiSaya = $request->boolean('hanya_prodi') ? self::penggunaLogin()?->prodi : null;
        $urut = $request->query('urut', 'teramai');
        $jenisMedia = self::filterMedia($request);
        $tanyaJawab = self::filterTanyaJawab($request);

        $hasil = array_values(array_filter($posts, function ($p) use ($q, $prodiSaya, $scope, $jenisMedia, $tanyaJawab) {
            if ($scope && $p['scope'] !== $scope) {
                return false;
            }
            if ($tanyaJawab['topik'] && ($p['topik'] ?? null) !== $tanyaJawab['topik']) {
                return false;
            }
            if ($tanyaJawab['pertanyaan'] && ($p['jenis'] ?? Post::JENIS_DISKUSI) !== Post::JENIS_PERTANYAAN) {
                return false;
            }
            if ($tanyaJawab['belum_terjawab'] && ! empty($p['terjawab'])) {
                return false;
            }
            if (! self::punyaMedia($p, $jenisMedia)) {
                return false;
            }
            if (! self::sesuaiForum($p, $scope)) {
                return false;
            }
            if ($prodiSaya && $p['prodi'] !== $prodiSaya) {
                return false;
            }
            if ($q !== '') {
                $teks = strtolower($p['konten'].' '.$p['penulis'].' '.$p['kampus']);
                if (! str_contains($teks, $q)) {
                    return false;
                }
            }

            return true;
        }));

        if ($urut === 'terbaru') {
            usort($hasil, fn ($a, $b) => ($b['dibuat'] ?? 0) <=> ($a['dibuat'] ?? 0));
        } else {
            // Default: 'teramai' diurutkan berdasarkan jumlah suka (like) dan komentar (balasan)
            usort($hasil, function ($a, $b) {
                $skorA = ($a['suka'] ?? 0) + ($a['komentar'] ?? 0);
                $skorB = ($b['suka'] ?? 0) + ($b['komentar'] ?? 0);

                if ($skorB !== $skorA) {
                    return $skorB <=> $skorA;
                }

                return ($b['dibuat'] ?? 0) <=> ($a['dibuat'] ?? 0);
            });
        }

        return $hasil;
    }

    /**
     * Cakupan event di halaman Event:
     * - Umum: semua event Umum dari kampus dan kota mana pun.
     * - Kampus: hanya event Kampus dari kampus yang sama dengan pengguna.
     * - Kosong (Umum & Kampus): gabungan keduanya.
     *
     * @param  array<string, mixed>  $event
     */
    public static function sesuaiCakupanEvent(array $event, ?string $scope, ?\App\Models\User $pengguna): bool
    {
        $adalahKampus = ($event['scope'] ?? 'Umum') === 'Kampus';

        if ($scope === 'Umum' && $adalahKampus) {
            return false;
        }
        if ($scope === 'Kampus' && ! $adalahKampus) {
            return false;
        }
        if (! $adalahKampus) {
            return true;
        }

        return $pengguna !== null
            && filled($pengguna->kampus)
            && ($event['kampus'] ?? null) === $pengguna->kampus;
    }

    public static function filterEvents(array $events, Request $request): array
    {
        $q = strtolower(trim((string) $request->query('q', '')));
        $kategori = $request->query('kategori');
        $scope = $request->query('scope');
        $pengguna = self::penggunaLogin();

        $hasil = array_values(array_filter($events, function ($e) use ($q, $kategori, $scope, $pengguna) {
            if ($kategori && $e['kategori'] !== $kategori) {
                return false;
            }
            if (! self::sesuaiCakupanEvent($e, $scope, $pengguna)) {
                return false;
            }
            if ($q !== '') {
                $teks = strtolower($e['judul'].' '.$e['penyelenggara'].' '.$e['deskripsi']);
                if (! str_contains($teks, $q)) {
                    return false;
                }
            }

            return true;
        }));

        usort($hasil, fn ($a, $b) => strcmp($a['tanggal'], $b['tanggal']));

        return $hasil;
    }
}