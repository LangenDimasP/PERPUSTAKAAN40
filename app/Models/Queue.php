<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'created_at',
        'processed_at',
        'notified_at'
    ];

    // Status constants
    const STATUS_WAITING = 'waiting';
    const STATUS_NOTIFIED = 'notified';
    const STATUS_PROCESSED = 'processed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_BORROWED = 'borrowed';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function borrowing()
    {
        return $this->hasOne(Borrowing::class);
    }

    // Status helper methods
    public function isWaiting()
    {
        return $this->status === self::STATUS_WAITING;
    }

    public function isNotified()
    {
        return $this->status === self::STATUS_NOTIFIED;
    }

    public function isProcessed()
    {
        return $this->status === self::STATUS_PROCESSED;
    }

    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function isBorrowed()
    {
        return $this->status === self::STATUS_BORROWED;
    }

    // Status update methods
    public function markAsNotified()
    {
        $this->update([
            'status' => self::STATUS_NOTIFIED,
            'notified_at' => now()
        ]);
    }

    public function markAsProcessed()
    {
        $this->update([
            'status' => self::STATUS_PROCESSED,
            'processed_at' => now()
        ]);
    }

    public function markAsCancelled()
    {
        $this->update([
            'status' => self::STATUS_CANCELLED
        ]);
    }

    public function markAsBorrowed()
    {
        $this->update([
            'status' => self::STATUS_BORROWED,
            'processed_at' => now()
        ]);
    }

    // Queue position helper
    public function getQueuePosition()
    {
        return static::where('book_id', $this->book_id)
            ->where('status', self::STATUS_WAITING)
            ->where('created_at', '<', $this->created_at)
            ->count() + 1;
    }

    // Accessor for human-readable status
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_WAITING => 'Menunggu',
            self::STATUS_NOTIFIED => 'Tersedia',
            self::STATUS_PROCESSED => 'Diproses',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_BORROWED => 'Dipinjam',
            default => 'Unknown'
        };
    }

    // Scopes for filtering
    public function scopeWaiting($query)
    {
        return $query->where('status', self::STATUS_WAITING);
    }

    public function scopeNotified($query)
    {
        return $query->where('status', self::STATUS_NOTIFIED);
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', self::STATUS_PROCESSED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeBorrowed($query)
    {
        return $query->where('status', self::STATUS_BORROWED);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_WAITING,
            self::STATUS_NOTIFIED
        ]);
    }
}