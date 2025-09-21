<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Validator;

class ProductController extends Controller {
    
    public function index(Request $r){
        $perPage = 12;
        $q = Product::with('category')->orderBy('id', 'desc');

        if ($r->query('category')) {
            $q->where('category_id', $r->query('category'));
        }

        $products = $q->paginate($perPage);
        $categories = Category::all();

        if ($r->ajax()) {
            $html = '';
            $i = 1; 
            foreach ($products as $product) {
                $html .= view('products.row', ['product' => $product, 'iteration' => $i])->render();
                $i++;
            }
            return $html;
        }

        return view('products.index', compact('products','categories'));
    }


    public function ajaxUpdatePrice(Request $r){
        $r->validate([
            'id' => 'required|exists:products,id',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::find($r->id);
        $product->price = $r->price;
        $product->save();

        return response()->json(['success'=>true]);
    }


    public function loadMore(Request $r){
        $page = (int)$r->query('page',1);
        $perPage = 12;
        $query = Product::with('category')->orderBy('id','desc');
        if($r->query('category')) $query->where('category_id',$r->query('category'));
        $products = $query->paginate($perPage,'*','page',$page);
        return view('products.row', compact('products'));
    }

    public function store(Request $r){
        $validated = $r->validate([
            'name'=>'required|string',
            'category_id'=>'required|exists:categories,id',
            'price'=>'required|numeric|min:0'
        ]);
        $product = Product::create($validated);
        return response()->json(['success'=>true,'product'=>$product]);
    }

    public function ajaxCreate(Request $r){
        if(auth()->user()->role !== 'admin') abort(403);
        return $this->store($r);
    }

    public function update(Request $r, Product $product){
        if(auth()->user()->role !== 'admin') abort(403);
        $validated = $r->validate([
            'price'=>'required|numeric|min:0'
        ]);
        $product->update(['price'=>$validated['price']]);
        return response()->json(['success'=>true,'product'=>$product]);
    }
}
