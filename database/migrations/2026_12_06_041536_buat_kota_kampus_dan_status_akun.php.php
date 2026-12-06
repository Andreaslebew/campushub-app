<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kota', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->timestamps();
        });

        Schema::create('kampus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kota_id')->constrained('kota')->cascadeOnDelete();
            $table->string('nama');
            $table->timestamps();

            $table->unique(['kota_id', 'nama']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('status_akun', 20)->default('aktif')->after('role');
            $table->string('tindakan_dijadwalkan', 20)->nullable()->after('status_akun');
            $table->timestamp('tindakan_pada')->nullable()->after('tindakan_dijadwalkan');
            $table->string('alasan_tindakan', 500)->nullable()->after('tindakan_pada');
        });

        $this->isiDataAwal();
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status_akun', 'tindakan_dijadwalkan', 'tindakan_pada', 'alasan_tindakan']);
        });

        Schema::dropIfExists('kampus');
        Schema::dropIfExists('kota');
    }

    private function isiDataAwal(): void
    {
        $data = [
            'Malang' => ['Universitas Brawijaya', 'Universitas Negeri Malang', 'UIN Maulana Malik Ibrahim', 'Universitas Bhinneka Nusantara'],
            'Surabaya' => ['Institut Teknologi Sepuluh Nopember', 'Universitas Airlangga', 'Universitas Negeri Surabaya'],
            'Yogyakarta' => ['Universitas Gadjah Mada', 'Universitas Negeri Yogyakarta', 'Universitas Ahmad Dahlan'],
            'Bandung' => ['Institut Teknologi Bandung', 'Universitas Padjadjaran', 'Universitas Pendidikan Indonesia'],
            'Jakarta' => ['Universitas Indonesia', 'Universitas Trisakti', 'Universitas Negeri Jakarta'],
            'Semarang' => ['Universitas Diponegoro', 'Universitas Negeri Semarang'],
        ];

        foreach ($data as $namaKota => $daftarKampus) {
            foreach ($daftarKampus as $namaKampus) {
                $this->simpan($namaKota, $namaKampus);
            }
        }

        // Kota/kampus yang sudah dipakai pengguna tetapi belum ada di daftar di atas
        DB::table('users')->whereNotNull('kota')->whereNotNull('kampus')
            ->select('kota', 'kampus')->distinct()->get()
            ->each(fn ($baris) => $this->simpan($baris->kota, $baris->kampus));
    }

    private function simpan(string $namaKota, string $namaKampus): void
    {
        $kotaId = DB::table('kota')->where('nama', $namaKota)->value('id')
            ?? DB::table('kota')->insertGetId(['nama' => $namaKota, 'created_at' => now(), 'updated_at' => now()]);

        DB::table('kampus')->updateOrInsert(
            ['kota_id' => $kotaId, 'nama' => $namaKampus],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
};