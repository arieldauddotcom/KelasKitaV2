<div class="grid gap-4 sm:grid-cols-2">
    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">NIM</span>
        <input type="text" name="nim" required maxlength="20"
               value="{{ old('nim', $mahasiswa?->nim) }}"
               placeholder="531424083"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('nim')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Nama</span>
        <input type="text" name="nama" required maxlength="120"
               value="{{ old('nama', $mahasiswa?->nama) }}"
               placeholder="Nama lengkap mahasiswa"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('nama')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>
</div>
