<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class AturVersi
{
    /**
     * Simpan versi aplikasi di sesi dan tentukan apakah pemilih versi tampil.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sesi = $request->session();

        if (! in_array($sesi->get('versi'), ['v1', 'v2'], true)) {
            $sesi->put('versi', 'v2');
        }

        $tampilPemilih = ! $sesi->has('versi_ditanyakan');
        $sesi->put('versi_ditanyakan', true);

        View::share('versi', $sesi->get('versi'));
        View::share('tampilPemilihVersi', $tampilPemilih);

        return $next($request);
    }
}
