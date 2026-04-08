<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Auctions;
use App\Models\Product;
use App\Models\Bid;
use Carbon\Carbon;

class AuctionController extends Controller
{

    public function create()
    {
        $products = Product::all();
        return view('admin.auctions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'start_price' => 'required|numeric|min:1',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
        ]);

        $now = now();

        $status = 'upcoming';

        if ($now >= $request->start_time && $now < $request->end_time) {
            $status = 'active';
        }

        if ($now >= $request->end_time) {
            $status = 'completed';
        }

        Auctions::create([
            'product_id'    => $request->product_id,
            'start_price'   => $request->start_price,
            'current_price' => $request->start_price,
            'start_time'    => $request->start_time,
            'end_time'      => $request->end_time,
            'status'        => $status
        ]);

        return redirect()->route('admin.auctions.index')
            ->with('success', 'Auction created successfully!');
    }

   public function index(Request $request)
{
    $now = Carbon::now();

    // Auto update completed auctions
    Auctions::where('end_time','<=',$now)
            ->where('status','active')
            ->update(['status'=>'completed']);

    $query = Auctions::with('product');

    // 🔎 Product Filter
    if($request->product){
        $query->whereHas('product', function($q) use ($request){
            $q->where('name','like','%'.$request->product.'%');
        });
    }

    // 📌 Status Filter
    if($request->status){
        if($request->status == 'upcoming'){
            $query->where('start_time','>', $now);
        }
        elseif($request->status == 'active'){
            $query->where('start_time','<=',$now)
                  ->where('end_time','>', $now);
        }
        elseif($request->status == 'completed'){
            $query->where('end_time','<=',$now);
        }
    }

    $auctions = $query->paginate(5)->withQueryString();

    return view('admin.auctions.index', compact('auctions'));
}

    public function active()
    {
        $now = Carbon::now();

        $auctions = Auctions::where('start_time', '<=', $now)
            ->where('end_time', '>', $now)
            ->paginate(5);

        return view('admin.auctions.index', compact('auctions'));
    }

    public function completed()
    {
        $now = Carbon::now();

        $auctions = Auctions::where('end_time', '<=', $now)
            ->paginate(6);

        return view('admin.auctions.index', compact('auctions'));
    }

    public function edit($id)
    {
        $auction = Auctions::findOrFail($id);
        $products = Product::all();

        return view('admin.auctions.edit', compact('auction', 'products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'start_price' => 'required|numeric|min:1',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
        ]);

        $auction = Auctions::findOrFail($id);

        $auction->update([
            'product_id'   => $request->product_id,
            'start_price'  => $request->start_price,
            'start_time'   => $request->start_time,
            'end_time'     => $request->end_time,
        ]);

        return redirect()->route('admin.auctions.index')
            ->with('success', 'Auction updated successfully');
    }

    public function destroy($id)
    {
        Auctions::findOrFail($id)->delete();

        return redirect()->route('admin.auctions.index')
            ->with('success', 'Auction deleted successfully');
    }

    public function completeAuction($auctionId)
    {

        $auction = Auctions::findOrFail($auctionId);

        if ($auction->end_time > now()) {
            return back()->with('error', 'Auction is still active!');
        }

        if ($auction->winner_user_id) {
            return back()->with('error', 'Auction already completed!');
        }

        $highestBid = Bid::where('auction_id', $auction->id)
            ->orderByDesc('bid_amount')
            ->first();

        if (!$highestBid) {
            return back()->with('error', 'No bids found for this auction.');
        }

        $auction->winner_user_id = $highestBid->user_id;
        $auction->current_price = $highestBid->bid_amount;
        $auction->status = 'completed';
        $auction->save();

        Bid::where('auction_id', $auction->id)
            ->update(['status' => 'lost']);

        $highestBid->status = 'won';
        $highestBid->save();

        return back()->with('success', 'Auction completed successfully!');
    }
}