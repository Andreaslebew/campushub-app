<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Database\Seeders\Support\BankKonten;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return BankKonten::atributEvent('Universitas Brawijaya', 'Malang') + [
            'user_id' => null,
            'penulis' => fake('id_ID')->name(),
            'suka' => 0,
            'komentar' => 0,
        ];
    }

    /**
     * Event milik mahasiswa tertentu. Kampus dan kota diambil dari profilnya.
     */
    public function oleh(User $user): static
    {
        return $this->state(fn () => BankKonten::atributEvent($user->kampus, $user->kota) + [
            'user_id' => $user->id,
            'penulis' => $user->name,
        ]);
    }
}
