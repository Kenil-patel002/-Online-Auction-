<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Auctions;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
{
    // 🔥 Featured Live Auctions (Running + High Value)
   $featuredAuctions = Auctions::with('product')
    ->where(function($q){
        $q->where('status', 'active')
          ->orWhere('status', 1);
    })
    ->where('start_time', '<=', now())
    ->where('end_time', '>=', now())
    ->orderBy('current_price', 'desc')
    ->get();


$upcomingAuctions = Auctions::with('product')
    ->where(function($q){
        $q->where('status', 'upcoming')
          ->orWhere('status', 1);
    })
    ->where('start_time', '>', now())
    ->orderBy('start_time', 'asc')
    ->get();

    // 📂 Categories
    $categories = Category::limit(6)->get();

    return view('front.home', compact(
        'featuredAuctions',
        'upcomingAuctions',
        'categories'
    ));
}


    public function auctionList()
    {
        $auctions = Auctions::with('product')
            ->where('status', 1)
            ->paginate(12);

        return view('front.auctions.list', compact('auctions'));
    }

    public function auctionDetails($id)
    {
        $auction = Auctions::with('product')->findOrFail($id);
        return view('front.auctions.details', compact('auction'));
    }

    public function categoryProducts($id)
    {
        $category = Category::with('products')->findOrFail($id);
        return view('front.category.category-product', compact('category'));
    }
}
