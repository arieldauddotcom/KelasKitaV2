<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Support\PembagiKelompok;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelompokTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_generator_tampil(): void
    {
        $this->get('/kelompok')
            ->assertOk()
            ->assertSee('Generator Pembagian Kelompok')
            ->assertSee('belum cukup');
    }

    public function test_pembagian_merata_dan_semua_mahasiswa_dapat_kelompok(): void
    {
        $mahasiswa = Mahasiswa::factory()->count(7)->create();

        $this->post('/kelompok', ['jumlah_kelompok' => 3])
            ->assertOk()
            ->assertSee('Kelompok 1')
            ->assertSee('Kelompok 3');

        $hasil = PembagiKelompok::bagi($mahasiswa, 3);

        $this->assertCount(3, $hasil);
        $this->assertSame([2, 2, 3], $hasil->map(fn ($kelompok) => $kelompok->count())->sort()->values()->all());
        $this->assertEqualsCanonicalizing(
            $mahasiswa->pluck('id')->all(),
            $hasil->flatten()->pluck('id')->all()
        );
    }

    public function test_jumlah_kelompok_divalidasi(): void
    {
        $this->post('/kelompok', ['jumlah_kelompok' => 1])
            ->assertSessionHasErrors('jumlah_kelompok');

        $this->post('/kelompok', ['jumlah_kelompok' => 11])
            ->assertSessionHasErrors('jumlah_kelompok');

        $this->post('/kelompok', [])
            ->assertSessionHasErrors('jumlah_kelompok');
    }

    public function test_butuh_minimal_dua_mahasiswa(): void
    {
        $this->post('/kelompok', ['jumlah_kelompok' => 2])
            ->assertSessionHas('gagal');
    }

    public function test_hasil_kelompok_bisa_disimpan_dengan_tugas_dan_mata_kuliah(): void
    {
        $mataKuliah = MataKuliah::factory()->create();
        $mahasiswa = Mahasiswa::factory()->count(4)->create();

        $this->post('/kelompok', ['jumlah_kelompok' => 2])
            ->assertOk()
            ->assertSee('Simpan hasil ini?')
            ->assertSee('Untuk tugas apa');

        $this->post('/kelompok/simpan', [
            'mata_kuliah_id' => $mataKuliah->id,
            'nama_tugas' => 'Proyek Akhir Kelompok',
            'kelompok' => [
                1 => [$mahasiswa[0]->id, $mahasiswa[1]->id],
                2 => [$mahasiswa[2]->id, $mahasiswa[3]->id],
            ],
        ])->assertRedirect(route('kelompok.index'));

        $this->assertDatabaseHas('pembagian_kelompok', [
            'mata_kuliah_id' => $mataKuliah->id,
            'nama_tugas' => 'Proyek Akhir Kelompok',
            'jumlah_kelompok' => 2,
        ]);

        $this->assertDatabaseCount('anggota_kelompok', 4);

        $this->get('/kelompok')
            ->assertOk()
            ->assertSee('Proyek Akhir Kelompok')
            ->assertSee($mataKuliah->nama)
            ->assertSee($mahasiswa[0]->nama);
    }

    public function test_simpan_kelompok_wajib_pilih_mata_kuliah_dan_tulis_tugas(): void
    {
        $mahasiswa = Mahasiswa::factory()->count(2)->create();

        $this->post('/kelompok/simpan', [
            'kelompok' => [
                1 => [$mahasiswa[0]->id],
                2 => [$mahasiswa[1]->id],
            ],
        ])->assertSessionHasErrors(['mata_kuliah_id', 'nama_tugas']);

        $this->assertDatabaseCount('pembagian_kelompok', 0);
    }

    public function test_satu_mahasiswa_tidak_boleh_masuk_dua_kelompok(): void
    {
        $mataKuliah = MataKuliah::factory()->create();
        $mahasiswa = Mahasiswa::factory()->count(2)->create();

        $this->post('/kelompok/simpan', [
            'mata_kuliah_id' => $mataKuliah->id,
            'nama_tugas' => 'Tugas Ganda',
            'kelompok' => [
                1 => [$mahasiswa[0]->id],
                2 => [$mahasiswa[0]->id, $mahasiswa[1]->id],
            ],
        ])->assertSessionHasErrors('kelompok');

        $this->assertDatabaseCount('pembagian_kelompok', 0);
    }

    public function test_hasil_tersimpan_bisa_dihapus(): void
    {
        $mataKuliah = MataKuliah::factory()->create();
        $mahasiswa = Mahasiswa::factory()->count(2)->create();

        $this->post('/kelompok/simpan', [
            'mata_kuliah_id' => $mataKuliah->id,
            'nama_tugas' => 'Tugas Dihapus',
            'kelompok' => [
                1 => [$mahasiswa[0]->id],
                2 => [$mahasiswa[1]->id],
            ],
        ]);

        $pembagian = \App\Models\PembagianKelompok::sole();

        $this->delete("/kelompok/{$pembagian->id}")
            ->assertRedirect(route('kelompok.index'));

        $this->assertDatabaseCount('pembagian_kelompok', 0);
        $this->assertDatabaseCount('anggota_kelompok', 0);
    }
}
