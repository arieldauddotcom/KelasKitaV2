<?php

namespace Database\Factories;

use App\Enums\JenisTransaksi;
use App\Models\TransaksiKas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransaksiKas>
 */
class TransaksiKasFactory extends Factory
{
    protected $model = TransaksiKas::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jenis' => $this->faker->randomElement([JenisTransaksi::Pemasukan, JenisTransaksi::Pengeluaran]),
            'keterangan' => ucfirst($this->faker->words(3, true)),
            'jumlah' => $this->faker->numberBetween(5, 500) * 1000,
            'tanggal' => now()->toDateString(),
        ];
    }

    public function pemasukan(): static
    {
        return $this->state(fn () => ['jenis' => JenisTransaksi::Pemasukan]);
    }

    public function pengeluaran(): static
    {
        return $this->state(fn () => ['jenis' => JenisTransaksi::Pengeluaran]);
    }
}
