<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    // Daftar peminjaman user
    public function index()
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // Form pengembalian buku
    public function show($id)
    {
        $borrowing = Borrowing::with('book')->findOrFail($id);

        // Pastikan hanya user terkait yang bisa akses
        if ($borrowing->user_id !== Auth::id()) {
            abort(403);
        }

        return view('borrowings.show', compact('borrowing'));
    }

    // Proses pengembalian buku
    public function return(Request $request, $id)
    {
        $borrowing = Borrowing::with('book', 'user')->findOrFail($id);

        // Pastikan hanya user terkait yang bisa mengembalikan
        if ($borrowing->user_id !== Auth::id()) {
            abort(403);
        }

        // Cek apakah sudah dikembalikan
        if ($borrowing->status === 'returned') {
            return redirect()->back()->with('info', 'Buku sudah dikembalikan.');
        }

        $today = now();

        // Cek keterlambatan
        if ($today->gt($borrowing->due_date)) {
            $borrowing->user->is_sanctioned = 1;
            $borrowing->user->save();
        }

        // Update status peminjaman
        $borrowing->status = 'returned';
        $borrowing->returned_at = $today;
        $borrowing->save();

        // Kembalikan stok buku
        $borrowing->book->increment('available_copies', $borrowing->quantity ?? 1);

        return redirect()->route('borrowings.index')->with('success', 'Buku berhasil dikembalikan.');
    }

    // (Opsional) Admin: hapus sanksi user
    public function removeSanction($userId)
    {
        $user = \App\Models\User::findOrFail($userId);
        $user->is_sanctioned = 0;
        $user->save();

        return redirect()->back()->with('success', 'Sanksi berhasil dihapus.');
    }
}