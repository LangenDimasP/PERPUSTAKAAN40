<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserVerification
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->is_verified) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda belum diverifikasi oleh admin. Silakan tunggu verifikasi.');
        }

        return $next($request);
    }
}