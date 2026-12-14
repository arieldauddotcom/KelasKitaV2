<?php

namespace App\Support;

use App\Models\Mahasiswa;
use Illuminate\Support\Collection;

final class PembagiKelompok
{
    /**
     * Bagi mahasiswa secara acak ke sejumlah kelompok.
     * Selisih jumlah anggota antar kelompok paling banyak satu orang.
     *
     * @param  Collection<int, Mahasiswa>  $mahasiswa
     * @return Collection<int, Collection<int, Mahasiswa>>
     */
    public static function bagi(Collection $mahasiswa, int $jumlahKelompok): Collection
    {
        $jumlahKelompok = max(1, $jumlahKelompok);
        $acak = $mahasiswa->shuffle()->values();

        return collect(range(0, $jumlahKelompok - 1))
            ->map(fn (int $indeks): Collection => $acak
                ->filter(fn (Mahasiswa $m, int $urutan): bool => $urutan % $jumlahKelompok === $indeks)
                ->values());
    }
}
