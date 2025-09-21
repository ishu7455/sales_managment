<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run()
    {
        $regions = ['North','South','East','West'];
        foreach ($regions as $r) {
            Region::create(['name' => $r]);
        }
    }
}
