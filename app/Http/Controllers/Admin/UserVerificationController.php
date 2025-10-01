<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\RegistrationApproved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserVerificationController extends Controller
{
    public function index()
    {
        $unverifiedUsers = User::where('is_verified', false)
            ->whereNotNull('id_card_image')
            ->get();
            
        return view('admin.users.verification', compact('unverifiedUsers'));
    }

    public function verify(User $user)
    {
        try {
            // Update user verification status
            $user->update(['is_verified' => true]);

            // Send verification email
            Mail::to($user->email)->send(new RegistrationApproved($user));
            
            // Log success
            Log::info('Verification email sent to: ' . $user->email);

            return redirect()->back()
                ->with('success', 'Pengguna berhasil diverifikasi dan email notifikasi telah dikirim');

        } catch (\Exception $e) {
            // Log error
            Log::error('Verification email failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Pengguna berhasil diverifikasi tetapi gagal mengirim email: ' . $e->getMessage());
        }
    }

    public function reject(User $user)
    {
        try {
            // Delete uploaded ID card
            if ($user->id_card_image) {
                Storage::delete('public/' . $user->id_card_image);
            }

            // Store email before deletion for logging
            $userEmail = $user->email;

            // Delete the user
            $user->delete();

            // Log rejection
            Log::info('User registration rejected and deleted: ' . $userEmail);

            return redirect()->back()
                ->with('success', 'Pengguna ditolak dan dihapus');

        } catch (\Exception $e) {
            // Log error
            Log::error('Failed to reject user: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Gagal menolak pengguna: ' . $e->getMessage());
        }
    }
}