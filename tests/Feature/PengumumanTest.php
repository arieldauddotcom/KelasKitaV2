<?php

namespace Tests\Feature;

use App\Models\Pengumuman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengumuman_bisa_dibuat_dan_dihapus(): void
    {
        $this->post('/pengumuman', [
            'judul' => 'Kelas Pengganti',
            'isi' => 'Jumat pukul 10.00 di Lab Multimedia.',
        ])->assertRedirect(route('pengumuman.index'));

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Kelas Pengganti');

        $pengumuman = Pengumuman::sole();

        $this->delete("/pengumuman/{$pengumuman->id}")
            ->assertRedirect(route('pengumuman.index'));

        $this->assertDatabaseMissing('pengumuman', ['id' => $pengumuman->id]);
    }

    public function test_maksimal_tiga_pengumuman_bisa_dipin(): void
    {
        $dipin = Pengumuman::factory()->count(3)->dipin()->create();
        $baru = Pengumuman::factory()->create();

        $this->post("/pengumuman/{$baru->id}/pin")
            ->assertSessionHas('gagal');

        $this->assertFalse($baru->fresh()->pinned);

        $this->post("/pengumuman/{$dipin->first()->id}/pin")
            ->assertSessionHas('sukses');

        $this->assertFalse($dipin->first()->fresh()->pinned);

        $this->post("/pengumuman/{$baru->id}/pin")
            ->assertSessionHas('sukses');

        $this->assertTrue($baru->fresh()->pinned);
    }

    public function test_pengumuman_dipin_tampil_di_beranda(): void
    {
        Pengumuman::factory()->dipin()->create(['judul' => 'Rapat Kelas Penting']);
        Pengumuman::factory()->create(['judul' => 'Pengumuman Biasa']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Rapat Kelas Penting')
            ->assertDontSee('Pengumuman Biasa');
    }

    public function test_pengumuman_wajib_punya_judul_dan_isi(): void
    {
        $this->post('/pengumuman', [])
            ->assertSessionHasErrors(['judul', 'isi']);

        $this->assertDatabaseCount('pengumuman', 0);
    }
}
