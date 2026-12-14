<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengumumanRequest;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PengumumanController extends Controller
{
    /**
     * Jumlah maksimal pengumuman yang bisa dipin.
     */
    public const BATAS_PIN = 3;

    public function index(): View
    {
        return view('pengumuman.index', [
            'pengumuman' => Pengumuman::query()
                ->orderByDesc('pinned')
                ->latest()
                ->get(),
            'batasPin' => self::BATAS_PIN,
        ]);
    }

    public function store(StorePengumumanRequest $request): RedirectResponse
    {
        Pengumuman::create($request->validated());

        return redirect()
            ->route('pengumuman.index')
            ->with('sukses', 'Pengumuman berhasil ditambahkan.');
    }

    public function pin(Pengumuman $pengumuman): RedirectResponse
    {
        if (! $pengumuman->pinned
            && Pengumuman::query()->where('pinned', true)->count() >= self::BATAS_PIN) {
            return back()->with('gagal', 'Maksimal 3 pengumuman yang bisa dipin. Lepas pin salah satu dulu.');
        }

        $pengumuman->update(['pinned' => ! $pengumuman->pinned]);

        return back()->with(
            'sukses',
            $pengumuman->pinned ? 'Pengumuman dipin ke atas.' : 'Pin pengumuman dilepas.'
        );
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()
            ->route('pengumuman.index')
            ->with('sukses', 'Pengumuman berhasil dihapus.');
    }
}
