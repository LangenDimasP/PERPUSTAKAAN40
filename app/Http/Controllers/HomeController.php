<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Remove middleware if you want public access
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        // Get popular books (top 4 by rating)
        $popularBooks = Book::withCount('reviews')
        ->withAvg('reviews', 'rating')
        ->having('reviews_count', '>', 0)
        ->orderByDesc('reviews_avg_rating')
        ->take(4)
        ->get();

    // Get categories with book count
    $categories = Book::select('category')
        ->selectRaw('COUNT(*) as books_count')
        ->whereNotNull('category')
        ->groupBy('category')
        ->get();

        // Get recently added books
        $recentBooks = Book::latest()
            ->take(4)
            ->get();

        // Get statistics
        $stats = [
            'total_books' => Book::count(),
            'total_categories' => Category::count(),
            'total_borrowed' => \App\Models\Borrowing::where('status', 'borrowed')->count(),
            'active_users' => \App\Models\User::where('role', 'student')->count()
        ];

        if (auth()->check()) {
        return redirect()->route('user.dashboard');
    }

        return view('welcome', compact(
            'popularBooks',
            'categories',
            'recentBooks',
            'stats'
        ));
    }

    /**
     * Show the authenticated user dashboard.
     */
    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Get user's active borrowings
        $activeBorrowings = $user->borrowings()
            ->with('book')
            ->whereIn('status', ['borrowed', 'booked'])
            ->latest()
            ->take(5)
            ->get();

        // Get user's borrowing history
        $borrowingHistory = $user->borrowings()
            ->with('book')
            ->where('status', 'returned')
            ->latest()
            ->take(5)
            ->get();

        // Get recommended books based on user's interests
        $recommendedBooks = Book::whereHas('reviews', function ($query) {
                $query->where('rating', '>=', 4);
            })
            ->inRandomOrder()
            ->take(4)
            ->get();

        // Get user's statistics
        $userStats = [
            'total_borrowed' => $user->borrowings()->count(),
            'currently_borrowed' => $user->borrowings()->where('status', 'borrowed')->count(),
            'total_reviews' => $user->reviews()->count(),
            'average_rating' => round($user->reviews()->avg('rating'), 1)
        ];

        return view('dashboard', compact(
            'user',
            'activeBorrowings',
            'borrowingHistory',
            'recommendedBooks',
            'userStats'
        ));
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show the contact page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission.
     */
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10'
        ]);

        // Add your contact form processing logic here
        // For example, sending email or saving to database

        return back()->with('success', 'Pesan Anda telah terkirim!');
    }
}