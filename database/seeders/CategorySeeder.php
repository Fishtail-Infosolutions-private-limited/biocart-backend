<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Gadgets, devices, and tech accessories'],
            ['name' => 'Fashion', 'description' => 'Clothing, shoes, and accessories'],
            ['name' => 'Beauty', 'description' => 'Makeup, skincare, and personal care'],
            ['name' => 'Fitness', 'description' => 'Workout gear, supplements, and equipment'],
            ['name' => 'Home & Kitchen', 'description' => 'Furniture, appliances, and decor'],
            ['name' => 'Books', 'description' => 'Books, e-books, and audiobooks'],
            ['name' => 'Travel', 'description' => 'Luggage, travel gear, and accessories'],
            ['name' => 'Food & Drink', 'description' => 'Snacks, beverages, and kitchen gadgets'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                $category
            );
        }
    }
}
