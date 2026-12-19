<?php

namespace Tests\Feature;

use App\Models\Pengumuman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WhiteBoxPinPengumumanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * WB-P1: 1 -> 2 (D1=Ya) -> 3 (D2=Ya) -> 4 (R1) -> 9
     * Pengumuman belum dipin dan kuota pin sudah penuh (3).
     */
    public function test_wb_p1_menolak_pin_saat_belum_dipin_dan_kuota_penuh(): void
    {
        Pengumuman::factory()->count(3)->dipin()->create();
        $target = Pengumuman::factory()->create(['pinned' => false]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->from(route('pengumuman.index'))
            ->post(route('pengumuman.pin', $target));

        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        $response
            ->assertRedirect(route('pengumuman.index'))
            ->assertSessionHas('gagal', 'Maksimal 3 pengumuman yang bisa dipin. Lepas pin salah satu dulu.')
            ->assertSessionMissing('sukses');

        $this->assertFalse($target->fresh()->pinned);
        $this->assertSame(3, Pengumuman::query()->where('pinned', true)->count());

        // Bukti cabang: D2 (query count) dieksekusi, sedangkan A1 (query update) tidak dieksekusi.
        $this->assertTrue($queries->contains(fn (string $sql): bool => str_contains(strtolower($sql), 'count(*)')));
        $this->assertFalse($queries->contains(fn (string $sql): bool => str_starts_with(strtolower($sql), 'update ')));
    }

    /**
     * WB-P2: 1 -> 2 (D1=Ya) -> 3 (D2=Tidak) -> 5 (A1) -> 6 (D3=Ya) -> 7 (R2) -> 9
     * Pengumuman belum dipin dan kuota pin masih tersedia (2 dari 3).
     */
    public function test_wb_p2_menyematkan_pin_saat_belum_dipin_dan_kuota_tersedia(): void
    {
        Pengumuman::factory()->count(2)->dipin()->create();
        $target = Pengumuman::factory()->create(['pinned' => false]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->from(route('pengumuman.index'))
            ->post(route('pengumuman.pin', $target));

        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        $response
            ->assertRedirect(route('pengumuman.index'))
            ->assertSessionHas('sukses', 'Pengumuman dipin ke atas.')
            ->assertSessionMissing('gagal');

        $this->assertTrue($target->fresh()->pinned);
        $this->assertSame(3, Pengumuman::query()->where('pinned', true)->count());

        // Bukti cabang: D2 (query count) dan A1 (query update) sama-sama dieksekusi.
        $this->assertTrue($queries->contains(fn (string $sql): bool => str_contains(strtolower($sql), 'count(*)')));
        $this->assertTrue($queries->contains(fn (string $sql): bool => str_starts_with(strtolower($sql), 'update ')));
    }

    /**
     * WB-P3: 1 -> 2 (D1=Tidak) -> 5 (A1) -> 6 (D3=Tidak) -> 8 (R3) -> 9
     * Pengumuman sudah dipin sehingga evaluasi D2 dilewati via short-circuit &&.
     */
    public function test_wb_p3_melepas_pin_melewati_cek_kuota_via_short_circuit(): void
    {
        $target = Pengumuman::factory()->dipin()->create();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->from(route('pengumuman.index'))
            ->post(route('pengumuman.pin', $target));

        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        $response
            ->assertRedirect(route('pengumuman.index'))
            ->assertSessionHas('sukses', 'Pin pengumuman dilepas.')
            ->assertSessionMissing('gagal');

        $this->assertFalse($target->fresh()->pinned);
        $this->assertSame(0, Pengumuman::query()->where('pinned', true)->count());

        // Bukti cabang: D2 (query count) dilewati karena short-circuit D1=Tidak, langsung ke A1 (query update).
        $this->assertFalse($queries->contains(fn (string $sql): bool => str_contains(strtolower($sql), 'count(*)')));
        $this->assertTrue($queries->contains(fn (string $sql): bool => str_starts_with(strtolower($sql), 'update ')));
    }

    /**
     * WB-P3b (uji pelengkap): 1 -> 2 (D1=Tidak) -> 5 (A1) -> 6 (D3=Tidak) -> 8 (R3) -> 9
     * Memastikan pelepasan pin tetap berhasil via short-circuit saat 3 pengumuman sedang dipin.
     */
    public function test_wb_p3b_melepas_pin_tetap_berhasil_saat_kuota_penuh_tiga_pin(): void
    {
        $dipin = Pengumuman::factory()->count(3)->dipin()->create();
        $target = $dipin->first();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->from(route('pengumuman.index'))
            ->post(route('pengumuman.pin', $target));

        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        $response
            ->assertRedirect(route('pengumuman.index'))
            ->assertSessionHas('sukses', 'Pin pengumuman dilepas.')
            ->assertSessionMissing('gagal');

        $this->assertFalse($target->fresh()->pinned);
        $this->assertSame(2, Pengumuman::query()->where('pinned', true)->count());

        // Bukti cabang: meskipun kuota penuh (3), D2 (query count) tetap dilewati oleh short-circuit D1=Tidak.
        $this->assertFalse($queries->contains(fn (string $sql): bool => str_contains(strtolower($sql), 'count(*)')));
        $this->assertTrue($queries->contains(fn (string $sql): bool => str_starts_with(strtolower($sql), 'update ')));
    }
}
