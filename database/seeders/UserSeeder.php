<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@smkn40.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_verified' => 1,
        ]);
        
        User::create([
            'name' => 'Teacher',
            'email' => 'teacher@smkn40.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'is_verified' => 1,
        ]);
        
        User::create([
            'name' => 'Student',
            'email' => 'student@smkn40.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'class' => 'XI',
            'major' => 'RPL',
            'nisn' => '1234567890',
            'is_verified' => 1,
        ]);

        User::create([
            'name' => 'Penjaga Perpustakaan',
            'email' => 'librarian@smkn40.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'nim_nip' => 'LIB001',
            'is_verified' => 1,
        ]);
    }
}