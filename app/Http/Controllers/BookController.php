<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Extension;
use App\Models\Notification;
use App\Models\Queue;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'reviews.user', 'borrowings']);

        // Apply search filter if exists
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%$q%")
                    ->orWhere('author', 'like', "%$q%")
                    ->orWhere('synopsis', 'like', "%$q%")
                    ->orWhere('publisher', 'like', "%$q%")
                    ->orWhere('isbn', 'like', "%$q%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Apply availability filter
        if ($request->filled('availability')) {
            switch ($request->availability) {
                case 'available':
                    $query->where('available_copies', '>', 0);
                    break;
                case 'unavailable':
                    $query->where('available_copies', 0);
                    break;
            }
        }

        // Apply publication year filter
        if ($request->filled('year')) {
            $query->where('publication_year', $request->year);
        }

        // Apply sort
        switch ($request->sort) {
            case 'rating':
                $query->withAvg('reviews', 'rating')
                    ->orderByDesc('reviews_avg_rating');
                break;
            case 'newest':
                $query->orderBy('publication_year', 'desc');
                break;
            case 'most_borrowed':
                $query->withCount([
                    'borrowings' => function ($q) {
                        $q->where('borrowed_at', '>=', now()->subMonth());
                    }
                ])
                    ->orderByDesc('borrowings_count');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        // Get unique categories for dropdown
        $categories = Book::distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->sort()
            ->values();

        // Get unique publication years for dropdown
        $years = Book::distinct()
            ->whereNotNull('publication_year')
            ->pluck('publication_year')
            ->sort()
            ->values();

        // Get books with pagination
        $books = $query->paginate(12)->withQueryString();

        // Calculate additional data for each book
        $books->each(function ($book) {
            // Average rating
            $book->average_rating = $book->reviews->avg('rating') ?? 0;

            // Borrow count last month
            $book->monthly_borrows = $book->borrowings
                ->where('borrowed_at', '>=', now()->subMonth())
                ->count();

            // Review count
            $book->review_count = $book->reviews->count();

            // Queue count
            $book->queue_count = $book->queues()
                ->where('status', 'waiting')
                ->count();
        });

        return view('books.index', compact(
            'books',
            'categories',
            'years',
            'request'
        ));
    }

    private function checkStudentBorrowLimit($userId)
    {
        // Hitung total buku yang sedang dipinjam atau dipesan
        $activeBookCount = \App\Models\Borrowing::where('user_id', $userId)
            ->whereIn('status', ['booked', 'borrowed'])
            ->count();

        // Batas maksimal siswa adalah 2 buku
        return $activeBookCount >= 2;
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }


    public function show(Book $book)
    {
        $userCanReview = false;
        $userReview = null;

        if (auth()->check()) {
            $user = auth()->user();
            // Check if user has returned this book
            $hasReturnedBook = $user->borrowings()
                ->where('book_id', $book->id)
                ->where('status', 'returned')
                ->exists();

            $userCanReview = $hasReturnedBook;

            if ($userCanReview) {
                $userReview = $book->reviews()
                    ->where('user_id', $user->id)
                    ->first();
            }
        }

        return view('books.show', [
            'book' => $book,
            'userCanReview' => $userCanReview,
            'userReview' => $userReview
        ]);
    }

    public function book(Request $request, Book $book)
    {
        $user = Auth::user();

        // Cek sanksi
        if ($user->is_sanctioned) {
            return redirect()->back()->with('error', 'Akun Anda sedang disanksi. Harap selesaikan sanksi terlebih dahulu.');
        }

        // TAMBAHKAN PENGECEKAN BATAS PEMINJAMAN UNTUK SISWA DI SINI
        if ($user->role === 'student') {
            if ($this->checkStudentBorrowLimit($user->id)) {
                return redirect()->back()->with('error', 'Anda sudah mencapai batas maksimal peminjaman (2 buku). Kembalikan buku yang dipinjam sebelum meminjam yang baru.');
            }
        }

        // Check if user has any active borrowing for this book
        if ($user->role === 'student') {
            $activeBorrowing = Borrowing::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['booked', 'borrowed'])
                ->first();
        
            if ($activeBorrowing) {
                if ($activeBorrowing->status === 'booked') {
                    return redirect()->back()->with('error', 'Anda sudah memesan buku ini dan menunggu konfirmasi.');
                } else {
                    return redirect()->back()->with('error', 'Anda sedang meminjam buku ini. Harap kembalikan terlebih dahulu.');
                }
            }
        }

        // Check available copies
        if ($book->available_copies <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        if ($user->role === 'teacher') {
            $request->validate([
                'quantity' => 'required|integer|min:1|max:' . $book->available_copies,
            ]);
        
            $quantity = $request->quantity;
        
            $borrowing = Borrowing::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'status' => 'booked',
                'booked_at' => now(),
                'booking_time' => now(),
                'quantity' => $quantity,
            ]);
        
            $book->decrement('available_copies', $quantity);
        
            Notification::create([
                'user_id' => $user->id,
                'type' => 'booking_request',
                'message' => "Permintaan peminjaman buku '{$book->title}' ($quantity buku) telah dibuat. Menunggu konfirmasi admin.",
                'is_read' => false,
            ]);
        
            // Redirect ke halaman history (riwayat peminjaman) untuk teacher
            return redirect()->route('user.history')->with('success', 'Buku berhasil dipesan. Menunggu konfirmasi admin.');
        }

        // Logika untuk siswa (default: 1 buku)
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'booked',
            'booked_at' => now(),
            'booking_time' => now(), // Set booking_time ke waktu sekarang untuk siswa
            'quantity' => 1,
        ]);

        // Kurangi stok untuk siswa
        $book->decrement('available_copies');

        // Notifikasi untuk siswa
        Notification::create([
            'user_id' => $user->id,
            'type' => 'booking_request',
            'message' => "Permintaan peminjaman buku '{$book->title}' telah dibuat. Menunggu konfirmasi admin.",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Buku berhasil dipesan. Menunggu konfirmasi admin.');
    }

    public function preOrder(Book $book)
    {
        $user = Auth::user();

        if ($user->is_sanctioned) {
            return redirect()->back()->with('error', 'Akun Anda sedang disanksi. Harap selesaikan sanksi terlebih dahulu.');
        }

        $existingQueue = Queue::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->exists();

        if ($existingQueue) {
            return redirect()->back()->with('error', 'Anda sudah berada di antrean untuk buku ini.');
        }

        Queue::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'queued_at' => now(),
        ]);

        Notification::create([
            'user_id' => $user->id,
            'type' => 'queue_added',
            'message' => "Anda telah masuk antrean untuk buku '{$book->title}'.",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Anda berhasil masuk antrean untuk buku ini.');
    }

    public function cancelBooking(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== Auth::user()->id || $borrowing->status !== 'booked') {
            return redirect()->back()->with('error', 'Akses tidak diizinkan.');
        }

        $borrowing->book->increment('available_copies');
        $borrowing->delete();

        Notification::create([
            'user_id' => $borrowing->user_id,
            'type' => 'booking_cancelled',
            'message' => "Pemesanan buku '{$borrowing->book->title}' telah dibatalkan.",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Pemesanan buku dibatalkan.');
    }

    public function requestExtension(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->user_id !== Auth::user()->id || $borrowing->status !== 'borrowed') {
            return redirect()->back()->with('error', 'Akses tidak diizinkan.');
        }

        $request->validate([
            'new_due_date' => 'required|date|after:' . $borrowing->due_date,
        ]);

        Extension::create([
            'borrowing_id' => $borrowing->id,
            'new_due_date' => $request->new_due_date,
            'status' => 'pending',
        ]);

        Notification::create([
            'user_id' => $borrowing->user_id,
            'type' => 'extension_request',
            'message' => "Permintaan perpanjangan untuk buku '{$borrowing->book->title}' telah dibuat.",
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Permintaan perpanjangan telah dikirim.');
    }

    public function apiShow(Book $book)
    {
        $average_rating = $book->reviews()->avg('rating');
    
        return response()->json([
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'publisher' => $book->publisher,
            'publication_year' => $book->publication_year,
            'isbn' => $book->isbn,
            'synopsis' => $book->synopsis,
            'cover_image' => $book->cover_image
                ? asset('storage/' . $book->cover_image)
                : asset('images/default-cover.png'),
            'category' => $book->category,
            'average_rating' => $average_rating ? round($average_rating, 1) : null,
            'available_copies' => $book->available_copies,
            'rating_count' => $book->reviews()->count(),
        ]);
    }

    public function queue(Book $book)
    {
        $user = auth()->user();

        // Check if user already has an active queue for this book
        $existingQueue = Queue::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'waiting')
            ->first();

        if ($existingQueue) {
            return redirect()->back()->with('error', 'Anda sudah berada dalam antrean untuk buku ini.');
        }

        // Create new queue
        Queue::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'waiting'
        ]);

        return redirect()->back()->with('success', 'Anda telah masuk dalam antrean peminjaman.');
    }
    public function categories()
    {
        // Ambil semua kategori unik dari tabel books (atau dari tabel categories jika ada)
        $categories = Book::whereNotNull('category')->pluck('category')->unique()->sort()->values();

        return view('books.categories', compact('categories'));
    }

    public function categoryBooks($category)
    {
        $books = Book::where('category', $category)->orderBy('created_at', 'desc')->paginate(12);

        return view('books.category-books', compact('books', 'category'));
    }
        public function apiIndex(Request $request): JsonResponse
    {
        $query = Book::with(['category', 'reviews.user', 'borrowings']);

        // Apply search filter if exists
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%$q%")
                    ->orWhere('author', 'like', "%$q%")
                    ->orWhere('synopsis', 'like', "%$q%")
                    ->orWhere('publisher', 'like', "%$q%")
                    ->orWhere('isbn', 'like', "%$q%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Apply availability filter
        if ($request->filled('availability')) {
            switch ($request->availability) {
                case 'available':
                    $query->where('available_copies', '>', 0);
                    break;
                case 'unavailable':
                    $query->where('available_copies', 0);
                    break;
            }
        }

        // Apply publication year filter
        if ($request->filled('year')) {
            $query->where('publication_year', $request->year);
        }

        // Apply sort
        switch ($request->sort) {
            case 'rating':
                $query->withAvg('reviews', 'rating')
                    ->orderByDesc('reviews_avg_rating');
                break;
            case 'newest':
                $query->orderBy('publication_year', 'desc');
                break;
            case 'most_borrowed':
                $query->withCount([
                    'borrowings' => function ($q) {
                        $q->where('borrowed_at', '>=', now()->subMonth());
                    }
                ])
                    ->orderByDesc('borrowings_count');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        // Get books with pagination
        $books = $query->paginate(12)->withQueryString();

        // Calculate additional data for each book (sama seperti di index)
        $books->each(function ($book) {
            $book->average_rating = $book->reviews->avg('rating') ?? 0;
            $book->monthly_borrows = $book->borrowings
                ->where('borrowed_at', '>=', now()->subMonth())
                ->count();
            $book->review_count = $book->reviews->count();
            $book->queue_count = $book->queues()
                ->where('status', 'waiting')
                ->count();
        });

        // Return JSON response untuk AJAX
        return response()->json([
            'books' => $books->items(), // Array objek buku
            'pagination' => $books->links()->toHtml(), // HTML pagination (opsional, jika JavaScript butuh)
            'current_page' => $books->currentPage(),
            'last_page' => $books->lastPage(),
            'total' => $books->total(),
        ]);
    }

    public function suggest(Request $request)
    {
        $q = $request->input('q');
        if (!$q) return response()->json([]);
    
        // Cari berdasarkan judul, penulis, atau penerbit
        $query = Book::where(function ($query) use ($q) {
            $query->where('title', 'like', "%{$q}%")
                  ->orWhere('author', 'like', "%{$q}%")
                  ->orWhere('publisher', 'like', "%{$q}%")
                  ->orWhere('synopsis', 'like', "%{$q}%")
                  ->orWhere('isbn', 'like', "%{$q}%");
        });
    
        $total = $query->count(); // Total hasil pencarian (semua)
    
        $books = $query->limit(5)
            ->get(['id', 'title', 'author', 'publisher', 'cover_image']);
    
        $result = $books->map(function($book) {
            $average_rating = $book->reviews()->avg('rating') ?? 0;
            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'publisher' => $book->publisher,
                'cover' => $book->cover_image ? asset('storage/' . $book->cover_image) : asset('images/default-cover.png'),
                'rating' => round($average_rating, 1),
            ];
        });
    
        return response()->json([
            'books' => $result,
            'total' => $total,
        ]);
    }
    public function getByIsbn($isbn)
    {
        // Bersihkan ISBN dari karakter non-alphanumeric (termasuk dash)
        $cleanIsbn = preg_replace('/[^0-9Xx]/', '', $isbn);
    
        // Cari buku dengan ISBN yang sudah dibersihkan
        $book = Book::whereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') = ?", [$cleanIsbn])->first();
    
        if ($book) {
            return response()->json([
                'success' => true,
                'book' => $book
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan'
            ]);
        }
    }

}