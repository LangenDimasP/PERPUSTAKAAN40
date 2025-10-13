<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->take(5)->get();
        return view('profile.show', compact('user', 'notifications'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
    
        $rules = [
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cropped_photo' => 'nullable|string',
        ];
    
        // Untuk siswa, hanya bisa update data sekali (jika masih kosong)
        if ($user->role === 'student') {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255|unique:users,email,' . $user->id;
            $rules['class'] = 'required|in:X,XI,XII';
            $rules['major'] = 'required|in:RPL,DKV 1,DKV 2,BR,MP,AK';
            $rules['nisn'] = 'required|string|max:255';
    
            // Cek jika sudah pernah diisi, maka tidak bisa diubah lagi
            $locked = $user->name && $user->email && $user->class && $user->major && $user->nisn;
        } else if ($user->role === 'teacher') {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255|unique:users,email,' . $user->id;
            $rules['nim_nip'] = 'required|string|max:255';
            $locked = false; // Guru bebas update
        } else {
            $locked = false;
        }
    
        if (isset($locked) && $locked) {
            // Hanya boleh update foto profil saja
            $data = $request->validate([
                'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'cropped_photo' => 'nullable|string',
            ]);
        } else {
            $data = $request->validate($rules);
        }
    
        try {
            // Handle cropped photo
            if ($request->has('cropped_photo') && $request->cropped_photo) {
                // Validasi format awal
                if (!str_starts_with($request->cropped_photo, 'data:image/')) {
                    throw new \Exception('Format cropped_photo tidak valid');
                }
        
                // Delete old photo if exists
                if ($user->profile_photo) {
                    \Storage::delete('public/' . $user->profile_photo);
                }
        
                // Process base64 image
                $image_parts = explode(";base64,", $request->cropped_photo);
                if (count($image_parts) === 2) {
                    $image_type_aux = explode("image/", $image_parts[0]);
                    $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'png';
                    $image_base64 = base64_decode($image_parts[1]);
        
                    // Generate filename
                    $filename = 'profile-photos/' . uniqid() . '.' . $image_type;
                    
                    // Save image
                    \Storage::disk('public')->put($filename, $image_base64);
                    
                    $data['profile_photo'] = $filename;
                } else {
                    throw new \Exception('Format cropped_photo tidak valid');
                }
            }
            // Handle regular photo upload if no cropped photo
            else if ($request->hasFile('profile_photo')) {
                if ($user->profile_photo) {
                    \Storage::delete('public/' . $user->profile_photo);
                }
                $data['profile_photo'] = $request->file('profile_photo')
                    ->store('profile-photos', 'public');
            }
    
            // Jika sudah terkunci, jangan update field lain selain foto profil
            if (isset($locked) && $locked) {
                unset($data['name'], $data['email'], $data['class'], 
                      $data['major'], $data['nisn']);
            }
    
            // Remove cropped_photo from data before update
            unset($data['cropped_photo']);
    
            $user->update($data);
    
            return back()->with('status', 'profile-updated')
                        ->with('success', 'Profil berhasil diperbarui');
    
        } catch (\Exception $e) {
            \Log::error('Profile update error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui profil')
                        ->withInput();
        }
    }
}