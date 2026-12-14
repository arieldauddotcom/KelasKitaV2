@extends('layouts.app')

@section('title', 'Pengumuman · KelasKita')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Papan Pengumuman</h1>
        <p class="mt-1 text-sm text-slate-500">
            Pengumuman terpusat untuk kelas. Maksimal {{ $batasPin }} pengumuman bisa dipin ke atas dan tampil di beranda.
        </p>
    </div>

    <form method="POST" action="{{ route('pengumuman.store') }}"
          class="mb-8 rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
        @csrf
        <h2 class="mb-3 text-sm font-semibold text-slate-700">Tulis pengumuman baru</h2>

        <div class="grid gap-3">
            <label class="text-sm">
                <span class="mb-1 block font-medium text-slate-600">Judul</span>
                <input type="text" name="judul" required maxlength="150"
                       value="{{ old('judul') }}"
                       placeholder="mis. Kelas pengganti Jumat"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('judul')
                    <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                @enderror
            </label>

            <label class="text-sm">
                <span class="mb-1 block font-medium text-slate-600">Isi pengumuman</span>
                <textarea name="isi" rows="3" required maxlength="5000"
                          placeholder="Tulis informasi lengkapnya di sini."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('isi') }}</textarea>
                @error('isi')
                    <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <button class="mt-3 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            Simpan pengumuman
        </button>
    </form>

    <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">
        Semua pengumuman
    </h2>

    @forelse ($pengumuman as $info)
        <article @class([
            'mb-3 rounded-xl border bg-white p-4 shadow-sm',
            'border-amber-300 bg-amber-50/60' => $info->pinned,
            'border-slate-200' => ! $info->pinned,
        ])>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($info->pinned)
                            <span class="rounded-full bg-amber-200 px-2 py-0.5 text-[11px] font-semibold text-amber-800">
                                Dipin
                            </span>
                        @endif
                        <h3 class="font-semibold text-slate-900">{{ $info->judul }}</h3>
                    </div>
                    <p class="mt-1 text-sm whitespace-pre-line text-slate-600">{{ $info->isi }}</p>
                    <p class="mt-2 text-[11px] text-slate-400">
                        {{ \App\Support\Tanggal::lengkap($info->created_at) }} WITA
                    </p>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('pengumuman.pin', $info) }}">
                        @csrf
                        <button class="rounded-lg border px-2.5 py-1.5 text-xs font-medium {{ $info->pinned ? 'border-slate-300 text-slate-600 hover:bg-slate-50' : 'border-amber-300 text-amber-700 hover:bg-amber-100' }}">
                            {{ $info->pinned ? 'Lepas pin' : 'Pin di beranda' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('pengumuman.destroy', $info) }}"
                          onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <p class="font-medium text-slate-700">Belum ada pengumuman</p>
            <p class="mt-1 text-sm text-slate-500">Tulis pengumuman pertama lewat form di atas.</p>
        </div>
    @endforelse
@endsection
