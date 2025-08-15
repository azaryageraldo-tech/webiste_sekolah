<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan ini ada
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Periksa apakah pengguna sudah login
        // 2. Jika sudah login, periksa apakah dia adalah admin (is_admin == 1)
        if (Auth::check() && Auth::user()->is_admin) {
            // Jika ya, izinkan untuk melanjutkan ke halaman tujuan
            return $next($request);
        }

        // Jika tidak, alihkan pengguna ke halaman dashboard biasa
        return redirect('/dashboard');
    }
}