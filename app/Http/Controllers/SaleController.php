<?php
namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Product;
use App\Events\SaleCreated;
use Illuminate\Http\Request;

class SaleController extends Controller {

    public function store(Request $request){
        $validated = $request->validate([
            'product_id'=>'required|exists:products,id',
            'region_id'=>'required|exists:regions,id',
            'quantity'=>'required|integer|min:1',
            'sold_at'=>'nullable|date',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $unit = $product->price;
        $qty = $validated['quantity'];
        $total = $unit * $qty;

        $sale = Sale::create([
            'product_id'=>$product->id,
            'region_id'=>$validated['region_id'],
            'quantity'=>$qty,
            'unit_price'=>$unit,
            'total'=>$total,
            'sold_at' => $validated['sold_at'], 
        ]);
        
        broadcast(new SaleCreated($sale))->toOthers();

        return response()->json(['success'=>true,'sale'=>$sale]);
    }
    
}
