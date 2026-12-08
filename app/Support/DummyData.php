<?php

namespace App\Support;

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

    public static function komentar(int $id): array
    {
        $semua = [
            1 => [
                ['penulis' => 'Dimas_Frontend', 'isi' => 'Saya bisa ikut, sudah pernah pakai Vue dan Tailwind untuk tugas kelompok.', 'waktu' => '1 jam lalu'],
                ['penulis' => 'Nadia_TI', 'isi' => 'Hackathonnya online atau offline? Lokasinya di mana ya?', 'waktu' => '45 menit lalu'],
            ],
            2 => [
                ['penulis' => 'Fajar_Elektro', 'isi' => 'Coba cek toko elektronik di sekitar Jalan Soekarno Hatta, biasanya stok ESP32 lebih lengkap.', 'waktu' => '2 jam lalu'],
            ],
            3 => [
                ['penulis' => 'Kevin_Manajemen', 'isi' => 'Dosennya tegas tapi jelas. Tugas dikumpulkan tepat waktu dan rapi, itu sudah cukup.', 'waktu' => '4 jam lalu'],
            ],
        ];

        return $semua[$id] ?? [];
    }

    /** Waktu upload dummy (dalam jam yang lalu) */
    private static function waktuDasar(): array
    {
        return [
            'post' => [1 => 2, 2 => 3, 3 => 5, 4 => 24],
            'event' => [1 => 48, 2 => 72, 3 => 96, 4 => 120],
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

    public static function jumlahKomentar(string $tipe, int $id): int
    {
        $dasar = $tipe === 'post' ? self::komentar($id) : self::komentarEvent($id);
        $sesi = session($tipe === 'post' ? "komentar.$id" : "komentar_event.$id", []);

        return count($dasar) + count($sesi);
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
        $idDisukai = $pengguna
            ? $pengguna->postsDisukai()->pluck('posts.id')->all()
            : [];

        return Post::query()
            ->latest()
            ->get()
            ->map(fn (Post $p) => self::formatPost($p, $idDisukai))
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
    $idDisukai = $pengguna
        ? $pengguna->postsDisukai()->where('posts.id', $id)->pluck('posts.id')->all()
        : [];

    return self::formatPost($post, $idDisukai);
}

    /**
     * @param  array<int, int>  $idDisukai
     * @return array<string, mixed>
     */
    private static function formatPost(Post $p, array $idDisukai): array
    {
        return [
            'id' => $p->id,
            'user_id' => $p->user_id,
            'penulis' => $p->penulis,
            'kampus' => $p->kampus,
            'kota' => $p->kota,
            'prodi' => $p->prodi,
            'scope' => $p->scope,
            'konten' => $p->konten,
            'foto' => $p->foto,
            'video' => $p->video,
            'lokasi' => $p->lokasi,
            'lokasi_nama' => $p->lokasi_nama,
            'suka' => $p->suka,
            'komentar' => $p->komentar,
            'waktu' => $p->created_at->diffForHumans(),
            'dibuat' => $p->created_at->timestamp,
            'disukai' => in_array($p->id, $idDisukai, true),
        ];
    }

    public static function events(): array
    {
        $disukai = session('disukai_event', []);
        $jamDasar = self::waktuDasar()['event'];
        $edits = session('events_edit', []);

        $semua = array_merge(self::eventsDasar(), session('events_baru', []));

        $dihapus = session('events_dihapus', []);

        $terproses = array_map(function ($e) use ($disukai, $jamDasar, $edits) {
            if (isset($edits[$e['id']])) {
                $e = array_merge($e, $edits[$e['id']]);
            }
            $e['dibuat'] ??= time() - ($jamDasar[$e['id']] ?? 0) * 3600;
            $e['kota'] ??= 'Malang';
            $e['status'] ??= 'Dibuka';
            $e['suka'] = in_array($e['id'], $disukai, true) ? 1 : ($e['suka'] ?? 0);
            $e['komentar'] = self::jumlahKomentar('event', $e['id']);

            return $e;
        }, $semua);

        return array_values(array_filter($terproses, fn (array $e): bool => ! in_array($e['id'], $dihapus, true)));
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

        $idDisukai = $pengguna
            ? $pengguna->postsDisukai()->whereIn('posts.id', $daftar->pluck('id'))->pluck('posts.id')->all()
            : [];

        return $daftar
            ->map(fn (Post $p) => self::formatPost($p, $idDisukai))
            ->all();
    }

    /**
     * Event yang lolos filter, sama seperti perilaku feed sebelumnya.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function eventFeed(Request $request, ?string $scope): array
    {
        // Event disembunyikan saat filter "prodi saya" aktif, karena event tidak punya prodi
        if ($request->boolean('hanya_prodi')) {
            return [];
        }

        return array_values(array_filter(
            self::filterEvents(self::events(), $request),
            fn ($e) => self::sesuaiLingkupEvent($e, $scope) && self::sesuaiForum($e, $scope)
        ));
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

    public static function komentarEvent(int $id): array
    {
        $semua = [
            1 => [
                ['penulis' => 'Rizky_Informatika', 'isi' => 'Apakah sertifikat diberikan untuk peserta yang hadir penuh?', 'waktu' => '3 jam lalu'],
            ],
            2 => [
                ['penulis' => 'Ayu_Sastra', 'isi' => 'Untuk lomba ini, apakah boleh tim beranggotakan dua orang?', 'waktu' => '1 jam lalu'],
            ],
            3 => [
                ['penulis' => 'Dina_Komunikasi', 'isi' => 'Kamera pinjamannya tipe apa ya? Perlu bawa memory card sendiri?', 'waktu' => '5 jam lalu'],
            ],
            4 => [],
        ];

        return $semua[$id] ?? [];
    }

    public static function eventsDasar(): array
    {
        return [
            [
                'id' => 1,
                'judul' => 'Seminar Nasional Kecerdasan Buatan',
                'penyelenggara' => 'HMIF Universitas Brawijaya',
                'kampus' => 'Universitas Brawijaya',
                'kategori' => 'Seminar',
                'scope' => 'Kampus',
                'tanggal' => '2026-11-05',
                'waktu' => '08.00 - 12.00 WIB',
                'lokasi' => 'Gedung Teknik Informatika, Malang',
                'biaya' => 'Gratis',
                'deskripsi' => 'Seminar tentang penerapan AI di dunia kerja dan riset kampus, dengan pembicara dari industri.',
            ],
            [
                'id' => 2,
                'judul' => 'Lomba Karya Tulis Ilmiah Nasional',
                'penyelenggara' => 'UIN Maulana Malik Ibrahim',
                'kampus' => 'UIN Maulana Malik Ibrahim',
                'kategori' => 'Lomba',
                'scope' => 'Umum',
                'tanggal' => '2026-11-12',
                'waktu' => 'Sepanjang hari',
                'lokasi' => 'Kota Malang (daring dan luring)',
                'biaya' => 'Rp 50.000',
                'deskripsi' => 'Lomba KTI terbuka untuk mahasiswa seluruh Indonesia dengan tema pendidikan dan teknologi.',
            ],
            [
                'id' => 3,
                'judul' => 'Workshop Fotografi Dasar',
                'penyelenggara' => 'UKM Fotografi Universitas Negeri Malang',
                'kampus' => 'Universitas Negeri Malang',
                'kategori' => 'Workshop',
                'scope' => 'Kampus',
                'tanggal' => '2026-11-20',
                'waktu' => '13.00 - 16.00 WIB',
                'lokasi' => 'Aula FIK UM',
                'biaya' => 'Rp 25.000',
                'deskripsi' => 'Pengenalan komposisi, eksposur, dan teknik dasar fotografi. Kamera dipinjamkan untuk peserta pemula.',
            ],
        ];
    }

    public static function daftarProdi(): array
    {
        return config('akademik.prodi');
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

        $hasil = array_values(array_filter($posts, function ($p) use ($q, $prodiSaya, $scope) {
            if ($scope && $p['scope'] !== $scope) {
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

    public static function filterEvents(array $events, Request $request): array
    {
        $q = strtolower(trim((string) $request->query('q', '')));
        $kategori = $request->query('kategori');
        $scope = $request->query('scope');

        $hasil = array_values(array_filter($events, function ($e) use ($q, $kategori, $scope) {
            if ($kategori && $e['kategori'] !== $kategori) {
                return false;
            }
            if ($scope && $e['scope'] !== $scope) {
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