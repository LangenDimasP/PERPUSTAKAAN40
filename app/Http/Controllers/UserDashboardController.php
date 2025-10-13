<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\DB;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('home');
        }

        $user = auth()->user();

        // Buku terpopuler minggu ini
        $popularBooks = Book::withCount([
            'borrowings' => function ($query) {
                $query->where('borrowed_at', '>=', now()->subWeek());
            }
        ])
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        // Ambil kategori buku yang pernah dipinjam user (dan tidak null)
        $userCategories = Borrowing::where('user_id', $user->id)
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->whereNotNull('books.category')
            ->pluck('books.category')
            ->unique()
            ->filter();

        // Rekomendasi: buku dengan kategori yang sama, belum pernah dipinjam user
        $recommendedBooks = collect();
        if ($userCategories->count() > 0) {
            $recommendedBooks = Book::whereIn('category', $userCategories)
                ->whereNotIn('id', function ($query) use ($user) {
                    $query->select('book_id')->from('borrowings')->where('user_id', $user->id);
                })
                ->take(5)
                ->get();
        }

        $borrowHistory = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        // --- DATA UNTUK CHART JS ---

        // Donut chart: status buku
        $booked = Borrowing::where('user_id', $user->id)->where('status', 'booked')->count();
        $borrowed = Borrowing::where('user_id', $user->id)->where('status', 'borrowed')->count();
        $returned = Borrowing::where('user_id', $user->id)->where('status', 'returned')->count();

        // Bar chart: top 5 kategori buku terpopuler (berdasarkan peminjaman)
        $topCategories = DB::table('borrowings')
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->whereNotNull('books.category')
            ->whereIn('borrowings.status', ['borrowed', 'returned'])
            ->select('books.category', DB::raw('COUNT(*) as total'))
            ->groupBy('books.category')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category,
                    'count' => $item->total,
                ];
            });

        // Line chart: peminjaman per hari (7 hari terakhir)
        $borrowingsPerDay = [];
        $today = now();
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->format('Y-m-d');
            $count = Borrowing::where('user_id', $user->id)
                ->whereDate('borrowed_at', $date)
                ->count();
            $borrowingsPerDay[] = [
                'date' => $date,
                'count' => $count,
            ];
        }

        // Trend: bandingkan hari ini vs kemarin
        $todayCount = $borrowingsPerDay[6]['count'];
        $yesterdayCount = $borrowingsPerDay[5]['count'];
        $trend = $yesterdayCount == 0
            ? ($todayCount > 0 ? 100 : 0)
            : round((($todayCount - $yesterdayCount) / max(1, $yesterdayCount)) * 100);

        return view('user.dashboard', compact(
            'popularBooks',
            'recommendedBooks',
            'borrowHistory',
            'booked',
            'borrowed',
            'returned',
            'topCategories',
            'borrowingsPerDay',
            'trend',
            'todayCount',
            'yesterdayCount'
        ));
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