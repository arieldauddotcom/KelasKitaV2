<?php

namespace Database\Factories;

use App\Models\Pengumuman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengumuman>
 */
class PengumumanFactory extends Factory
{
    protected $model = Pengumuman::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => ucfirst($this->faker->sentence(4)),
            'isi' => $this->faker->paragraph(),
            'pinned' => false,
        ];
    }

    public function dipin(): static
    {
        return $this->state(fn () => ['pinned' => true]);
    }
}
