@extends('layouts.app')

@section('title', 'Generator Kelompok · KelasKita')

@section('content')
    @php
        $hasilTampil = $hasil;

        if ($hasilTampil->isEmpty() && old('kelompok')) {
            $perId = $mahasiswa->keyBy('id');
            $hasilTampil = collect(old('kelompok'))->map(
                fn ($ids) => collect($ids)
                    ->map(fn ($id) => $perId->get((int) $id))
                    ->filter()
                    ->values()
            );
        }
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Generator Pembagian Kelompok</h1>
        <p class="mt-1 text-sm text-slate-500">
            Bagi {{ $mahasiswa->count() }} mahasiswa secara acak ke beberapa kelompok.
            Anggota tiap kelompok seimbang, selisihnya paling banyak satu orang.
        </p>
    </div>

    @if ($mahasiswa->count() < 2)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Data mahasiswa belum cukup. Tambahkan minimal 2 mahasiswa di
            <a href="{{ route('mahasiswa.index') }}" class="font-medium underline">halaman mahasiswa</a>
            dulu.
        </div>
    @endif

    <form method="POST" action="{{ route('kelompok.bagi') }}"
          class="mb-8 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
        @csrf
        <label class="w-full text-sm sm:w-auto">
            <span class="mb-1 block font-medium text-slate-600">Jumlah kelompok</span>
            <input type="number" name="jumlah_kelompok" min="2" max="10" required
                   value="{{ old('jumlah_kelompok', $jumlahKelompok ?? 4) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm sm:w-40">
        </label>

        <button class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 sm:w-auto">
            Acak kelompok
        </button>

        @error('jumlah_kelompok')
            <span class="w-full text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </form>

    @if ($hasilTampil->isNotEmpty())
        <div class="mb-4 flex items-baseline justify-between gap-3">
            <h2 class="text-lg font-semibold text-slate-900">
                Hasil pembagian · {{ $hasilTampil->count() }} kelompok
            </h2>
            <span class="text-xs text-slate-400">Belum disimpan</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($hasilTampil as $kelompok)
                <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-semibold text-slate-900">Kelompok {{ $loop->iteration }}</h3>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
                            {{ $kelompok->count() }} orang
                        </span>
                    </div>

                    <ol class="mt-3 space-y-1.5 text-sm">
                        @foreach ($kelompok as $anggota)
                            <li class="flex items-baseline gap-2">
                                <span class="w-5 shrink-0 text-right font-mono text-[11px] text-slate-400">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="text-slate-800">{{ $anggota->nama }}</span>
                                <span class="ml-auto font-mono text-[11px] text-slate-400">{{ $anggota->nim }}</span>
                            </li>
                        @endforeach
                    </ol>
                </article>
            @endforeach
        </div>

        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
            <h2 class="text-base font-semibold text-slate-900">Simpan hasil ini?</h2>
            <p class="mt-1 text-sm text-slate-500">
                Hasil acak di atas belum tersimpan. Isi nama tugas dan pilih mata kuliah bila ingin menyimpannya.
                Bila tidak, biarkan saja dan acak ulang kapan perlu.
            </p>

            @if ($mataKuliah->isEmpty())
                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
                    Belum ada mata kuliah. Tambahkan dulu di
                    <a href="{{ route('mata-kuliah.index') }}" class="font-medium underline">halaman mata kuliah</a>.
                </div>
            @endif

            <form method="POST" action="{{ route('kelompok.simpan') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                @csrf

                @foreach ($hasilTampil as $kelompok)
                    @foreach ($kelompok as $anggota)
                        <input type="hidden" name="kelompok[{{ $loop->parent->iteration }}][]" value="{{ $anggota->id }}">
                    @endforeach
                @endforeach

                <label class="text-sm">
                    <span class="mb-1 block font-medium text-slate-600">Mata kuliah</span>
                    <select name="mata_kuliah_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Pilih mata kuliah</option>
                        @foreach ($mataKuliah as $mk)
                            <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id') == $mk->id)>
                                {{ $mk->kode }} · {{ $mk->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('mata_kuliah_id')
                        <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="text-sm">
                    <span class="mb-1 block font-medium text-slate-600">Untuk tugas apa</span>
                    <input type="text" name="nama_tugas" maxlength="150" required
                           value="{{ old('nama_tugas') }}"
                           placeholder="Contoh: Proyek akhir kelompok"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('nama_tugas')
                        <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
                    @enderror
                </label>

                @error('kelompok')
                    <span class="text-xs text-rose-600 sm:col-span-2">{{ $message }}</span>
                @enderror

                <div class="flex flex-wrap gap-2 sm:col-span-2">
                    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                            @disabled($mataKuliah->isEmpty())>
                        Simpan kelompok
                    </button>
                    <a href="{{ route('kelompok.index') }}"
                       class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Tidak, jangan simpan
                    </a>
                </div>
            </form>
        </div>
    @endif

    <div class="mt-10">
        <h2 class="mb-3 text-lg font-semibold text-slate-900">Hasil tersimpan</h2>

        @if ($tersimpan->isEmpty())
            <p class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-500">
                Belum ada hasil kelompok yang disimpan.
            </p>
        @else
            <div class="space-y-4">
                @foreach ($tersimpan as $pembagian)
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-slate-900">{{ $pembagian->nama_tugas }}</h3>
                                <p class="mt-0.5 text-sm text-slate-500">
                                    @if ($pembagian->mataKuliah)
                                        {{ $pembagian->mataKuliah->kode }} · {{ $pembagian->mataKuliah->nama }}
                                    @else
                                        Mata kuliah sudah dihapus
                                    @endif
                                    · {{ $pembagian->jumlah_kelompok }} kelompok
                                    · {{ $pembagian->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('kelompok.destroy', $pembagian) }}">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </form>
                        </div>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($pembagian->daftarKelompok() as $nomor => $anggota)
                                <div class="rounded-lg bg-slate-50 p-3">
                                    <h4 class="text-sm font-semibold text-slate-700">Kelompok {{ $nomor }}</h4>
                                    <ol class="mt-1.5 space-y-1 text-sm text-slate-700">
                                        @foreach ($anggota as $orang)
                                            <li class="flex items-baseline gap-2">
                                                <span>{{ $orang->mahasiswa?->nama ?? 'Mahasiswa sudah dihapus' }}</span>
                                                <span class="ml-auto font-mono text-[11px] text-slate-400">
                                                    {{ $orang->mahasiswa?->nim }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
