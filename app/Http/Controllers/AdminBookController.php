<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'publisher' => 'required|string|max:255',
        'isbn' => 'required|string|max:255|unique:books',
        'publication_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
        'synopsis' => 'nullable|string',
        'cover_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'total_copies' => 'required|integer|min:1',
        'available_copies' => 'required|integer|min:0',
        'category' => 'required|string|exists:categories,name'
    ]);

    if ($request->hasFile('cover_image')) {
        $path = $request->file('cover_image')->store('book-covers', 'public');
        $validated['cover_image'] = $path;
    }

    $book = Book::create($validated);

    return redirect()
        ->route('admin.books.index')
        ->with('success', 'Buku berhasil ditambahkan');
}

    public function edit(Book $book)
{
    $categories = Category::all();
    return view('admin.books.edit', compact('book', 'categories'));
}

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn,' . $book->id,
            'publisher' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'synopsis' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'total_copies' => 'required|integer|min:1',
            'available_copies' => 'required|integer|min:0|lte:total_copies',
            'category' => 'required|exists:categories,name',
        ]);
    
        $data = $request->all();
    
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }
    
        $book->update($data);
    
        // Proses antrean otomatis jika stok bertambah
        while ($book->available_copies > 0) {
            $queue = \App\Models\Queue::where('book_id', $book->id)
                ->where('status', 'waiting')
                ->orderBy('queued_at')
                ->first();
    
            if (!$queue) break;
    
            // Buat peminjaman status booked
            \App\Models\Borrowing::create([
                'user_id' => $queue->user_id,
                'book_id' => $book->id,
                'status' => 'booked',
                'booked_at' => now(),
                'quantity' => 1,
            ]);
    
            // Kurangi stok buku
            $book->decrement('available_copies');
    
            // Update status antrean
            $queue->status = 'processed';
            $queue->save();
    
            // (Opsional) Kirim notifikasi ke user
            \App\Models\Notification::create([
                'user_id' => $queue->user_id,
                'type' => 'queue_processed',
                'message' => "Buku '{$book->title}' sudah tersedia. Silakan konfirmasi ke admin untuk peminjaman.",
                'is_read' => false,
            ]);
        }
    
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }
    public function destroy(Book $book)
    {
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }
}