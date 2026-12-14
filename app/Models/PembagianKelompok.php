<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable(['mata_kuliah_id', 'nama_tugas', 'jumlah_kelompok'])]
class PembagianKelompok extends Model
{
    protected $table = 'pembagian_kelompok';

    /**
     * @return BelongsTo<MataKuliah, $this>
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    /**
     * @return HasMany<AnggotaKelompok, $this>
     */
    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaKelompok::class)->orderBy('nomor_kelompok')->orderBy('id');
    }

    /**
     * Anggota yang dikelompokkan per nomor kelompok.
     *
     * @return Collection<int, Collection<int, AnggotaKelompok>>
     */
    public function daftarKelompok(): Collection
    {
        return $this->anggota->groupBy('nomor_kelompok')->sortKeys();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_kelompok' => 'integer',
        ];
    }
}
