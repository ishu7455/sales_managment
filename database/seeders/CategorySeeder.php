<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = ['Electronics','Books','Clothing','Home'];
        foreach ($categories as $c) {
            Category::create(['name' => $c]);
        }
    }
}
