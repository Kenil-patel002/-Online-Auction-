<?php

namespace App\Models;
use App\Models\Auctions; 
//use App\Models\ wishlist;   

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'image',
        'sku',
        'price',
        'category_id',  
       'model_year',
        'condition',
        'city',
    'views',
    //'buy_now_price' ,
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

     public function auction()
    {
        return $this->hasOne(Auctions::class, 'product_id', 'id');
    }

   // public function product()
   // {
   //     return $this->belongsTo(\App\Models\Product::class, 'product_id');
   // }
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }




}
