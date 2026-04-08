<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Auctions;

class CartController extends Controller
{

public function index()
{
    $cartItems = Cart::with('auction')
                ->where('user_id', auth()->id())
                ->get();

   $total = $cartItems->sum('price');

    foreach ($cartItems as $item) {
        $total += $item->auction->price * $item->quantity;
    }

    return view('front.cart.index', compact('cartItems', 'total'));
}



    // Add to cart
    public function add(Request $request)
{
    $auction = Auctions::findOrFail($request->auction_id);

    // Security check
    if ($auction->winner_user_id != auth()->id()) {
        return back()->with('error','Unauthorized action');
    }

    // Prevent duplicate
    $exists = Cart::where('user_id', auth()->id())
                ->where('auction_id', $auction->id)
                ->exists();

    if (!$exists) {
        Cart::create([
            'user_id' => auth()->id(),
            'auction_id' => $auction->id,
              'product_id' => $auction->product_id,
            'price' => $auction->current_price,
        ]);
    }

    return redirect()->route('user.cart.index')
            ->with('success','Item added to cart');
}
public function update(Request $request, $id)
{
    $cart = Cart::find($id);
    $cart->quantity = $request->quantity;
    $cart->save();

    return redirect()->back()->with('success', 'Quantity updated');
}



}
