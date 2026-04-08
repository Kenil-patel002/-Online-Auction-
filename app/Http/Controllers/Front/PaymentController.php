<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Auctions;

class PaymentController extends Controller
{

public function index()
{
    $payments = Payment::where('user_id', auth()->id())
                ->latest()
                ->get();

    return view('front.payments.index', compact('payments'));
}

    // Payment page open
    public function create($auctionId)
    {
        $auction = Auctions::findOrFail($auctionId);

        return view('front.payments.create', compact('auction'));
    }

    // 👇 PAYMENT SAVE (YOUR CODE HERE)
    public function store(Request $request)
    {
       // dd(auth()->id());

        Payment::create([
            'auction_id' => $request->auction_id,
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'status' => 'paid'
        ]);

        return redirect()->route('user.winners.index')
        ->with('success','Payment Successful!');

    }
}
