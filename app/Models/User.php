<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'class',
        'major',
        'nisn',
        'is_sanctioned',
        'id_card_image',
        'is_verified',
        'nim_nip',
        'profile_photo'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_sanctioned' => 'boolean'
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function preOrders()
    {
        return $this->hasMany(PreOrder::class);
    }

    public function queues()
    {
        return $this->hasMany(Queue::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    // Method baru untuk penjaga perpustakaan
    public function isLibrarian()
    {
        return $this->role === 'librarian';
    }

    public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}