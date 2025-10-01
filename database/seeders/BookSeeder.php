<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Belajar Laravel',
            'author' => 'John Doe',
            'publisher' => 'Tech Press',
            'isbn' => '1234567890123',
            'category' => 'Matematika',
            'synopsis' => 'Buku tentang pemrograman Laravel.',
            'total_copies' => 5,
            'available_copies' => 5,
        ]);
    }
}