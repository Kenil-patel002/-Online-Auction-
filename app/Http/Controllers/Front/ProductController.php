<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;


class ProductController extends Controller
{
    public function index()
        {
         $products = Product::where('status','Active')->get();
    
        return view('front.products.index', compact('products'));
    
        }

    public function show($id)
        {
            $product = Product::findOrFail($id);
              $product->increment('views');
            return view('front.products.show', compact('product'));
        }

    public function view($id)
        {
        $product = Product::with('auction')->findOrFail($id);

        // If auction exists → redirect to that auction page
        if ($product->auction) {
            return redirect()->route('user.auctions.show', $product->auction->id);

        }

        // If no auction
        return redirect()->back()->with(
            'error',
            'Auction not available for this product'
        );
        }

        public function categoryProducts(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $products = Product::where('category_id', $id);

    // 🔍 Search
    if ($request->search) {
        $products->where('name', 'like', '%' . $request->search . '%');
    }

    // 📦 Condition filter
    if ($request->condition) {
        $products->where('condition', $request->condition);
    }

    // 📍 City filter
    if ($request->city) {
        $products->where('city', $request->city);
    }

    // 🔄 Sorting
if ($request->sort) {

    if ($request->sort == 'low_high') {
        $products->orderBy('price', 'asc');
    }

    elseif ($request->sort == 'high_low') {
        $products->orderBy('price', 'desc');
    }

    elseif ($request->sort == 'newest') {
        $products->orderBy('created_at', 'desc');
    }
}

    $products = $products->get();

    return view('front.category.category-product',
        compact('category','products'));
}




    
}
