<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\KomentarEvent;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\Support\BankKonten;
use Database\Seeders\Support\BuatKomentarBertingkat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    use BuatKomentarBertingkat;

    private const JUMLAH_EVENT = 100;

    public function run(): void
    {
        // Hanya mahasiswa yang punya kampus dan kota; akun admin dibuat migrasi tanpa keduanya
        $pengguna = User::whereNotNull('kota')->whereNotNull('kampus')->get();
        $idPengguna = $pengguna->pluck('id')->all();

        DB::transaction(function () use ($pengguna, $idPengguna) {
            foreach (range(1, self::JUMLAH_EVENT) as $nomor) {
                $penyelenggara = $pengguna->random();
                $waktuBuat = now()->subMinutes(random_int(60, 120 * 24 * 60));

                // Judul, deskripsi, dan komentar event dibuat sebagai satu utas agar saling terhubung
                $utas = BankKonten::utasEvent($penyelenggara->kampus, $penyelenggara->kota);
                $komentar = $utas['komentar'];
                unset($utas['komentar']);

                $event = Event::factory()->oleh($penyelenggara)->make($utas);
                $event->suka = 0;
                $event->komentar = 0;
                $event->dari_seed = true;
                $event->created_at = $waktuBuat;
                $event->updated_at = $waktuBuat;
                $event->save();

                $this->isiInteraksi($event, $idPengguna, $waktuBuat, $komentar);
            }
        });
    }

    /** Suka dan komentar bertingkat untuk satu event, lalu penghitungnya diperbarui. */
    private function isiInteraksi(Event $event, array $idPengguna, Carbon $waktuBuat, array $komentar): void
    {
        $peserta = collect($idPengguna)->shuffle()->take(BankKonten::jumlahLike(count($idPengguna)))->all();

        if ($peserta) {
            DB::table('event_likes')->insert(array_map(fn (int $id) => [
                'user_id' => $id,
                'event_id' => $event->id,
                'created_at' => $waktuBuat,
                'updated_at' => $waktuBuat,
            ], $peserta));
        }

        $total = $this->simpanUtas(
            fn (array $data) => $this->simpanKomentar($event, $data),
            $idPengguna,
            $waktuBuat,
            $komentar,
        );

        $event->suka = count($peserta);
        $event->komentar = $total;
        $event->save();
    }

    private function simpanKomentar(Event $event, array $data): int
    {
        $komentar = new KomentarEvent([
            'event_id' => $event->id,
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
