<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KelasKita')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-slate-100 text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:gap-4 sm:py-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="grid size-9 place-items-center rounded-xl bg-indigo-600 font-bold text-white">K</span>
                <span>
                    <span class="block text-lg leading-tight font-semibold text-slate-900">KelasKita</span>
                    <span class="block text-xs text-slate-500">Info kelas & tugas kuliah</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <nav class="flex flex-wrap items-center gap-0.5 rounded-xl bg-slate-100 p-1 text-[13px] font-medium sm:gap-1 sm:text-sm">
                    <a href="{{ url('/') }}" @class([
                        'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                        'bg-white text-slate-900 shadow-sm' => request()->is('/'),
                        'text-slate-600 hover:text-slate-900' => ! request()->is('/'),
                    ])>Beranda</a>
                    <a href="{{ url('/tugas') }}" @class([
                        'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                        'bg-white text-slate-900 shadow-sm' => request()->is('tugas*'),
                        'text-slate-600 hover:text-slate-900' => ! request()->is('tugas*'),
                    ])>Tugas</a>
                    <a href="{{ url('/mata-kuliah') }}" @class([
                        'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                        'bg-white text-slate-900 shadow-sm' => request()->is('mata-kuliah*'),
                        'text-slate-600 hover:text-slate-900' => ! request()->is('mata-kuliah*'),
                    ])>Mata Kuliah</a>
                    @if ($versi === 'v2')
                        <a href="{{ url('/pengumuman') }}" @class([
                            'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                            'bg-white text-slate-900 shadow-sm' => request()->is('pengumuman*'),
                            'text-slate-600 hover:text-slate-900' => ! request()->is('pengumuman*'),
                        ])>Pengumuman</a>
                        <a href="{{ url('/kelompok') }}" @class([
                            'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                            'bg-white text-slate-900 shadow-sm' => request()->is('kelompok*'),
                            'text-slate-600 hover:text-slate-900' => ! request()->is('kelompok*'),
                        ])>Kelompok</a>
                        <a href="{{ url('/mahasiswa') }}" @class([
                            'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                            'bg-white text-slate-900 shadow-sm' => request()->is('mahasiswa*'),
                            'text-slate-600 hover:text-slate-900' => ! request()->is('mahasiswa*'),
                        ])>Mahasiswa</a>
                        <a href="{{ url('/kas') }}" @class([
                            'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                            'bg-white text-slate-900 shadow-sm' => request()->is('kas*'),
                            'text-slate-600 hover:text-slate-900' => ! request()->is('kas*'),
                        ])>Kas</a>
                    @endif
                </nav>

                <button
                    type="button"
                    data-buka-versi
                    aria-label="Ganti versi aplikasi"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 transition hover:border-indigo-300 hover:text-indigo-600 focus:outline-2 focus:outline-offset-2 focus:outline-indigo-600"
                >
                    <span class="grid size-5 place-items-center rounded-full bg-slate-900 text-[10px] font-bold text-white">{{ strtoupper($versi) }}</span>
                    <span class="hidden sm:inline">Ganti versi</span>
                </button>

                <button
                    type="button"
                    id="tombol-identitas"
                    aria-label="Lihat identitas pembuat"
                    aria-haspopup="dialog"
                    class="grid size-9 place-items-center rounded-full border border-slate-200 text-slate-500 transition hover:border-indigo-300 hover:text-indigo-600 focus:outline-2 focus:outline-offset-2 focus:outline-indigo-600"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6 sm:py-8">
        @if (session('sukses'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('sukses') }}
            </div>
        @endif

        @if (session('gagal'))
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                {{ session('gagal') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        KelasKita · Waktu Indonesia Tengah (WITA)
    </footer>

    <div
        id="modal-identitas"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-identitas-judul"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4"
    >
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <h2 id="modal-identitas-judul" class="text-base font-semibold text-slate-900">Identitas</h2>
                <button
                    type="button"
                    data-tutup-identitas
                    aria-label="Tutup"
                    class="-mt-1 -mr-1 grid size-7 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                >
                    &times;
                </button>
            </div>

            <dl class="mt-4 space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium tracking-wide text-slate-500 uppercase">Nama</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">MOHAMAD NAZRIL R. DAUD</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium tracking-wide text-slate-500 uppercase">NIM</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">531424083</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium tracking-wide text-slate-500 uppercase">Kelas</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">D</dd>
                </div>
            </dl>

            <p class="mt-5 text-xs text-slate-400">Tertutup otomatis dalam beberapa detik.</p>
        </div>
    </div>
    <div
        id="modal-versi"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-versi-judul"
        data-buka-awal="{{ $tampilPemilihVersi ? '1' : '0' }}"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4"
    >
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="modal-versi-judul" class="text-base font-semibold text-slate-900">Pilih versi KelasKita</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        V2 memakai semua fitur terbaru. V1 versi lama tanpa fitur baru.
                    </p>
                </div>
                <button
                    type="button"
                    data-tutup-versi
                    aria-label="Tutup"
                    class="-mt-1 -mr-1 grid size-7 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                >
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('versi.pilih') }}" class="mt-5 grid gap-3 sm:grid-cols-2">
                @csrf
                <button
                    type="submit"
                    name="versi"
                    value="v1"
                    class="rounded-xl border {{ $versi === 'v1' ? 'border-2 border-indigo-600 bg-indigo-50/60' : 'border-slate-200' }} p-4 text-left transition hover:border-indigo-400"
                >
                    <span class="block text-sm font-semibold text-slate-900">KelasKita V1</span>
                    <span class="mt-1 block text-xs text-slate-500">Jadwal, tugas, dan mata kuliah saja.</span>
                </button>
                <button
                    type="submit"
                    name="versi"
                    value="v2"
                    class="rounded-xl border {{ $versi === 'v2' ? 'border-2 border-indigo-600 bg-indigo-50/60' : 'border-slate-200' }} p-4 text-left transition hover:border-indigo-400"
                >
                    <span class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-slate-900">KelasKita V2</span>
                        <span class="rounded-full bg-indigo-600 px-2 py-0.5 text-[10px] font-semibold text-white">Default</span>
                    </span>
                    <span class="mt-1 block text-xs text-slate-500">Semua fitur: pengumuman, kelompok, mahasiswa, dan kas.</span>
                </button>
            </form>

            <p class="mt-4 text-xs text-slate-400">Menutup otomatis dalam 6 detik. Bila tidak memilih, dipakai V2.</p>
        </div>
    </div>
</body>
</html>
