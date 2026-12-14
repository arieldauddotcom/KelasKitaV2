@extends('layouts.app')

@section('title', 'Mahasiswa · KelasKita')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Data Mahasiswa</h1>
            <p class="mt-1 text-sm text-slate-500">
                Daftar mahasiswa di kelas ini. Total {{ $mahasiswa->count() }} orang.
            </p>
        </div>
        <a href="{{ route('mahasiswa.create') }}"
           class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-indigo-700 sm:w-auto">
            + Tambah mahasiswa
        </a>
    </div>

    @if ($mahasiswa->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="font-medium text-slate-700">Belum ada data mahasiswa</p>
            <p class="mt-1 text-sm text-slate-500">
                Tambahkan NIM dan nama supaya generator kelompok bisa dipakai.
            </p>
            <a href="{{ route('mahasiswa.create') }}"
               class="mt-5 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Tambah mahasiswa
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($mahasiswa as $mhs)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $mhs->nim }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $mhs->nama }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('mahasiswa.edit', $mhs) }}"
                                       class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('mahasiswa.destroy', $mhs) }}"
                                          onsubmit="return confirm('Hapus mahasiswa ini dari daftar kelas?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
