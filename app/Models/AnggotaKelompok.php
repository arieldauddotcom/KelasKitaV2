<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pembagian_kelompok_id', 'mahasiswa_id', 'nomor_kelompok'])]
class AnggotaKelompok extends Model
{
    protected $table = 'anggota_kelompok';

    /**
     * @return BelongsTo<Mahasiswa, $this>
     */
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    /**
     * @return BelongsTo<PembagianKelompok, $this>
     */
    public function pembagian(): BelongsTo
    {
        return $this->belongsTo(PembagianKelompok::class, 'pembagian_kelompok_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nomor_kelompok' => 'integer',
        ];
    }
}
