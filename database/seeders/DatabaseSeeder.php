<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Review;
use App\Models\User;
use App\Models\Notification;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $user = User::where('email', 'student@smkn40.com')->first();
        $book = Book::first();

        $this->call([
            CategorySeeder::class,
        ]);
    }
}