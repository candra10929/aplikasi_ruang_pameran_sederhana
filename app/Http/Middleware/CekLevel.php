<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi route berdasarkan level akun.
 * Contoh: Route::middleware('level:admin') atau Route::middleware('level:mahasiswa,admin')
 */
class CekLevel
{
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        $akun = $request->user();

        if (! $akun || ! in_array($akun->level, $levels, true)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
