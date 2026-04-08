<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\Auctions;

class BidController extends Controller
{

    // ===============================
    // 📋 ALL BIDS LIST
    // ===============================
    public function index(Request $request)
    {
        $query = Bid::with(['user', 'auction.product']);

        // 🔎 Filter by User
        if ($request->filled('user')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%');
            });
        }

        // 🔎 Filter by Product
        if ($request->filled('product')) {
            $query->whereHas('auction.product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->product . '%');
            });
        }

        // 📌 Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 📅 Date Range Filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // 🔄 Sorting (Professional Control)
        if ($request->filled('sort')) {

            if ($request->sort == 'oldest') {
                $query->orderBy('id', 'asc');
            }

            elseif ($request->sort == 'amount_high') {
                $query->orderBy('bid_amount', 'desc');
            }

            elseif ($request->sort == 'amount_low') {
                $query->orderBy('bid_amount', 'asc');
            }

            else {
                $query->latest();
            }

        } else {
            $query->latest(); // Default: newest first
        }

        $bids = $query->paginate(5)->withQueryString();

        return view('admin.bids.index', compact('bids'));
    }


    // ===============================
    // 🏆 HIGHEST BID PER AUCTION
    // ===============================
    public function highest()
    {
        $highestBids = Bid::select('auction_id')
            ->selectRaw('MAX(bid_amount) as highest_amount')
            ->with(['auction.product'])
            ->groupBy('auction_id')
            ->get();

        return view('admin.bids.highest', compact('highestBids'));
    }


    // ===============================
    // 🥇 WINNING AUCTIONS (AUTO LOCK)
    // ===============================
    public function winning()
    {
        // 🔥 Step 1: Lock winners for ended auctions
        $endedAuctions = Auctions::where('end_time', '<=', now())
            ->whereNull('winner_user_id')
            ->get();

        foreach ($endedAuctions as $auction) {

            $highestBid = Bid::where('auction_id', $auction->id)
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
        }

        // 🔥 Step 2: Get all completed auctions with winners
       $winners = Auctions::with(['winner','product'])
            ->where('status', 1)
            ->whereNotNull('winner_user_id')
            ->latest()
            ->get();

        return view('admin.bids.winning', compact('winners'));
    }


    // ===============================
    // 👁 SINGLE BID VIEW
    // ===============================
    public function show($id)
    {
        $bid = Bid::with(['user', 'auction.product'])
                  ->findOrFail($id);

        return view('admin.bids.show', compact('bid'));
    }

}