<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembagianKelompokRequest;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PembagianKelompok;
use App\Support\PembagiKelompok;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KelompokController extends Controller
{
    public function index(): View
    {
        return view('kelompok.index', [
            'mahasiswa' => Mahasiswa::query()->orderBy('nim')->get(),
            'mataKuliah' => MataKuliah::query()->orderBy('kode')->get(),
            'hasil' => collect(),
            'jumlahKelompok' => null,
            'tersimpan' => $this->daftarTersimpan(),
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
            'tersimpan' => $this->daftarTersimpan(),
        ]);
    }

    public function simpan(StorePembagianKelompokRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $pembagian = PembagianKelompok::create([
                'mata_kuliah_id' => $data['mata_kuliah_id'],
                'nama_tugas' => $data['nama_tugas'],
                'jumlah_kelompok' => count($data['kelompok']),
            ]);

            foreach ($data['kelompok'] as $nomor => $anggota) {
                foreach ($anggota as $mahasiswaId) {
                    $pembagian->anggota()->create([
                        'mahasiswa_id' => (int) $mahasiswaId,
                        'nomor_kelompok' => (int) $nomor,
                    ]);
                }
            }
        });

        return redirect()
            ->route('kelompok.index')
            ->with('sukses', 'Hasil kelompok berhasil disimpan.');
    }

    public function destroy(PembagianKelompok $pembagianKelompok): RedirectResponse
    {
        $pembagianKelompok->delete();

        return redirect()
            ->route('kelompok.index')
            ->with('sukses', 'Hasil kelompok berhasil dihapus.');
    }

    /**
     * @return Collection<int, PembagianKelompok>
     */
    private function daftarTersimpan(): Collection
    {
        return PembagianKelompok::query()
            ->with(['mataKuliah', 'anggota.mahasiswa'])
            ->latest()
            ->latest('id')
            ->get();
    }
}
