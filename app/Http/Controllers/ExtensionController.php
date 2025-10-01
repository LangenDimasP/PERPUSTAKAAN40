<?php

namespace App\Http\Controllers;

use App\Models\Extension;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExtensionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'reason' => 'nullable|string|max:500'
        ]);

        $borrowing = Borrowing::with('book')->findOrFail($request->borrowing_id);

        // Pastikan user yang meminjam yang bisa request perpanjangan
        if ($borrowing->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk perpanjangan ini.');
        }

        // Cek apakah buku masih dalam status borrowed
        if ($borrowing->status !== 'borrowed') {
            return redirect()->back()->with('error', 'Hanya buku yang sedang dipinjam yang bisa diperpanjang.');
        }

        // Cek apakah sudah pernah diperpanjang
        if (!$borrowing->canExtend()) {
            return redirect()->back()->with('error', 'Buku ini sudah pernah diperpanjang atau sudah ada request perpanjangan.');
        }

        // Cek apakah sudah ada request pending
        if ($borrowing->hasExtensionRequest()) {
            return redirect()->back()->with('info', 'Request perpanjangan sudah disubmit dan sedang menunggu persetujuan admin.');
        }

        // Buat request perpanjangan
        $newDueDate = Carbon::parse($borrowing->due_date)->addDays(7);

        Extension::create([
            'borrowing_id' => $borrowing->id,
            'user_id' => Auth::id(),
            'original_due_date' => $borrowing->due_date,
            'new_due_date' => $newDueDate,
            'status' => 'pending',
            'reason' => $request->reason
        ]);

        // Buat notifikasi untuk admin
        Notification::create([
            'user_id' => 1, // Asumsi admin dengan ID 1, sesuaikan dengan sistem Anda
            'type' => 'extension_request',
            'message' => "User " . Auth::user()->name . " meminta perpanjangan untuk buku '{$borrowing->book->title}'",
            'is_read' => false
        ]);

        return redirect()->back()->with('success', 'Request perpanjangan berhasil disubmit. Menunggu persetujuan admin.');
    }
}