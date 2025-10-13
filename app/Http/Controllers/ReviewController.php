<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Book $book)
    {
        try {
            $user = Auth::user();

            // Check if user has borrowed this book and returned it
            $hasBorrowed = Borrowing::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->where('status', 'returned')
                ->exists();

            if (!$hasBorrowed) {
                return redirect()->back()
                    ->with('error', 'Anda harus meminjam dan mengembalikan buku ini terlebih dahulu untuk memberikan ulasan.');
            }

            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'required|string|max:1000',
            ]);

            // Check if user already reviewed this book
            $existingReview = Review::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->exists();

            if ($existingReview) {
                return redirect()->back()
                    ->with('error', 'Anda sudah memberikan ulasan untuk buku ini. Hapus ulasan sebelumnya untuk menambahkan ulasan baru.');
            }

            // Create review
            Review::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'rating' => $request->rating,
                'review' => $request->review,
            ]);

            // Create notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'review_submitted',
                'message' => "Ulasan untuk buku '{$book->title}' telah dikirim.",
                'is_read' => false,
            ]);

            // Log the action
            Log::info('Review created', [
                'user_id' => $user->id,
                'book_id' => $book->id,
                'rating' => $request->rating,
            ]);

            return redirect()->back()->with('success', 'Ulasan berhasil dikirim.');
        } catch (\Exception $e) {
            Log::error('Failed to create review', [
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Gagal mengirim ulasan. Coba lagi.');
        }
    }

    public function destroy(Review $review)
    {
        // Tambah log awal untuk debug
        Log::info('Destroy review method called', [
            'user_id' => Auth::id(),
            'review_id' => $review->id ?? 'null',
            'request_method' => request()->method(),
            'request_data' => request()->all(),
            'headers' => request()->headers->all(),
        ]);
    
        try {
            // Check if review exists
            if (!$review) {
                Log::error('Review not found for deletion', ['review_id' => request()->route('review')]);
                return redirect()->back()->with('error', 'Ulasan tidak ditemukan.');
            }
    
            // Check if user owns the review (ubah !== ke != untuk loose comparison)
            if ($review->user_id != Auth::id()) {
                Log::warning('Unauthorized review deletion attempt', [
                    'user_id' => Auth::id(),
                    'review_user_id' => $review->user_id,
                    'review_id' => $review->id,
                ]);
                return redirect()->back()->with('error', 'Akses tidak diizinkan.');
            }
    
            $bookTitle = $review->book->title ?? 'Unknown Book';
    
            // Log sebelum delete
            Log::info('About to delete review', [
                'review_id' => $review->id,
                'book_title' => $bookTitle,
            ]);
    
            $review->delete();
    
            // Log setelah delete
            Log::info('Review deleted successfully', [
                'review_id' => $review->id,
            ]);
    
            // Create notification
            Notification::create([
                'user_id' => Auth::id(),
                'type' => 'review_deleted',
                'message' => "Ulasan untuk buku '{$bookTitle}' telah dihapus.",
                'is_read' => false,
            ]);
    
            return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Failed to delete review - Exception caught', [
                'user_id' => Auth::id(),
                'review_id' => $review->id ?? 'null',
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Gagal menghapus ulasan. Coba lagi.');
        }
    }

    public function index(Book $book)
    {
        $reviews = $book->reviews()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('books.reviews.index', compact('book', 'reviews'));
    }

    public function edit(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses tidak diizinkan.');
        }

        return view('books.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        try {
            if ($review->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Akses tidak diizinkan.');
            }

            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'required|string|max:1000',
            ]);

            $review->update([
                'rating' => $request->rating,
                'review' => $request->review,
            ]);

            // Create notification
            Notification::create([
                'user_id' => Auth::id(),
                'type' => 'review_updated',
                'message' => "Ulasan untuk buku '{$review->book->title}' telah diperbarui.",
                'is_read' => false,
            ]);

            // Log the action
            Log::info('Review updated', [
                'user_id' => Auth::id(),
                'review_id' => $review->id,
            ]);

            return redirect()->route('books.show', $review->book)
                ->with('success', 'Ulasan berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Failed to update review', [
                'user_id' => Auth::id(),
                'review_id' => $review->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Gagal memperbarui ulasan. Coba lagi.');
        }
    }
}