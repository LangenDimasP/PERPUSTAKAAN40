<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Borrowing extends Model
{
    protected $fillable = [
    'user_id',
    'book_id',
    'status',
    'booked_at',
    'booking_time',
    'borrowed_at',
    'due_date',
    'returned_at',
    'quantity'
];

    protected $casts = [
        'due_date' => 'datetime',
        'booked_at' => 'datetime',
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function extensions()
{
    return $this->hasMany(Extension::class);
}

public function canExtend()
{
    // Cek apakah status borrowed dan belum pernah diperpanjang
    return $this->status === 'borrowed' && $this->extensions()->where('status', 'approved')->count() === 0;
}

public function hasExtensionRequest()
{
    // Cek apakah ada request perpanjangan yang pending
    return $this->extensions()->where('status', 'pending')->exists();
}
}