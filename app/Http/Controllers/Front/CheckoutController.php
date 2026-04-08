<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        // User na cart items
        $cartItems = Cart::where('user_id', auth()->id())->get();

        // Total calculate
        $total = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // VIEW ma data moklo
        return view('front.checkout.index', compact('cartItems', 'total'));
    }
}
