<?php

namespace Database\Seeders;

use App\Models\KomentarPost;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\Support\BankKonten;
use Database\Seeders\Support\BuatKomentarBertingkat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    use BuatKomentarBertingkat;

    private const JUMLAH_POSTINGAN = 500;

    public function run(): void
    {
        // Hanya mahasiswa yang punya kampus dan kota; akun admin dibuat migrasi tanpa keduanya
        $pengguna = User::whereNotNull('kota')->whereNotNull('kampus')->get();
        $idPengguna = $pengguna->pluck('id')->all();

        DB::transaction(function () use ($pengguna, $idPengguna) {
            foreach (range(1, self::JUMLAH_POSTINGAN) as $nomor) {
                $penulis = $pengguna->random();
                $scope = random_int(1, 100) <= 55 ? 'Kampus' : 'Kota';
                $waktuBuat = now()->subMinutes(random_int(1, 90 * 24 * 60));

                // Postingan dan komentarnya dibuat sebagai satu utas agar saling terhubung
                $utas = BankKonten::utasPost($scope, $penulis->kota, $penulis->kampus);

                $post = Post::factory()->oleh($penulis)->make();
                $post->scope = $scope;
                $post->konten = $utas['konten'];
                [$post->lokasi, $post->lokasi_nama] = BankKonten::lokasiPost($penulis->kota, $penulis->kampus);
                $post->suka = 0;
                $post->komentar = 0;
                $post->dari_seed = true;

                // Konten berbentuk pertanyaan dijadikan postingan tanya-jawab lengkap dengan topiknya
                if (str_contains($post->konten, '?')) {
                    $post->jenis = Post::JENIS_PERTANYAAN;
                    $post->topik = $this->tebakTopik($post->konten);
                }

                $post->created_at = $waktuBuat;
                $post->updated_at = $waktuBuat;
                $post->save();

                $this->isiInteraksi($post, $idPengguna, $waktuBuat, $utas['komentar']);
                $this->tandaiJawabanAcak($post);
            }
        });
    }

    /** Sebagian pertanyaan diberi jawaban terbantu dari balasan utama orang lain. */
    private function tandaiJawabanAcak(Post $post): void
    {
        if (! $post->adalahPertanyaan() || random_int(1, 100) > 40) {
            return;
        }

        $jawaban = KomentarPost::where('post_id', $post->id)
            ->whereNull('induk_id')
            ->where('user_id', '!=', $post->user_id)
            ->orderBy('id')
            ->first();

        if ($jawaban) {
            $post->forceFill(['jawaban_terbaik_id' => $jawaban->id])->save();
        }
    }

    /** Menebak topik dari kata kunci; null jika tidak ada yang cocok. */
    private function tebakTopik(string $konten): ?string
    {
        $kataKunci = [
            'beasiswa' => ['beasiswa', 'kip'],
            'keuangan' => ['ukt', 'biaya kuliah', 'cicil'],
            'kos' => ['kos', 'kontrakan', 'asrama'],
            'magang' => ['magang', 'internship', 'lowongan', 'cv'],
            'organisasi' => ['ukm', 'organisasi', 'himpunan', 'bem'],
            'lomba' => ['lomba', 'hackathon', 'kompetisi'],
            'kesehatan' => ['kesehatan', 'klinik', 'konseling', 'stres'],
            'kuliner' => ['makan', 'kuliner', 'warung', 'kantin'],
            'transportasi' => ['angkot', 'parkir', 'kereta', 'bus'],
            'akademik' => ['krs', 'dosen', 'skripsi', 'sks', 'mata kuliah', 'semester', 'tugas'],
        ];

        $teks = mb_strtolower($konten);

        foreach ($kataKunci as $topik => $daftar) {
            foreach ($daftar as $kata) {
                if (preg_match('/\b'.preg_quote($kata, '/').'\b/u', $teks)) {
                    return $topik;
                }
            }
        }

        return null;
    }

    /** Suka dan komentar bertingkat untuk satu postingan, lalu penghitungnya diperbarui. */
    private function isiInteraksi(Post $post, array $idPengguna, Carbon $waktuBuat, array $komentar): void
    {
        $peserta = collect($idPengguna)->shuffle()->take(BankKonten::jumlahLike(count($idPengguna)))->all();

        if ($peserta) {
            DB::table('post_likes')->insert(array_map(fn (int $id) => [
                'user_id' => $id,
                'post_id' => $post->id,
                'created_at' => $waktuBuat,
                'updated_at' => $waktuBuat,
            ], $peserta));
        }

        $total = $this->simpanUtas(
            fn (array $data) => $this->simpanKomentar($post, $data),
            $idPengguna,
            $waktuBuat,
            $komentar,
        );

        $post->suka = count($peserta);
        $post->komentar = $total;
        $post->save();
    }

    private function simpanKomentar(Post $post, array $data): int
    {
        $komentar = new KomentarPost([
            'post_id' => $post->id,
            'induk_id' => $data['induk_id'],
            'user_id' => $data['user_id'],
            'isi' => $data['isi'],
        ]);
        $komentar->created_at = $data['waktu'];
        $komentar->updated_at = $data['waktu'];
        $komentar->save();

        return $komentar->id;
    }
}
