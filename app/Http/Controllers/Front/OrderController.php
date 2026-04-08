<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{

    // ==============================
    // PLACE ORDER
    // ==============================

    public function store(Request $request)
    {

        $request->validate([
            'full_name' => 'required',
            'mobile' => 'required',
            'address' => 'required',
            'payment_method' => 'required'
        ]);

        $cartItems = Cart::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Cart is empty');
        }

        // TOTAL CALCULATION
        $total = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // CREATE ORDER
        $order = Order::create([
            'user_id' => auth()->id(),
            'full_name' => $request->full_name,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'Pending',
            'order_status' => 'Pending'
        ]);

        // ==============================
        // COD ORDER
        // ==============================

        if ($request->payment_method == 'COD') {

            Cart::where('user_id', auth()->id())->delete();

            $order->update([
                'payment_status' => 'COD',
                'order_status' => 'Confirmed'
            ]);

            return redirect()->route('home')
                ->with('success', 'Order placed with Cash on Delivery!');
        }


        // ==============================
        // CASHFREE PAYMENT
        // ==============================

        $cashfreeOrderId = "order_" . $order->id . "_" . time();

        $response = Http::withHeaders([
            'x-client-id' => env('CASHFREE_APP_ID'),
            'x-client-secret' => env('CASHFREE_SECRET_KEY'),
            'x-api-version' => '2022-09-01'
        ])->post('https://sandbox.cashfree.com/pg/orders', [

            "order_id" => $cashfreeOrderId,
            "order_amount" => $order->total_amount,
            "order_currency" => "INR",

            "customer_details" => [
                "customer_id" => "user_" . auth()->id(),
                "customer_name" => $request->full_name,
                "customer_email" => auth()->user()->email ?? "test@test.com",
                "customer_phone" => $request->mobile,
            ],

            "order_meta" => [
                "return_url" => route('user.cashfree.callback') . "?order_id={order_id}"
            ]

        ]);

        $data = $response->json();

        if (!isset($data['payment_session_id'])) {
            return back()->with('error', $data['message'] ?? 'Payment session creation failed');
        }

        return view('front.cashfree_checkout', [
            'paymentSessionId' => $data['payment_session_id']
        ]);

    }



    // ==============================
    // CASHFREE CALLBACK
    // ==============================

    public function cashfreeCallback(Request $request)
    {

        if (!$request->order_id) {
            return redirect()->route('home')->with('error', 'Invalid Payment Response');
        }

        $cashfreeOrderId = $request->order_id;

        $response = Http::withHeaders([
            'x-client-id' => env('CASHFREE_APP_ID'),
            'x-client-secret' => env('CASHFREE_SECRET_KEY'),
            'x-api-version' => '2022-09-01'
        ])->get("https://sandbox.cashfree.com/pg/orders/" . $cashfreeOrderId);

        $data = $response->json();

        if (!isset($data['order_status'])) {
            return redirect()->route('home')->with('error', 'Payment verification failed');
        }

        // GET LOCAL ORDER ID
        $parts = explode('_', $cashfreeOrderId);
        $localOrderId = $parts[1];

        $order = Order::find($localOrderId);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found');
        }

        if ($data['order_status'] === "PAID") {

            $order->update([
                'payment_status' => 'Paid',
                'order_status' => 'Confirmed'
            ]);

            Cart::where('user_id', $order->user_id)->delete();

            return redirect()->route('home')
                ->with('success', 'Payment Successful!');
        }

        return redirect()->route('home')
            ->with('error', 'Payment Failed or Cancelled');

    }

}