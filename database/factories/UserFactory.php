<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Kampus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake('id_ID')->name(),
            'email' => fake()->unique()->safeEmail(),
            'nim' => fake()->unique()->numerify('2026########'),
            'prodi' => 'Teknik Informatika',
            'kota' => 'Malang',
            'kampus' => 'Universitas Brawijaya',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Mahasiswa dari kampus tertentu. Kota diambil otomatis dari database agar selalu cocok.
     */
    public function kampus(string $kampus): static
    {
        $data = Kampus::with('kota')->where('nama', $kampus)->first()
            ?? throw new \InvalidArgumentException("Kampus tidak ditemukan di database: {$kampus}");

        return $this->state(fn () => [
            'kampus' => $data->nama,
            'kota' => $data->kota->nama,
            'prodi' => fake()->randomElement(config('akademik.prodi')),
        ]);
    }
    
    /**
     * Setiap akun hasil factory dibuat aktif. status_akun sengaja tidak masuk $fillable
     * (agar tidak bisa diubah lewat form), jadi diisi langsung di model sebelum disimpan.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (User $user) {
            $user->status_akun ??= 'aktif';
        });
    }
    
    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}