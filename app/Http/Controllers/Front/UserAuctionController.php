<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Auctions;
use App\Models\bid;
use Carbon\Carbon;



class UserAuctionController extends Controller
{
   public function index(Request $request)
{
    $now = Carbon::now();

    $auctions = Auctions::with('product')
        ->where('start_time', '<=', $now)
        ->where('end_time', '>', $now);

    // 🔍 Price Range Filter
    if ($request->min_price) {
        $auctions->where('current_price', '>=', $request->min_price);
    }

    if ($request->max_price) {
        $auctions->where('current_price', '<=', $request->max_price);
    }

    // 🔄 Sorting
    if ($request->sort) {

        if ($request->sort == 'low_high') {
            $auctions->orderBy('current_price', 'asc');
        }

        elseif ($request->sort == 'high_low') {
            $auctions->orderBy('current_price', 'desc');
        }

        elseif ($request->sort == 'ending_soon') {
            $auctions->orderBy('end_time', 'asc');
        }
    }

    $auctions = $auctions->get();

    return view('front.auctions.index', compact('auctions'));
}

public function show($id)
{
    $auction = Auctions::with([
        'product',
        'winner',
        'bids' => function($query) {
            $query->with('user')
                  ->orderBy('created_at', 'desc')
                  ->take(3);
        }
    ])->findOrFail($id);

    // 🔥 If auction ended AND winner not set
    if (now()->gte($auction->end_time) && !$auction->winner_user_id) {

        $highestBid = $auction->bids()
                              ->orderBy('bid_amount', 'desc')
                              ->first();

        if ($highestBid) {

            $auction->update([
                'winner_user_id' => $highestBid->user_id,
                'current_price'  => $highestBid->bid_amount,
                'status'         => 'completed'
            ]);

        } else {

            $auction->update([
                'status' => 'completed'
            ]);
        }

        $auction->refresh();
    }

    return view('front.auctions.show', compact('auction'));
}
 public function store(Request $request)
    {
        // 🔍 Auction find
        $auction = Auctions::findOrFail($request->auction_id);

        // ❌ Check auction completed
        if ($auction->status == 'completed') {
            return back()->with('error', 'Auction already ended!');
        }

        // ❌ Check auction time
        if (now()->gte($auction->end_time)) {
            return back()->with('error', 'Auction time is over!');
        }

        // ✅ Validation
        $request->validate([
            'bid_amount' => [
                'required',
                'numeric',
                'min:' . ($auction->current_price + 1)
            ]
        ], [
            'bid_amount.required' => 'Please enter bid amount',
            'bid_amount.numeric'  => 'Bid must be a number',
            'bid_amount.min'      => '⚠️ Bid must be greater than current bid ₹' . $auction->current_price
        ]);

        // ❌ Prevent owner bidding
        if ($auction->user_id == auth()->id()) {
            return back()->with('error', 'You cannot bid on your own product!');
        }

        // ❌ Prevent same user lower bid
        $lastBid = Bid::where('auction_id', $auction->id)
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->first();

        if ($lastBid && $request->bid_amount <= $lastBid->bid_amount) {
            return back()->with('error', 'Your new bid must be higher than your previous bid!');
        }

        // ✅ Save Bid
        Bid::create([
            'auction_id' => $auction->id,
            'user_id'    => auth()->id(),
            'bid_amount' => $request->bid_amount,
        ]);

        // ✅ Update current price
        $auction->update([
            'current_price' => $request->bid_amount
        ]);

        return back()->with('success', '🎉 Bid placed successfully!');
    }
}