<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    
{
    $query = Order::query();

    if ($request->search) {
    $query->where('full_name', 'like', '%' . $request->search . '%');
}

    if ($request->payment_method) {
        $query->where('payment_method', $request->payment_method);
    }

    if ($request->order_status) {
        $query->where('order_status', $request->order_status);
    }

   $orders = $query->paginate(7);

    return view('admin.orders.index', compact('orders'));
      $orders = Order::latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }
}