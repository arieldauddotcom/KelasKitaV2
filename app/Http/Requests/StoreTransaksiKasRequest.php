<?php

namespace App\Http\Requests;

use App\Enums\JenisTransaksi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransaksiKasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::enum(JenisTransaksi::class)],
            'keterangan' => ['required', 'string', 'max:150'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999999999'],
            'tanggal' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jenis.required' => 'Pilih jenis transaksi.',
            'keterangan.required' => 'Keterangan wajib diisi.',
            'jumlah.required' => 'Jumlah uang wajib diisi.',
            'jumlah.integer' => 'Jumlah uang harus berupa angka.',
            'jumlah.min' => 'Jumlah uang minimal Rp 1.',
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal.date' => 'Tanggal transaksi tidak valid.',
        ];
    }
}
