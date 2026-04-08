@extends('front.layout.app')

@section('content')

<div class="container py-5">

    <div class="row g-4">

        {{-- LEFT : ADDRESS & PAYMENT FORM --}}
        <div class="col-lg-7">
            <div class="card p-4 shadow-sm rounded-4">

                <h5 class="fw-bold mb-3">Shipping Address</h5>

                <form action="{{ route('user.order.store') }}" method="POST">
                    @csrf

                    {{-- Full Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="full_name" class="form-control rounded-3" required>
                    </div>

                    {{-- Mobile --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mobile</label>
                        <input type="text" name="mobile" class="form-control rounded-3" required>
                    </div>

                    {{-- Address --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" class="form-control rounded-3" rows="3" required></textarea>
                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Method</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" value="COD" checked>
                            <label class="form-check-label">
                                Cash on Delivery
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" value="Online">
                            <label class="form-check-label">
                                Online Payment
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold rounded-3">
                        Place Order
                    </button>
                </form>
            </div>
        </div>

        {{-- RIGHT : ORDER SUMMARY --}}
        <div class="col-lg-5">
            <div class="card p-4 shadow-sm rounded-4">

                <h5 class="fw-bold mb-3">Order Summary</h5>
                <hr class="mb-3">

                @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-truncate" style="max-width: 70%;">{{ $item->auction->title }}</span>
                        <span>₹ {{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach

                <hr class="mt-3 mb-2">

                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span>₹ {{ number_format($total, 2) }}</span>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection