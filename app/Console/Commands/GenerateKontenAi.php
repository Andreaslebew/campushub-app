<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Membuat teks contoh dengan Groq dan menyimpannya ke database/seeders/data/konten.json.
 * Seeder memakai file ini jika ada, dan memakai pola lokal jika tidak.
 */
class GenerateKontenAi extends Command
{
    protected $signature = 'konten:ai {--jumlah=200 : Jumlah teks untuk setiap jenis}';

    protected $description = 'Membuat teks contoh dengan AI Groq (GROQ_API_KEY di .env) untuk seeder';

    private const TUGAS = [
        'post' => 'postingan forum kampus mahasiswa Indonesia: campuran pertanyaan, info, dan ajakan, dengan gaya santai',
        'komentar' => 'komentar atau balasan singkat di forum kampus mahasiswa Indonesia, gaya santai',
        'deskripsi' => 'deskripsi event kampus atau umum dalam 1 sampai 2 kalimat bahasa Indonesia yang formal ringan',
    ];

    /**
     * Batas token per menit untuk model ini sekitar 8K. Satu permintaan dengan 25 teks
     * kira-kira 2.500 token, jadi jeda ini menjaga pemakaian tetap di bawah batas.
     */
    private const JEDA_DETIK = 20;

    private const MAKS_PERCOBAAN = 4;

    public function handle(): int
    {
        $key = config('konten.ai.api_key');

        if (! $key) {
            $this->error('GROQ_API_KEY belum diisi di .env.');

            return self::FAILURE;
        }

        $jumlah = (int) $this->option('jumlah');
        $hasil = [];

        try {
            foreach (self::TUGAS as $jenis => $tugas) {
                $hasil[$jenis] = [];
                $sisa = $jumlah;

                while ($sisa > 0) {
                    $n = min(25, $sisa);
                    $hasil[$jenis] = array_merge($hasil[$jenis], $this->minta($key, $tugas, $n));
                    $sisa -= $n;
                }

                $hasil[$jenis] = array_values(array_unique($hasil[$jenis]));

                if (empty($hasil[$jenis])) {
                    throw new \RuntimeException("Tidak ada teks untuk {$jenis}.");
                }

                $this->info($jenis.': '.count($hasil[$jenis]).' teks');
            }
        } catch (\RuntimeException $e) {
            // Tidak menyimpan file setengah jadi, supaya seeder tidak memakai data kosong
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $berkas = database_path('seeders/data/konten.json');
        file_put_contents($berkas, json_encode($hasil, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info('Disimpan ke '.$berkas);

        return self::SUCCESS;
    }

    /** @return array<int, string> */
    private function minta(string $key, string $tugas, int $n): array
    {
        $model = config('konten.ai.model');

        for ($percobaan = 1; ; $percobaan++) {
            $respon = Http::withToken($key)
                ->timeout(120)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [[
                        'role' => 'user',
                        'content' => "Buat {$n} {$tugas}. Setiap item maksimal 300 karakter dan tidak boleh sama. "
                            .'Jawab HANYA dengan JSON array berisi string, tanpa penjelasan dan tanpa markdown.',
                    ]],
                    'temperature' => 1.0,
                    'max_completion_tokens' => 4000,
                    'reasoning_effort' => 'low',
                ]);

            if ($respon->successful()) {
                break;
            }

            // 429 (batas tercapai) dan 503 (server sibuk) biasanya sementara, jadi dicoba lagi
            if (in_array($respon->status(), [429, 503], true) && $percobaan < self::MAKS_PERCOBAAN) {
                $tunggu = (int) ($respon->header('retry-after') ?: 30 * $percobaan);
                $this->warn("HTTP {$respon->status()}, mencoba lagi dalam {$tunggu} detik...");
                sleep($tunggu);

                continue;
            }

            $pesan = $respon->json('error.message') ?? 'tanpa pesan';

            throw new \RuntimeException("Permintaan gagal (HTTP {$respon->status()}) untuk model {$model}: {$pesan}");
        }

        sleep(self::JEDA_DETIK);

        $teks = (string) $respon->json('choices.0.message.content', '');
        $teks = trim(preg_replace('/^```(?:json)?|```$/m', '', trim($teks)));
        $data = json_decode($teks, true);

        if (! is_array($data)) {
            $this->warn('Jawaban bukan JSON array, dilewati.');

            return [];
        }

        return array_values(array_filter($data, fn ($item) => is_string($item) && trim($item) !== ''));
    }
}
