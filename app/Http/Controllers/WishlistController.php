<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $wishlists = Auth::user()->wishlists()->with('book')->latest()->get();
        return view('wishlists.index', compact('wishlists'));
    }

    public function toggle(Book $book)
    {
        if (Auth::user()->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Admin tidak bisa menambahkan buku ke wishlist.'
            ], 403);
        }

        $wishlist = Auth::user()->wishlists()->where('book_id', $book->id)->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json([
                'status' => 'removed',
                'message' => 'Buku dihapus dari wishlist'
            ]);
        }

        Auth::user()->wishlists()->create([
            'book_id' => $book->id
        ]);

        return response()->json([
            'status' => 'added',
            'message' => 'Buku ditambahkan ke wishlist'
        ]);
    }

    public function store(Request $request, Book $book)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admin tidak bisa menambahkan buku ke wishlist.');
        }

        $wishlist = Wishlist::firstOrCreate([
            'user_id' => Auth::user()->id,
            'book_id' => $book->id,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Buku berhasil ditambahkan ke wishlist'
            ]);
        }

        return redirect()->back()->with('success', 'Buku ditambahkan ke wishlist.');
    }

    public function destroy(Request $request, Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::user()->id) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Aksi tidak diizinkan'
                ], 403);
            }
            return redirect()->back()->with('error', 'Aksi tidak diizinkan.');
        }
    
        $wishlist->delete();
    
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Buku dihapus dari wishlist'
            ]);
        }
    
        return redirect()->back()->with('success', 'Buku dihapus dari wishlist.');
    }

    public function removeAll()
    {
        Auth::user()->wishlists()->delete();
        
        return redirect()->route('wishlists.index')
            ->with('success', 'Semua buku berhasil dihapus dari wishlist.');
    }
}