<?php

namespace App\Http\Controllers;

use App\Enums\JenisTransaksi;
use App\Http\Requests\StoreTransaksiKasRequest;
use App\Models\TransaksiKas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class KasController extends Controller
{
    public function index(): View
    {
        return view('kas.index', [
            'transaksi' => TransaksiKas::query()
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->get(),
            'pemasukan' => (int) TransaksiKas::query()
                ->where('jenis', JenisTransaksi::Pemasukan)
                ->sum('jumlah'),
            'pengeluaran' => (int) TransaksiKas::query()
                ->where('jenis', JenisTransaksi::Pengeluaran)
                ->sum('jumlah'),
            'saldo' => TransaksiKas::saldo(),
        ]);
    }

    public function store(StoreTransaksiKasRequest $request): RedirectResponse
    {
        TransaksiKas::create($request->validated());

        return redirect()
            ->route('kas.index')
            ->with('sukses', 'Transaksi kas berhasil dicatat.');
    }

    public function destroy(TransaksiKas $transaksiKas): RedirectResponse
    {
        $transaksiKas->delete();

        return redirect()
            ->route('kas.index')
            ->with('sukses', 'Transaksi kas berhasil dihapus.');
    }
}
