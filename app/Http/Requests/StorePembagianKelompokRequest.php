<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePembagianKelompokRequest extends FormRequest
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
            'mata_kuliah_id' => ['required', 'integer', 'exists:mata_kuliah,id'],
            'nama_tugas' => ['required', 'string', 'max:150'],
            'kelompok' => ['required', 'array', 'min:2'],
            'kelompok.*' => ['required', 'array', 'min:1'],
            'kelompok.*.*' => ['required', 'integer', 'exists:mahasiswa,id'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $ids = collect($this->input('kelompok', []))->flatten()->filter();

                if ($ids->count() !== $ids->unique()->count()) {
                    $validator->errors()->add('kelompok', 'Satu mahasiswa tidak boleh masuk dua kelompok.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mata_kuliah_id.required' => 'Mata kuliah wajib dipilih.',
            'mata_kuliah_id.exists' => 'Mata kuliah yang dipilih tidak ditemukan.',
            'nama_tugas.required' => 'Nama tugas wajib diisi.',
            'nama_tugas.max' => 'Nama tugas maksimal 150 karakter.',
            'kelompok.required' => 'Hasil kelompok tidak ditemukan. Acak ulang dulu.',
            'kelompok.min' => 'Minimal harus ada 2 kelompok.',
            'kelompok.*.required' => 'Setiap kelompok wajib punya anggota.',
        ];
    }
}
