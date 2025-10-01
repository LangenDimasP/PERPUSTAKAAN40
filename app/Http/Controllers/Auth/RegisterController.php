<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/register/success';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:student,teacher'],
            'id_card_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);
    }

   protected function create(array $data)
{
    try {
        $path = null;
        if (request()->hasFile('id_card_image')) {
            $file = request()->file('id_card_image');
            $path = $file->store('id-cards', 'public');
            
            if (!$path) {
                throw new \Exception('Gagal mengupload file');
            }
        }

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'id_card_image' => $path,
            'is_verified' => false
        ]);
    } catch (\Exception $e) {
        \Log::error('Upload Error: ' . $e->getMessage());
        throw $e;
    }
}

    // Override the register method
    public function register(Request $request)
{
    $this->validator($request->all())->validate();

    try {
        event(new Registered($user = $this->create($request->all())));
        
        return redirect()
            ->route('register.success')
            ->with('success', 'Registrasi berhasil! Silakan tunggu verifikasi dari admin.');
    } catch (\Exception $e) {
        return back()
            ->withInput()
            ->withErrors(['id_card_image' => 'Gagal mengupload file. Silakan coba lagi.']);
    }
}
}