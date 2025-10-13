<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Extension;
use App\Models\Queue;
use App\Models\Book;
use App\Models\GuestBorrowing;

class LibrarianController extends Controller
{
    public function dashboard(Request $request)
    {
        // Ambil parameter pencarian (opsional)
        $borrowingId = $request->input('borrowing_id');
        $returnId = $request->input('return_id');
        $extensionId = $request->input('extension_id');
    
        // Statistik
        $pendingBorrowings = Borrowing::where('status', 'booked')->count();
        $pendingReturns = Borrowing::where('status', 'borrowed')->count();
        $pendingExtensions = Extension::where('status', 'pending')->count();
        $overdueBooks = Borrowing::where('status', 'overdue')->count();
    
        // Konfirmasi Peminjaman
        $borrowingsQuery = Borrowing::with(['user', 'book'])
            ->where('status', 'booked')
            ->orderBy('created_at', 'desc');
        if ($borrowingId) {
            $borrowingsQuery->where('id', $borrowingId);
        }
        $borrowings = $borrowingsQuery->get();
    
        // Pengembalian
        $returnsQuery = Borrowing::with(['user', 'book'])
            ->where('status', 'borrowed')
            ->orderBy('borrowed_at', 'desc');
        if ($returnId) {
            $returnsQuery->where('id', $returnId);
        }
        $returns = $returnsQuery->get();
    
        // Perpanjangan
        $extensionsQuery = Extension::with(['borrowing.user', 'borrowing.book'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc');
        if ($extensionId) {
            $extensionsQuery->where('id', $extensionId);
        }
        $extensions = $extensionsQuery->get();
    
        // Keterlambatan
        $overdueBorrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'overdue')
            ->orderBy('due_date', 'asc')
            ->get();
    
        // Guest Borrowings
        $guestBorrowings = GuestBorrowing::where('status', 'borrowed')->paginate(10);
        $guestBorrowings->getCollection()->transform(function ($borrowing) {
            $borrowing->books = Book::whereIn('id', $borrowing->book_ids ?: [])->get();
            return $borrowing;
        });
    
        return view('librarian.dashboard', compact(
            'pendingBorrowings',
            'pendingReturns',
            'pendingExtensions',
            'overdueBooks',
            'borrowings',
            'returns',
            'extensions',
            'overdueBorrowings',
            'guestBorrowings'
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
    public function guestBorrowings(Request $request)
    {
        $search = $request->get('search');
        $query = GuestBorrowing::query();
    
        if ($search) {
            $query->where('phone', 'like', '%' . $search . '%');
        }
    
        $guestBorrowings = $query->paginate(10);
    
        return view('librarian.guest-borrowings', compact('guestBorrowings'));
    }

public function createGuestBorrowing()
{
    return view('librarian.create-guest-borrowing');
}
public function printGuestBorrowing($id)
{
    $borrowing = \App\Models\GuestBorrowing::findOrFail($id);
    $books = \App\Models\Book::whereIn('id', $borrowing->book_ids ?: [])->get();
    return view('librarian.print-guest-borrowing', compact('borrowing', 'books'));
}

public function storeGuestBorrowing(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'book_ids' => 'required|string', // Ubah ke string karena dikirim sebagai comma-separated
    ]);

    // Parse book_ids dari string comma-separated menjadi array
    $bookIds = array_map('intval', explode(',', $request->book_ids));

    // Validasi manual untuk array book_ids
    if (count($bookIds) < 1 || count($bookIds) > 2) {
        return back()->withErrors(['book_ids' => 'Pilih 1 atau 2 buku']);
    }

    // Validasi setiap ID buku ada di database
    foreach ($bookIds as $bookId) {
        if (!Book::where('id', $bookId)->exists()) {
            return back()->withErrors(['book_ids' => 'Buku tidak valid']);
        }
    }

    // Check if books are available
    foreach ($bookIds as $bookId) {
        $book = Book::find($bookId);
        if ($book->available_copies < 1) {
            return back()->withErrors(['book_ids' => 'Buku ' . $book->title . ' tidak tersedia']);
        }
    }

    $borrowing = GuestBorrowing::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'book_ids' => $bookIds, // Simpan sebagai array
        'borrowed_at' => now(),
        'due_date' => now()->addDays(7),
        'status' => 'borrowed'
    ]);

    // Decrease available copies
    foreach ($bookIds as $bookId) {
        Book::find($bookId)->decrement('available_copies');
    }

    return redirect()->route('librarian.guest-borrowings.index')->with('success', 'Peminjaman tamu berhasil dibuat');
}

public function returnGuestBorrowing($id)
{
    $borrowing = GuestBorrowing::findOrFail($id);
    
    if ($borrowing->status === 'returned') {
        return back()->with('info', 'Buku sudah dikembalikan');
    }

    $borrowing->update([
        'status' => 'returned',
        'returned_at' => now()
    ]);

    // Increase available copies
    foreach ($borrowing->book_ids as $bookId) {
        Book::find($bookId)->increment('available_copies');
    }

    return back()->with('success', 'Pengembalian tamu berhasil');
}
}