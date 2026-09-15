<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    // Reproduces the categories shipped in the original thriftshop_db.sql dump.
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'icon' => 'fa-laptop'],
            ['name' => 'Fashion', 'icon' => 'fa-tshirt'],
            ['name' => 'Food', 'icon' => 'fa-utensils'],
            ['name' => 'Beauty & Health', 'icon' => 'fa-heart'],
            ['name' => 'Sports & Fitness', 'icon' => 'fa-dumbbell'],
            ['name' => 'Books & Media', 'icon' => 'fa-book'],
            ['name' => 'Toys & Games', 'icon' => 'fa-gamepad'],
            ['name' => 'Automotive', 'icon' => 'fa-gears'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
