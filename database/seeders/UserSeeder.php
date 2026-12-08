<?php

namespace Database\Seeders;

use App\Models\Kampus;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun untuk mencoba login: demo@campushub.test dengan kata sandi "password"
        User::factory()->create([
            'name' => 'Demo Mahasiswa',
            'email' => 'demo@campushub.test',
            'nim' => '2026000000',
            'prodi' => 'Informatika',
            'kota' => 'Malang',
            'kampus' => 'Universitas Brawijaya',
        ]);

        // 79 mahasiswa lain, dibagi merata ke setiap kampus yang ada di database
        $daftarKampus = Kampus::orderBy('id')->pluck('nama')->all();
        $idMahasiswa = [];

        foreach (range(1, 79) as $nomor) {
            $kampus = $daftarKampus[($nomor - 1) % count($daftarKampus)];
            $idMahasiswa[] = User::factory()->kampus($kampus)->create()->id;
        }

        User::whereIn('id', $idMahasiswa)->update(['dari_seed' => true]);
    }
}
