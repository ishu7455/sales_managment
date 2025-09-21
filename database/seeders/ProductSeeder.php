<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        for ($i = 1; $i <= 30; $i++) {
            $cat = $categories->random();
            Product::create([
                'name' => $cat->name . ' Item ' . $i,
                'category_id' => $cat->id,
                'price' => rand(100, 5000),
            ]);
        }
    }
}
