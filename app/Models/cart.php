<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'auction_id',
            'product_id',
        'price',
        'quantity'
    ];

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auctions::class, 'auction_id');
    }
}
