<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VersiController extends Controller
{
    /**
     * Simpan pilihan versi KelasKita (V1 atau V2) di sesi.
     */
    public function pilih(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'versi' => ['required', 'in:v1,v2'],
        ], [
            'versi.required' => 'Pilih versi KelasKita.',
            'versi.in' => 'Versi harus V1 atau V2.',
        ]);

        $request->session()->put('versi', $data['versi']);
        $request->session()->put('versi_ditanyakan', true);

        return redirect()
            ->back()
            ->with('sukses', $data['versi'] === 'v1'
                ? 'Sekarang memakai KelasKita V1.'
                : 'Sekarang memakai KelasKita V2.');
    }
}
