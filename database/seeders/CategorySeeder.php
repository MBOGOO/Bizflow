<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $defaultCategories = [
            'Beverages',
            'Snacks',
            'Electronics',
            'Clothing',
            'Stationery'
        ];

        foreach ($defaultCategories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
