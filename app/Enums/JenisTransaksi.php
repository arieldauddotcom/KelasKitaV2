<?php

namespace App\Enums;

enum JenisTransaksi: string
{
    case Pemasukan = 'pemasukan';
    case Pengeluaran = 'pengeluaran';

    public function label(): string
    {
        return match ($this) {
            self::Pemasukan => 'Pemasukan',
            self::Pengeluaran => 'Pengeluaran',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pemasukan => 'bg-emerald-100 text-emerald-700',
            self::Pengeluaran => 'bg-rose-100 text-rose-700',
        };
    }

    public function tanda(): string
    {
        return match ($this) {
            self::Pemasukan => '+',
            self::Pengeluaran => '−',
        };
    }
}
