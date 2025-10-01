<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

return new class extends Migration
{
    public function up(): void
    {
        // Ambil semua kategori unik dari kolom category di books
        $categories = DB::table('books')->distinct()->pluck('category')->filter()->values();

        // Buat entri di tabel categories
        foreach ($categories as $categoryName) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            // Update books dengan category_id
            DB::table('books')
                ->where('category', $categoryName)
                ->update(['category_id' => $category->id]);
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback data, karena down() di migrasi modify_category_in_books_table.php sudah menangani
    }
};