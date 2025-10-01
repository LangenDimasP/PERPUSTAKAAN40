<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Extension;
use App\Models\Queue;

class LibrarianController extends Controller
{
    public function dashboard()
    {
        $pendingBorrowings = Borrowing::where('status', 'booked')->count();
        $pendingReturns = Borrowing::where('status', 'borrowed')->count();
        $pendingExtensions = Extension::where('status', 'pending')->count();
        $overdueBooks = Borrowing::where('status', 'overdue')->count();

        // Data untuk sections - tambahkan ini
        $borrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'booked')
            ->orderBy('created_at', 'desc')
            ->get();

        $returns = Borrowing::with(['user', 'book'])
            ->where('status', 'borrowed')
            ->orderBy('borrowed_at', 'desc')
            ->get();

        $extensions = Extension::with(['borrowing.user', 'borrowing.book'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $overdueBorrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'overdue')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('librarian.dashboard', compact(
            'pendingBorrowings',
            'pendingReturns', 
            'pendingExtensions',
            'overdueBooks',
            'borrowings',
            'returns',
            'extensions',
            'overdueBorrowings'
        ));
    }

    public function borrowings()
    {
        $borrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'booked')
            ->paginate(10);

        return view('librarian.borrowings', compact('borrowings'));
    }

    public function returns()
    {
        $returns = Borrowing::with(['user', 'book'])
            ->where('status', 'borrowed')
            ->paginate(10);

        return view('librarian.returns', compact('returns'));
    }

    public function extensions()
    {
        $extensions = Extension::with(['borrowing.user', 'borrowing.book'])
            ->where('status', 'pending')
            ->paginate(10);

        return view('librarian.extensions', compact('extensions'));
    }

    public function overdue()
    {
        $overdueBooks = Borrowing::with(['user', 'book'])
            ->where('status', 'overdue')
            ->paginate(10);

        return view('librarian.overdue', compact('overdueBooks'));
    }

    public function confirmBorrowing(Request $request, $id)
{
    $borrowing = Borrowing::findOrFail($id);
    $borrowing->update([
        'status' => 'borrowed',
        'borrowed_at' => now(),
        'due_date' => now()->addDays(7)
    ]);

    // Kurangi available_copies buku (bukan stock)
    $borrowing->book->decrement('available_copies');

    return redirect()->back()->with('success', 'Peminjaman berhasil dikonfirmasi');
}

    public function confirmReturn(Request $request, $id)
{
    $borrowing = Borrowing::findOrFail($id);
    $borrowing->update([
        'status' => 'returned',
        'returned_at' => now()
    ]);

    // Update available_copies buku (bukan stock)
    $borrowing->book->increment('available_copies');

    return redirect()->back()->with('success', 'Pengembalian berhasil dikonfirmasi');
}

    public function approveExtension(Request $request, $id)
    {
        $extension = Extension::findOrFail($id);
        $extension->update(['status' => 'approved']);

        // Perpanjang due_date peminjaman
        $extension->borrowing->update([
            'due_date' => $extension->borrowing->due_date->addDays(7)
        ]);

        return redirect()->back()->with('success', 'Perpanjangan berhasil disetujui');
    }

    public function rejectExtension(Request $request, $id)
    {
        $extension = Extension::findOrFail($id);
        $extension->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Perpanjangan ditolak');
    }

    public function storeSanction(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'sanction_type' => 'required|in:warning,fine,suspension',
            'fine_amount' => 'nullable|numeric|min:0',
            'sanction_note' => 'nullable|string|max:500'
        ]);

        $borrowing = Borrowing::findOrFail($request->borrowing_id);
        
        // Update user dengan sanksi
        $borrowing->user->update(['is_sanctioned' => true]);

        // Bisa tambahkan tabel sanksi terpisah jika diperlukan
        // Sanction::create([...]);

        return redirect()->back()->with('success', 'Sanksi berhasil diberikan');
    }
}