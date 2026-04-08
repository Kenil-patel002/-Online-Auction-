<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Auctions;
use App\Models\Cart;
use Illuminate\Http\Request;

class WinnerController extends Controller
{
   public function index(Request $request)
{
    $query = Auctions::with(['winner', 'product'])
                ->where('end_time', '<=', now())
                ->whereNotNull('winner_user_id');

    // 🔍 Search (Product Name)
    if ($request->search) {
        $query->whereHas('product', function ($q) use ($request) {
            $q->where('name', 'LIKE', '%' . $request->search . '%');
        });
    }

    // 💰 Min Price
    if ($request->min_price) {
        $query->where('current_price', '>=', $request->min_price);
    }

    // 💰 Max Price
    if ($request->max_price) {
        $query->where('current_price', '<=', $request->max_price);
    }

    // 📄 Pagination
    $winners = $query->latest()->paginate(5);

    // 🛒 Cart data
    $cartAuctionIds = [];

    if (auth()->check()) {
        $cartAuctionIds = Cart::where('user_id', auth()->id())
                              ->pluck('auction_id')
                              ->toArray();
    }

    return view('front.winners.index', compact('winners', 'cartAuctionIds'));
}
}