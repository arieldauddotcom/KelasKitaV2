<?php

namespace App\Support;

final class Uang
{
    /**
     * Format rupiah tanpa desimal, mis. "Rp 75.000".
     */
    public static function format(int $jumlah): string
    {
        $tanda = $jumlah < 0 ? '-' : '';

        return $tanda.'Rp '.number_format(abs($jumlah), 0, ',', '.');
    }
}
