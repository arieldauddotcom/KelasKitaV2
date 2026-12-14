<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Support\PembagiKelompok;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KelompokController extends Controller
{
    public function index(): View
    {
        return view('kelompok.index', [
            'mahasiswa' => Mahasiswa::query()->orderBy('nim')->get(),
            'mataKuliah' => MataKuliah::query()->orderBy('kode')->get(),
            'hasil' => collect(),
            'jumlahKelompok' => null,
        ]);
    }

    public function bagi(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'jumlah_kelompok' => ['required', 'integer', 'between:2,10'],
        ], [
            'jumlah_kelompok.required' => 'Jumlah kelompok wajib diisi.',
            'jumlah_kelompok.between' => 'Jumlah kelompok harus antara 2 sampai 10.',
        ]);

        $mahasiswa = Mahasiswa::query()->orderBy('nim')->get();

        if ($mahasiswa->count() < 2) {
            return back()->with('gagal', 'Tambahkan minimal 2 mahasiswa dulu sebelum membagi kelompok.');
        }

        $jumlahKelompok = min((int) $data['jumlah_kelompok'], $mahasiswa->count());

        /** @var Collection<int, Collection<int, Mahasiswa>> $hasil */
        $hasil = PembagiKelompok::bagi($mahasiswa, $jumlahKelompok);

        return view('kelompok.index', [
            'mahasiswa' => $mahasiswa,
            'mataKuliah' => MataKuliah::query()->orderBy('kode')->get(),
            'hasil' => $hasil,
            'jumlahKelompok' => $jumlahKelompok,
        ]);
    }
}
