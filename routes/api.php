<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Route untuk daftar buku (dengan filter dan pagination) - BARU
Route::get('/books', [BookController::class, 'apiIndex']);

// Route yang sudah ada
Route::get('/books/by-isbn/{isbn}', function ($isbn) {
    $book = \App\Models\Book::where('isbn', $isbn)->first();
    
    if ($book) {
        return response()->json([
            'success' => true,
            'book' => $book
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Buku tidak ditemukan'
    ]);
});