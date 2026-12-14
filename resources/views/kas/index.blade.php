@extends('layouts.app')

@section('title', 'Kas Kelas · KelasKita')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Kas &amp; Patungan Kelas</h1>
        <p class="mt-1 text-sm text-slate-500">
            Catat iuran masuk dan pengeluaran kelas. Saldo dihitung otomatis.
        </p>
    </div>

    <div class="mb-8 grid gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">Total pemasukan</p>
            <p class="mt-1 text-xl font-semibold text-emerald-800">{{ \App\Support\Uang::format($pemasukan) }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
            <p class="text-xs font-semibold tracking-wide text-rose-700 uppercase">Total pengeluaran</p>
            <p class="mt-1 text-xl font-semibold text-rose-800">{{ \App\Support\Uang::format($pengeluaran) }}</p>
        </div>
        <div @class([
            'rounded-xl border p-4',
            'border-emerald-300 bg-emerald-100' => $saldo >= 0,
            'border-rose-300 bg-rose-100' => $saldo < 0,
        ])>
            <p class="text-xs font-semibold tracking-wide text-slate-600 uppercase">Saldo kas saat ini</p>
            <p @class([
                'mt-1 text-2xl font-bold',
                'text-emerald-800' => $saldo >= 0,
                'text-rose-800' => $saldo < 0,
            ])>{{ \App\Support\Uang::format($saldo) }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('kas.store') }}"
          class="mb-8 rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
        @csrf
        <h2 class="mb-3 text-sm font-semibold text-slate-700">Catat transaksi</h2>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <label class="text-sm">
                <span class="mb-1 block font-medium text-slate-600">Jenis</span>
                <select name="jenis" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="pemasukan" @selected(old('jenis', 'pemasukan') === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected(old('jenis') === 'pengeluaran')>Pengeluaran</option>
                </select>
                @error('jenis')
                    <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="text-sm lg:col-span-2">
                <span class="mb-1 block font-medium text-slate-600">Keterangan</span>
                <input type="text" name="keterangan" required maxlength="150"
                       value="{{ old('keterangan') }}"
                       placeholder="mis. iuran kas mingguan, cetak modul"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('keterangan')
                    <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="text-sm">
                <span class="mb-1 block font-medium text-slate-600">Jumlah (Rp)</span>
                <input type="number" name="jumlah" min="1" max="999999999" required
                       value="{{ old('jumlah') }}"
                       placeholder="50000"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('jumlah')
                    <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="text-sm">
                <span class="mb-1 block font-medium text-slate-600">Tanggal</span>
                <input type="date" name="tanggal" required
                       value="{{ old('tanggal', now()->toDateString()) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('tanggal')
                    <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <div class="flex items-end">
                <button class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Catat transaksi
                </button>
            </div>
        </div>
    </form>

    <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">
        Riwayat transaksi
    </h2>

    @if ($transaksi->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <p class="font-medium text-slate-700">Belum ada transaksi</p>
            <p class="mt-1 text-sm text-slate-500">Catat pemasukan atau pengeluaran pertama lewat form di atas.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($transaksi as $item)
                        <tr>
                            <td class="px-4 py-3 text-xs whitespace-nowrap text-slate-500">
                                {{ \App\Support\Tanggal::lengkap($item->tanggal) }}
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->keterangan }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $item->jenis->badgeClasses() }}">
                                    {{ $item->jenis->label() }}
                                </span>
                            </td>
                            <td @class([
                                'px-4 py-3 text-right font-mono text-xs font-semibold whitespace-nowrap',
                                'text-emerald-700' => $item->jenis === \App\Enums\JenisTransaksi::Pemasukan,
                                'text-rose-700' => $item->jenis === \App\Enums\JenisTransaksi::Pengeluaran,
                            ])>
                                {{ $item->jenis->tanda() }}{{ $item->jumlahRupiah() }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('kas.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus transaksi ini? Saldo akan ikut berubah.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
