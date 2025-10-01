<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Fiksi'],
            ['name' => 'Non-Fiksi'],
            ['name' => 'Sains'],
            ['name' => 'Sejarah'],
            ['name' => 'Teknologi'],
            ['name' => 'Sastra'],
            ['name' => 'Pelajaran'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}