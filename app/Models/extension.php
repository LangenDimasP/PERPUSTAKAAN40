<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extension extends Model
{
    protected $fillable = [
        'borrowing_id',
        'user_id', 
        'original_due_date',
        'new_due_date',
        'status',
        'reason'
    ];

    protected $casts = [
        'original_due_date' => 'date',
        'new_due_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}