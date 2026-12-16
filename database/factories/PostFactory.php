<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\Support\BankKonten;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * Default factory. Pemilik postingan biasanya diberikan lewat state oleh().
     * Suka dan komentar mulai dari 0 karena penghitungnya diisi oleh seeder dari data nyata.
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'penulis' => fake('id_ID')->name(),
            'kampus' => 'Universitas Brawijaya',
            'kota' => 'Malang',
            'prodi' => 'Teknik Informatika',
            'scope' => fake()->randomElement(['Kota', 'Kampus']),
            // Closure ini bisa berjalan sebelum state oleh() diterapkan, jadi kota dan kampus diberi nilai cadangan
            'konten' => fn (array $attributes) => BankKonten::kontenPost(
                $attributes['scope'] ?? 'Kota',
                $attributes['kota'] ?? null,
                $attributes['kampus'] ?? null,
            ),
            'suka' => 0,
            'komentar' => 0,
            'created_at' => fake()->dateTimeBetween('-14 days', 'now'),
        ];
    }

    /**
     * Postingan milik mahasiswa tertentu. Penulis, kampus, kota, dan prodi
     * otomatis diambil dari profilnya, sama seperti saat posting lewat aplikasi.
     */
    public function oleh(User $user): static
    {
        return $this->state(fn () => [
            'user_id' => $user->id,
            'penulis' => $user->name,
            'kampus' => $user->kampus,
            'kota' => $user->kota,
            'prodi' => $user->prodi,
        ]);
    }

    /**
     * Postingan berjenis pertanyaan, opsional dengan topik tertentu.
     */
    public function pertanyaan(?string $topik = null): static
    {
        return $this->state(fn () => [
            'jenis' => 'pertanyaan',
            'topik' => $topik,
        ]);
    }

    public function forumKampus(): static
    {
        return $this->state(fn () => ['scope' => 'Kampus']);
    }

    public function forumKota(): static
    {
        return $this->state(fn () => ['scope' => 'Kota']);
    }
}
