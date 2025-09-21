<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Category;
use App\Models\Region;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller {
    public function index(){
        $categories = Category::all();
        $regions = Region::all();
        return view('dashboard.index', compact('categories','regions'));
    }

    public function salesSummary(Request $r){
        $from = $r->query('from') ? Carbon::parse($r->query('from'))->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $to   = $r->query('to') ? Carbon::parse($r->query('to'))->endOfDay() : Carbon::now()->endOfDay();
        $region = $r->query('region');
        $category = $r->query('category');

        $query = Sale::whereBetween('sold_at', [$from,$to]);
        if($region) $query->where('region_id',$region);
        if($category){
            $query->whereHas('product', function($q) use($category){
                $q->where('category_id', $category);
            });
        }

        $totalRevenue = $query->sum('total');
        $uniqueProducts = $query->distinct('product_id')->count('product_id');

        return response()->json([
            'total_revenue' => round($totalRevenue,2),
            'unique_products' => $uniqueProducts
        ]);
    }

    public function salesChartData(Request $r){
        $from = $r->query('from') ? Carbon::parse($r->query('from'))->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $to   = $r->query('to') ? Carbon::parse($r->query('to'))->endOfDay() : Carbon::now()->endOfDay();
        $region = $r->query('region');
        $category = $r->query('category');

        $query = Sale::select(DB::raw("DATE(sold_at) as day"), DB::raw("SUM(total) as revenue"))
            ->whereBetween('sold_at', [$from,$to]);

        if($region) $query->where('region_id',$region);
        if($category){
            $query->whereHas('product', function($q) use($category){
                $q->where('category_id', $category);
            });
        }

        $query->groupBy('day')->orderBy('day');
        $rows = $query->get();

        $labels = [];
        $data = [];

        foreach($rows as $row){
            $labels[] = $row->day;
            $data[] = (float) $row->revenue; 
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

}