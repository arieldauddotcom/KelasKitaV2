<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_bisa_ditambahkan(): void
    {
        $this->post('/mahasiswa', [
            'nim' => '531424083',
            'nama' => 'MOHAMAD NAZRIL R. DAUD',
        ])->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseHas('mahasiswa', [
            'nim' => '531424083',
            'nama' => 'MOHAMAD NAZRIL R. DAUD',
        ]);
    }

    public function test_nim_wajib_diisi_dan_harus_unik(): void
    {
        Mahasiswa::factory()->create(['nim' => '531424083']);

        $this->post('/mahasiswa', [
            'nim' => '531424083',
            'nama' => 'Nama Lain',
        ])->assertSessionHasErrors('nim');

        $this->post('/mahasiswa', [])
            ->assertSessionHasErrors(['nim', 'nama']);

        $this->assertDatabaseCount('mahasiswa', 1);
    }

    public function test_halaman_mahasiswa_tampil(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();

        $this->get('/mahasiswa')
            ->assertOk()
            ->assertSee($mahasiswa->nama);

        $this->get('/mahasiswa/create')->assertOk();
        $this->get("/mahasiswa/{$mahasiswa->id}/edit")->assertOk();
    }

    public function test_mahasiswa_bisa_diperbarui_dan_dihapus(): void
    {
        $mahasiswa = Mahasiswa::factory()->create(['nama' => 'Nama Lama']);

        $this->put("/mahasiswa/{$mahasiswa->id}", [
            'nim' => $mahasiswa->nim,
            'nama' => 'Nama Baru',
        ])->assertRedirect(route('mahasiswa.index'));

        $this->assertSame('Nama Baru', $mahasiswa->fresh()->nama);

        $this->delete("/mahasiswa/{$mahasiswa->id}")
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseMissing('mahasiswa', ['id' => $mahasiswa->id]);
    }
}
