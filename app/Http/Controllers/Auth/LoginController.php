<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        // Middleware guest sudah otomatis di route auth
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle after user authenticated.
     */
    protected function authenticated(Request $request, $user)
    {
        if (!$user->is_verified) {
            auth()->logout();
            return back()->with('error', 'Admin belum menyetujui pendaftaran akun anda, silahkan coba nanti lagi.');
        }
    }
}