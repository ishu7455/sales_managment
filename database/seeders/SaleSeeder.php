<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Region;
use Carbon\Carbon;
use App\Events\SaleCreated;  

class SaleSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();
        $regionIds = Region::pluck('id')->toArray();

        foreach (range(1, 200) as $i) {
            $prod = $products->random();
            $qty = rand(1, 5);
            $unit = $prod->price;
            $saleDate = Carbon::now()->subDays(rand(0, 60))->subHours(rand(0, 23));

           $sale = Sale::create([
                'product_id' => $prod->id,
                'region_id' => $regionIds[array_rand($regionIds)],
                'quantity' => $qty,
                'unit_price' => $unit,
                'total' => ($unit * $qty),
                'sold_at' => $saleDate,
            ]);
            broadcast(new SaleCreated($sale));
        }
    }
}
