<?php

namespace Tests\Feature;

use App\Models\Pengumuman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VersiTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemilih_versi_muncul_pertama_kali_dan_default_v2(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pilih versi KelasKita')
            ->assertSee('Ganti versi')
            ->assertSee('data-buka-awal="1"', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-buka-awal="0"', false);
    }

    public function test_default_v2_membuka_fitur_baru(): void
    {
        $this->get('/kas')->assertOk();
        $this->get('/mahasiswa')->assertOk();
        $this->get('/kelompok')->assertOk();
        $this->get('/pengumuman')->assertOk();
    }

    public function test_pilih_v1_menyembunyikan_fitur_baru(): void
    {
        $this->post('/versi', ['versi' => 'v1'])->assertRedirect();

        $this->assertSame('v1', session('versi'));

        $this->get('/kas')
            ->assertRedirect(route('papan'))
            ->assertSessionHas('gagal');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('href="'.url('/mahasiswa').'"', false)
            ->assertDontSee('href="'.url('/kas').'"', false);
    }

    public function test_pengumuman_tidak_tampil_di_beranda_v1(): void
    {
        Pengumuman::factory()->dipin()->create(['judul' => 'Rapat Kelas Penting']);

        $this->post('/versi', ['versi' => 'v1'])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Rapat Kelas Penting');
    }

    public function test_pindah_kembali_ke_v2(): void
    {
        $this->post('/versi', ['versi' => 'v1'])->assertRedirect();
        $this->post('/versi', ['versi' => 'v2'])->assertRedirect();

        $this->assertSame('v2', session('versi'));

        $this->get('/kas')->assertOk();
    }

    public function test_versi_lain_ditolak(): void
    {
        $this->post('/versi', ['versi' => 'v3'])
            ->assertSessionHasErrors('versi');
    }
}
