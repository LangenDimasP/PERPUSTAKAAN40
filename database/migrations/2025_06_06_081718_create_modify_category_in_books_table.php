<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Tambah kolom category_id
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null')->after('isbn');
            // Hapus kolom category
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Tambah kembali kolom category
            $table->string('category')->after('isbn');
            // Hapus kolom category_id
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};