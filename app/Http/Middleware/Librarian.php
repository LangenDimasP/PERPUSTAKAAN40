<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Librarian
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Asumsikan user memiliki kolom 'role' atau gunakan package seperti Spatie Laravel Permission
        // Sesuaikan dengan logika autentikasi Anda
        if (!auth()->check() || auth()->user()->role !== 'librarian') {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}