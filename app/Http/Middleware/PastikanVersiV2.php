<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanVersiV2
{
    /**
     * Blokir fitur baru bila pengguna memakai KelasKita V1.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('versi', 'v2') !== 'v2') {
            return redirect()
                ->route('papan')
                ->with('gagal', 'Fitur ini hanya ada di KelasKita V2. Pilih versi V2 dulu.');
        }

        return $next($request);
    }
}
