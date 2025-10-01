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
        try {
            // Check if user owns the review
            if ($review->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Akses tidak diizinkan.');
            }

            $bookTitle = $review->book->title;
            $review->delete();

            // Create notification
            Notification::create([
                'user_id' => Auth::id(),
                'type' => 'review_deleted',
                'message' => "Ulasan untuk buku '{$bookTitle}' telah dihapus.",
                'is_read' => false,
            ]);

            // Log the action
            Log::info('Review deleted', [
                'user_id' => Auth::id(),
                'review_id' => $review->id,
            ]);

            return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Failed to delete review', [
                'user_id' => Auth::id(),
                'review_id' => $review->id,
                'error' => $e->getMessage(),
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