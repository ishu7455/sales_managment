<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;
    protected $fillable = ['product_id','region_id','quantity','unit_price','total','sold_at'];
    protected $dates = ['sold_at'];
    protected $casts = [
    'sold_at' => 'datetime',
    ];


    public function product(){ 
        return $this->belongsTo(Product::class);
    }
    public function region(){
        return $this->belongsTo(Region::class);
    }
}
