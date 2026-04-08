<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Auctions extends Model
{
    protected $fillable = [
        'product_id',
        'start_price',
        'current_price',
        'start_time',
        'end_time',
        'status',
        'winner_user_id'
    ];

    // ⭐ VERY IMPORTANT
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class, 'auction_id');
    }

    public function highestBid()
    {
        return $this->hasOne(Bid::class)->orderByDesc('bid_amount');
    }

    public function winner()
    {
        return $this->belongsTo(URegister::class, 'winner_user_id');
    }

    // 🔥 Auto Status Logic
    public function getStatusAttribute()
    {
        $now = Carbon::now();

        if ($this->start_time > $now) {
            return 'upcoming';
        }

        if ($this->end_time <= $now) {
            return 'completed';
        }

        return 'active';
    }
}