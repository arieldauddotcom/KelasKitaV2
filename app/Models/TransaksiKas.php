<?php

namespace App\Models;

use App\Enums\JenisTransaksi;
use App\Support\Uang;
use Database\Factories\TransaksiKasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['jenis', 'keterangan', 'jumlah', 'tanggal'])]
class TransaksiKas extends Model
{
    /** @use HasFactory<TransaksiKasFactory> */
    use HasFactory;

    protected $table = 'transaksi_kas';

    /**
     * Saldo kas: total pemasukan dikurangi total pengeluaran.
     */
    public static function saldo(): int
    {
        $pemasukan = (int) static::query()
            ->where('jenis', JenisTransaksi::Pemasukan)
            ->sum('jumlah');

        $pengeluaran = (int) static::query()
            ->where('jenis', JenisTransaksi::Pengeluaran)
            ->sum('jumlah');

        return $pemasukan - $pengeluaran;
    }

    public function jumlahRupiah(): string
    {
        return Uang::format($this->jumlah);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis' => JenisTransaksi::class,
            'jumlah' => 'integer',
            'tanggal' => 'date',
        ];
    }
}
