<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\URegister;
use App\Models\Auctions;

class Bid extends Model
{
    protected $fillable = [
        'user_id',
        'auction_id',
        'bid_amount',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(URegister::class);
    }

    public function auction()
    {
        return $this->belongsTo(Auctions::class, 'auction_id');
    }
}

