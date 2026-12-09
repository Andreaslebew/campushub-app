<?php

namespace App\Console\Commands;

use Database\Seeders\Support\BankKonten;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Membuat utas postingan dan event lengkap dengan komentar dan balasannya memakai Groq.
 * Setiap utas dibuat sebagai satu kesatuan, lalu disimpan ke database/seeders/data/konten.json
 * setelah setiap batch. Jika kuota harian habis, perintah berhenti dan bisa dilanjutkan keesokan harinya.
 */
class GenerateKontenAi extends Command
{
    protected $signature = 'konten:ai
        {--post=500 : Target jumlah utas postingan}
        {--event=100 : Target jumlah utas event}
        {--per-permintaan=5 : Jumlah utas dalam satu permintaan}';

    protected $description = 'Membuat utas postingan dan event beserta komentar dan balasannya dengan AI Groq';

    /** Batas token per menit untuk model ini sekitar 8K, jadi permintaan diberi jeda. */
    private const JEDA_DETIK = 30;

    private const MAKS_PERCOBAAN = 4;

    private const MAKS_KOSONG_BERTURUT = 3;

    private const KATEGORI = ['Seminar', 'Lomba', 'Workshop', 'Webinar', 'Pameran', 'Olahraga', 'Sosial', 'Musik', 'Karier', 'Diskusi'];

    private const ATURAN = <<<'TEKS'
Aturan penulisan:
- Tulis seperti mahasiswa sungguhan di forum: santai, singkat, boleh pakai kata seperti nih, sih, kak, dong, gimana, tapi tetap mudah dipahami. Jangan terjemahan kaku dan jangan kalimat formal berlebihan.
- Komentar utama harus menanggapi detail spesifik dari postingan atau event itu, misalnya waktu, tempat, syarat, masalah, atau pertanyaan yang diajukan. Jangan kalimat umum yang bisa ditempel ke postingan mana pun.
- Balasan harus menanggapi langsung komentar induknya: menjawab pertanyaan, menambah informasi, atau menyanggah dengan alasan. Jangan balasan generik seperti "setuju" atau "terima kasih" saja.
- Balasan dari balasan tetap nyambung dengan rantai di atasnya.
- Jangan ada dua komentar atau balasan yang sama atau hampir sama dalam satu utas.
- Jika menyebut nama kampus atau kota, tulis {kampus} atau {kota}. Jangan tulis nama asli kampus atau kota.
- Panjang postingan 40 sampai 250 karakter, komentar dan balasan 15 sampai 200 karakter.
- Setiap utas punya 1 sampai 4 komentar utama. Sebagian punya balasan, dan balasan boleh punya balasan lagi sampai tiga tingkat.
TEKS;

    private const CONTOH_POST = <<<'TEKS'
{"konten":"Ada yang tahu KRS semester ini sudah dibuka belum? Dari tadi pagi portalnya masih error terus.","komentar":[{"isi":"Sudah dibuka dari kemarin sore kok, mungkin servernya lagi penuh. Coba lagi agak malam.","balasan":[{"isi":"Saya coba jam sembilan malam tadi, masih error juga. Berarti bukan karena jam ya.","balasan":[{"isi":"Coba pakai browser lain atau hapus cache, biasanya itu yang bikin portal error.","balasan":[]}]}]},{"isi":"Hati-hati, batas akhir KRS tinggal dua hari. Kalau tetap error, lapor langsung ke bagian akademik ya.","balasan":[]}]}
TEKS;

    private const CONTOH_EVENT = <<<'TEKS'
{"judul":"Webinar Karier Data Analyst untuk Mahasiswa","kategori":"Webinar","deskripsi":"Sesi berbagi pengalaman dari praktisi data, termasuk tips menyusun portofolio. Peserta mendapat sertifikat digital setelah acara selesai.","komentar":[{"isi":"Ini gratis atau berbayar? Sertifikatnya dikirim lewat email atau harus download sendiri?","balasan":[{"isi":"Gratis kok. Sertifikatnya dikirim ke email yang didaftarkan sekitar tiga hari setelah acara.","balasan":[]}]}]}
TEKS;

    public function handle(): int
    {
        $key = config('konten.ai.api_key');

        if (! $key) {
            $this->error('GROQ_API_KEY belum diisi di .env.');

            return self::FAILURE;
        }

        $berkas = database_path('seeders/data/konten.json');
        $data = is_file($berkas) ? (json_decode((string) file_get_contents($berkas), true) ?: []) : [];
        $data['utas_post'] = array_values($data['utas_post'] ?? []);
        $data['utas_event'] = array_values($data['utas_event'] ?? []);

        $target = [
            'utas_post' => (int) $this->option('post'),
            'utas_event' => (int) $this->option('event'),
        ];

        try {
            foreach ($target as $jenis => $jumlah) {
                $this->info('Membuat '.$jenis.' sampai '.$jumlah.' utas...');
                $kosong = 0;

                while (count($data[$jenis]) < $jumlah) {
                    $n = min((int) $this->option('per-permintaan'), $jumlah - count($data[$jenis]));
                    $baru = $this->minta($key, $jenis, $n);

                    if ($baru === []) {
                        if (++$kosong >= self::MAKS_KOSONG_BERTURUT) {
                            throw new \RuntimeException("Tiga permintaan berturut-turut tidak menghasilkan utas valid untuk {$jenis}.");
                        }

                        continue;
                    }

                    $kosong = 0;
                    $data[$jenis] = $this->gabung($data[$jenis], $baru, $jenis);
                    $this->simpan($berkas, $data);
                    $this->line(sprintf('  %s: %d/%d', $jenis, count($data[$jenis]), $jumlah));
                }
            }
        } catch (\RuntimeException $e) {
            // Progres sudah tersimpan setelah setiap batch, jadi tidak perlu mulai dari awal
            $this->simpan($berkas, $data);
            $this->error($e->getMessage());
            $this->line('Progres sudah tersimpan. Jalankan perintah yang sama untuk melanjutkan.');

            return self::FAILURE;
        }

        $this->simpan($berkas, $data);
        $this->info('Selesai. Disimpan ke '.$berkas);

        return self::SUCCESS;
    }

    /** @return array<int, array<string, mixed>> utas yang lolos pemeriksaan */
    private function minta(string $key, string $jenis, int $n): array
    {
        $model = config('konten.ai.model');
        $prompt = $this->bangunPrompt($jenis, $n);

        for ($percobaan = 1; ; $percobaan++) {
            $respon = Http::withToken($key)
                ->timeout(120)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'temperature' => 0.9,
                    'max_completion_tokens' => 6000,
                    'reasoning_effort' => 'low',
                ]);

            if ($respon->successful()) {
                break;
            }

            $pesan = (string) ($respon->json('error.message') ?? 'tanpa pesan');
            $tunggu = (int) ($respon->header('retry-after') ?: 30 * $percobaan);

            // Batas harian tidak bisa ditunggu, jadi berhenti dan lanjutkan besok
            $batasHarian = $respon->status() === 429 && (stripos($pesan, 'per day') !== false || stripos($pesan, 'TPD') !== false || $tunggu > 600);

            if ($batasHarian) {
                throw new \RuntimeException("Kuota harian Groq sudah habis. {$pesan}");
            }

            if (in_array($respon->status(), [429, 503], true) && $percobaan < self::MAKS_PERCOBAAN) {
                $this->warn("HTTP {$respon->status()}, mencoba lagi dalam {$tunggu} detik...");
                sleep($tunggu);

                continue;
            }

            throw new \RuntimeException("Permintaan gagal (HTTP {$respon->status()}) untuk {$jenis} dengan model {$model}: {$pesan}");
        }

        sleep(self::JEDA_DETIK);

        $teks = trim((string) $respon->json('choices.0.message.content', ''));
        $teks = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $teks));
        $data = json_decode($teks, true);

        if (! is_array($data)) {
            $this->warn('Jawaban bukan JSON array, dilewati.');

            return [];
        }

        $hasil = [];

        foreach ($data as $utas) {
            $bersih = $this->bersihkan($jenis, $utas);

            if ($bersih !== null) {
                $hasil[] = $bersih;
            }
        }

        if (count($hasil) < count($data)) {
            $this->warn((count($data) - count($hasil)).' utas ditolak karena tidak lolos pemeriksaan.');
        }

        return $hasil;
    }

    private function bangunPrompt(string $jenis, int $n): string
    {
        $event = $jenis === 'utas_event';

        $situasi = [];
        for ($i = 1; $i <= $n; $i++) {
            $situasi[] = "Utas {$i}: ".BankKonten::petunjuk($event);
        }

        $bentuk = $event
            ? 'utas event kampus atau umum di Indonesia. Setiap utas berupa objek JSON dengan kunci "judul" (maksimal 120 karakter), '
                .'"kategori" (salah satu dari: '.implode(', ', self::KATEGORI).'), "deskripsi" (1 sampai 2 kalimat), dan "komentar"'
            : 'utas postingan forum kampus mahasiswa Indonesia. Setiap utas berupa objek JSON dengan kunci "konten" (teks postingan) dan "komentar"';

        $contoh = $event ? self::CONTOH_EVENT : self::CONTOH_POST;

        return "Buat {$n} {$bentuk}.\n\n"
            .self::ATURAN."\n\n"
            ."Contoh satu utas (ikuti struktur dan gayanya, jangan salin isinya):\n{$contoh}\n\n"
            ."Situasi untuk setiap utas, dan setiap utas harus mengikuti situasinya masing-masing:\n"
            .implode("\n", $situasi)."\n\n"
            .'Jawab HANYA dengan JSON array berisi '.$n.' objek, tanpa penjelasan dan tanpa markdown.';
    }

    /** @return array<string, mixed>|null  null jika utas tidak lolos pemeriksaan */
    private function bersihkan(string $jenis, mixed $utas): ?array
    {
        if (! is_array($utas)) {
            return null;
        }

        // Hanya {kampus} dan {kota} yang boleh tersisa sebagai placeholder
        $json = (string) json_encode($utas, JSON_UNESCAPED_UNICODE);
        if (preg_match('/\{(?!kampus\}|kota\})[a-zA-Z_]+\}/', $json)) {
            return null;
        }

        $komentar = BankKonten::normalisasi($utas['komentar'] ?? []);
        if ($komentar === []) {
            return null;
        }

        $isi = [];
        $this->kumpulkanIsi($komentar, $isi);
        if (count($isi) !== count(array_unique(array_map('mb_strtolower', $isi)))) {
            return null;
        }

        if ($jenis === 'utas_post') {
            $konten = is_string($utas['konten'] ?? null) ? trim($utas['konten']) : '';

            return mb_strlen($konten) >= 20 && mb_strlen($konten) <= 300
                ? ['konten' => $konten, 'komentar' => $komentar]
                : null;
        }

        $judul = is_string($utas['judul'] ?? null) ? trim($utas['judul']) : '';
        $deskripsi = is_string($utas['deskripsi'] ?? null) ? trim($utas['deskripsi']) : '';

        if (mb_strlen($judul) < 5 || mb_strlen($judul) > 150 || mb_strlen($deskripsi) < 20 || mb_strlen($deskripsi) > 1000) {
            return null;
        }

        $hasil = ['judul' => $judul, 'deskripsi' => $deskripsi, 'komentar' => $komentar];

        if (isset($utas['kategori']) && in_array($utas['kategori'], self::KATEGORI, true)) {
            $hasil['kategori'] = $utas['kategori'];
        }

        return $hasil;
    }

    /** @param  array<int, array{isi: string, balasan: array}>  $nodes */
    private function kumpulkanIsi(array $nodes, array &$isi): void
    {
        foreach ($nodes as $node) {
            $isi[] = $node['isi'];
            $this->kumpulkanIsi($node['balasan'], $isi);
        }
    }

    /** Menambahkan utas baru tanpa mengulang postingan atau judul yang sudah ada. */
    private function gabung(array $ada, array $baru, string $jenis): array
    {
        $kunci = fn (array $utas) => mb_strtolower($jenis === 'utas_post' ? $utas['konten'] : $utas['judul']);
        $terlihat = [];

        foreach ($ada as $utas) {
            $terlihat[$kunci($utas)] = true;
        }

        foreach ($baru as $utas) {
            if (! isset($terlihat[$kunci($utas)])) {
                $terlihat[$kunci($utas)] = true;
                $ada[] = $utas;
            }
        }

        return $ada;
    }

    private function simpan(string $berkas, array $data): void
    {
        file_put_contents($berkas, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
