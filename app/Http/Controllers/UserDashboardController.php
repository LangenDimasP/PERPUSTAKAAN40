<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {

        if (!auth()->check()) {
        return redirect()->route('home'); // atau route('welcome')
    }
        // Buku terpopuler minggu ini
        $popularBooks = Book::withCount(['borrowings' => function ($query) {
            $query->where('borrowed_at', '>=', now()->subWeek());
        }])
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        // Ambil kategori buku yang pernah dipinjam user (dan tidak null)
        $userCategories = Borrowing::where('user_id', Auth::user()->id)
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->whereNotNull('books.category')
            ->pluck('books.category')
            ->unique()
            ->filter(); // filter() untuk menghapus null/empty value

        // Rekomendasi: buku dengan kategori yang sama, belum pernah dipinjam user
        $recommendedBooks = collect();
        if ($userCategories->count() > 0) {
            $recommendedBooks = Book::whereIn('category', $userCategories)
                ->whereNotIn('id', function ($query) {
                    $query->select('book_id')->from('borrowings')->where('user_id', Auth::user()->id);
                })
                ->take(5)
                ->get();
        }
$borrowHistory = Borrowing::with('book')
        ->where('user_id', Auth::user()->id)
        ->orderByDesc('created_at')
        ->get();

    return view('user.dashboard', compact('popularBooks', 'recommendedBooks', 'borrowHistory'));
}

public function borrowHistory()
{
    $allHistory = Borrowing::with('book')
        ->where('user_id', Auth::user()->id)
        ->orderByDesc('created_at')
        ->get();

    return view('user.borrow-history', compact('allHistory'));
}

public function history(Request $request)
{
    $tab = $request->get('tab', 'borrow');
    $status = $request->get('status', 'all');
    $user = auth()->user();

    $query = Borrowing::with(['book', 'user'])
        ->where('user_id', $user->id)
        ->whereIn('status', ['booked', 'borrowed', 'returned', 'overdue']);

    if ($status !== 'all') {
        $query->where('status', $status);
    }

    $borrowHistory = $query->orderBy('created_at', 'desc')
        ->paginate(9)
        ->withQueryString();

    // Get queue history (jika ingin pagination juga, tambahkan paginate di sini)
    $queueHistory = Queue::with('book')
        ->where('user_id', $user->id)
        ->whereIn('status', ['waiting', 'notified', 'processed', 'cancelled'])
        ->orderBy('created_at', 'desc')
        ->get();

    return view('user.history', compact('borrowHistory', 'queueHistory', 'tab', 'status'));
}
public function dashboard()
{
    if (!auth()->check()) {
        return redirect()->route('welcome');
    }
}
}