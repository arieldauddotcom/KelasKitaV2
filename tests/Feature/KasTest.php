<?php

namespace Tests\Feature;

use App\Enums\JenisTransaksi;
use App\Models\TransaksiKas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasTest extends TestCase
{
    use RefreshDatabase;

    public function test_saldo_adalah_pemasukan_dikurangi_pengeluaran(): void
    {
        $this->post('/kas', [
            'jenis' => 'pemasukan',
            'keterangan' => 'Iuran kas',
            'jumlah' => 100000,
            'tanggal' => now()->toDateString(),
        ])->assertRedirect(route('kas.index'));

        $this->post('/kas', [
            'jenis' => 'pengeluaran',
            'keterangan' => 'Cetak modul',
            'jumlah' => 25000,
            'tanggal' => now()->toDateString(),
        ])->assertRedirect(route('kas.index'));

        $this->get('/kas')
            ->assertOk()
            ->assertSee('Iuran kas')
            ->assertSee('Cetak modul')
            ->assertSee('Rp 75.000');
    }

    public function test_transaksi_kas_wajib_divalidasi(): void
    {
        $this->post('/kas', [])
            ->assertSessionHasErrors(['jenis', 'keterangan', 'jumlah', 'tanggal']);

        $this->post('/kas', [
            'jenis' => 'pemasukan',
            'keterangan' => 'Iuran',
            'jumlah' => 0,
            'tanggal' => now()->toDateString(),
        ])->assertSessionHasErrors('jumlah');

        $this->post('/kas', [
            'jenis' => 'lainnya',
            'keterangan' => 'Iuran',
            'jumlah' => 1000,
            'tanggal' => now()->toDateString(),
        ])->assertSessionHasErrors('jenis');

        $this->assertDatabaseCount('transaksi_kas', 0);
    }

    public function test_transaksi_bisa_dihapus_dan_saldo_berubah(): void
    {
        $masuk = TransaksiKas::factory()->pemasukan()->create(['jumlah' => 50000]);
        TransaksiKas::factory()->pengeluaran()->create(['jumlah' => 20000]);

        $this->assertEquals(30000, TransaksiKas::saldo());

        $this->delete("/kas/{$masuk->id}")
            ->assertRedirect(route('kas.index'));

        $this->assertEquals(-20000, TransaksiKas::saldo());
        $this->assertDatabaseMissing('transaksi_kas', ['id' => $masuk->id]);
    }

    public function test_saldo_negatif_tetap_dihitung(): void
    {
        TransaksiKas::factory()->pengeluaran()->create([
            'jenis' => JenisTransaksi::Pengeluaran,
            'jumlah' => 10000,
        ]);

        $this->get('/kas')
            ->assertOk()
            ->assertSee('-Rp 10.000');
    }
}
