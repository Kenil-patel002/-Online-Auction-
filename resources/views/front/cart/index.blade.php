@extends('front.layout.app')

@section('content')

<div class="container py-4">

    <h3 class="mb-4 fw-bold">🛒 My Cart</h3>

    <div class="row">

        {{-- LEFT SIDE : CART ITEMS --}}
        <div class="col-lg-8">

            <div class="card shadow-sm rounded-4 border-0">
                <div class="table-responsive">

                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th width="150">Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($cartItems as $item)

                        @php
                            $subtotal = $item->price * $item->quantity;
                        @endphp

                        <tr>
                            {{-- Product --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($item->auction->product && $item->auction->product->image)
                                        <img src="{{ asset('uploads/products/'.$item->auction->product->image) }}"
                                             width="70"
                                             height="70"
                                             class="rounded"
                                             style="object-fit:cover;">
                                    @endif

                                    <div>
                                        <h6 class="mb-1">
                                            {{ $item->auction->title ?? 'Auction Deleted' }}
                                        </h6>
                                    </div>
                                </div>
                            </td>

                            {{-- Price --}}
                            <td>₹ {{ $item->price }}</td>

                            {{-- Quantity --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-outline-secondary btn-sm">-</button>
                                    <span class="px-3">{{ $item->quantity }}</span>
                                    <button class="btn btn-outline-secondary btn-sm">+</button>
                                </div>
                            </td>

                            {{-- Subtotal --}}
                            <td>₹ {{ $subtotal }}</td>

                            {{-- Remove --}}
                            <td>
                                <a href="#" class="btn btn-sm btn-danger rounded-pill">
                                    Remove
                                </a>
                            </td>
                        </tr>

                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>


        {{-- RIGHT SIDE : STICKY TOTAL BOX --}}
        <div class="col-lg-4">

            <div class="card shadow-sm rounded-4 border-0 p-4 sticky-top" style="top:100px;">

                <h5 class="fw-bold mb-3">Order Summary</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span>Items Total</span>
                    <strong>₹ {{ $total }}</strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <h5>Total</h5>
                    <h5 class="text-success">₹ {{ $total }}</h5>
                </div>

                <a href="{{ route('user.checkout.index') }}"
   class="btn btn-warning w-100 fw-bold rounded-pill">
   Proceed to Checkout
</a>


            </div>

        </div>

    </div>
</div>

@endsection
