<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('Auth check: ', ['is_authenticated' => auth()->check()]);
        if (auth()->check()) {
            Log::info('User role: ', ['is_admin' => auth()->user()->is_admin]);
        }

        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('login')->with('error', 'You must be an admin to access this page.');
        }

        return $next($request);
    }
}