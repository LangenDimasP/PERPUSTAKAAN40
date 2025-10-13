<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestBorrowing extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'book_ids', 'borrowed_at', 'due_date', 'status', 'returned_at'];

    protected $casts = [
        'book_ids' => 'array',
        'borrowed_at' => 'datetime',
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // Accessor untuk books
    public function getBooksAttribute()
    {
        return Book::whereIn('id', $this->book_ids ?: [])->get();
    }

    // Accessor untuk remaining_days jika diperlukan
    public function getRemainingDaysAttribute()
    {
        if ($this->status !== 'borrowed') {
            return null;
        }
        return now()->diffInDays($this->due_date, false);
    }
}