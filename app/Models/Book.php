<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'isbn',
        'synopsis',
        'cover_image',
        'total_copies',
        'available_copies',
        'category_id',
        'category',
        'publication_year',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_copies' => 'integer',
        'available_copies' => 'integer',
        'category_id' => 'integer',
    ];

    /**
     * Get the cover image URL attribute
     */
    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image && Storage::disk('public')->exists('book-covers/'.$this->cover_image)) {
            return asset('storage/book-covers/'.$this->cover_image);
        }
        return asset('images/default-book.png');
    }

    /**
     * Get the category that owns the book
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the borrowings for the book
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Get the queues for the book
     */
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }

    /**
     * Get the reviews for the book
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Get the wishlists for the book
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Scope untuk pencarian buku
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('author', 'LIKE', "%{$search}%")
              ->orWhere('category', 'LIKE', "%{$search}%")
              ->orWhere('isbn', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope untuk buku yang tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->where('available_copies', '>', 0);
    }

    /**
     * Scope untuk filter berdasarkan kategori
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', 'LIKE', "%{$category}%");
    }

    /**
     * Scope untuk filter berdasarkan penulis
     */
    public function scopeByAuthor($query, $author)
    {
        return $query->where('author', 'LIKE', "%{$author}%");
    }

    /**
     * Check if book is available for borrowing
     */
    public function isAvailable()
    {
        return $this->available_copies > 0;
    }

    /**
     * Get borrowing percentage
     */
    public function getBorrowingPercentageAttribute()
    {
        if ($this->total_copies == 0) return 0;
        
        $borrowed = $this->total_copies - $this->available_copies;
        return round(($borrowed / $this->total_copies) * 100, 2);
    }

    /**
     * Get status text
     */
    public function getStatusTextAttribute()
    {
        if ($this->available_copies > 0) {
            return "Tersedia ({$this->available_copies}/{$this->total_copies})";
        } else {
            return "Sedang dipinjam semua";
        }
    }

    /**
     * Get next available date (if all copies are borrowed)
     */
    public function getNextAvailableDateAttribute()
    {
        if ($this->available_copies > 0) {
            return null;
        }

        $nextReturn = $this->borrowings()
            ->where('status', 'borrowed')
            ->orderBy('due_date', 'asc')
            ->first();

        return $nextReturn ? $nextReturn->due_date : null;
    }
}