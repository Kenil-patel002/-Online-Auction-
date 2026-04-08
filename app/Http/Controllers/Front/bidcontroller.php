<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\auctions;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BidController extends Controller
{
   

public function store(Request $request)
{
    $request->validate([
        'auction_id' => 'required|exists:auctions,id',
        'bid_amount' => 'required|numeric|min:1'
    ]);

    $auction = Auctions::findOrFail($request->auction_id);

    // 🔴 Check if auction ended
    if(now() > $auction->end_time){
        return back()->with('error', 'Auction has already ended!');
    }

    // 🔥 Determine current minimum price
    $currentPrice = $auction->current_price ?? $auction->start_price;

    if($request->bid_amount <= $currentPrice){
        return back()->with('error',
            'Your bid must be higher than ₹'.$currentPrice
        );
    }

    // Save Bid
    Bid::create([
        'auction_id' => $auction->id,
        'user_id' => auth()->id(),
        'bid_amount' => $request->bid_amount,
    ]);

    // Update Current Price
    $auction->update([
        'current_price' => $request->bid_amount
    ]);

    return back()->with('success', 'Bid Placed Successfully!');
}



public function myBids(Request $request)
{
    $query = Bid::where('user_id', Auth::id())
        ->with(['auction.product', 'auction.winner']);

    // 🔍 Search
    if ($request->search) {
        $query->whereHas('auction.product', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
        });
    }

    // 🎯 IMPORTANT: Status filter DB level par possible nathi (because calculated che)
    // So ahiya temporarily ignore kariye

    // 📄 Pagination
    $bids = $query->orderBy('created_at', 'desc')->paginate(5);

    // 🔁 Status Logic
    foreach ($bids as $bid) {

        $auction = $bid->auction;

        if (!$auction) {
            $bid->status_label = "N/A";
            continue;
        }

        if (now()->lt($auction->end_time)) {
            $bid->status_label = ($bid->bid_amount == $auction->current_price) ? "Leading" : "Outbid";
        } else {
            $bid->status_label = ($auction->winner_user_id == Auth::id()) ? "Won" : "Lost";
        }
    }

    return view('front.bids.my-bids', compact('bids'));
}
}