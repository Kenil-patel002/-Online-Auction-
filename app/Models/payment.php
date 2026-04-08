<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;




class Payment extends Model
{    protected $fillable = [
        'auction_id',
        'user_id',
        'amount',
        'status'
    ];
    public function create($auctionId)
{
    $auction = Auctions::findOrFail($auctionId);

    return view('front.payments.create', compact('auction'));
}


}
