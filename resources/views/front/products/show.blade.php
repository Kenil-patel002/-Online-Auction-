@extends('front.layout.app')

@section('content')
<div class="container py-5">

    <div class="row g-4 align-items-start">

        {{-- Product Image --}}
        <div class="col-lg-6 col-md-12">
            <div class="card product-image-card border-0">
                <img src="{{ asset('uploads/products/'.$product->image) }}"
                     class="img-fluid rounded-4"
                     alt="Product">
            </div>
        </div>

        {{-- Product Details --}}
        <div class="col-lg-6 col-md-12">

            <div class="product-info">

                

            <h2 class="fw-bold mb-3">{{ $product->name }}</h2>

<h3 class="text-success fw-bold mb-4">
    ₹ {{ number_format($product->price,2) }}
</h3>

<div class="card border-0 shadow-sm p-3 rounded-3">

    <div class="row mb-2">
        <div class="col-2 text-muted fw-semibold">SKU</div>
        <div class="col-7">{{ $product->sku }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-2 text-muted fw-semibold">Condition</div>
        <div class="col-7 text-capitalize">
            {{ $product->condition ?? 'N/A' }}
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-2 text-muted fw-semibold">Views</div>
        <div class="col-7">{{ $product->views ?? 0 }}</div>
    </div>

    <div class="row mb-2">
        <div class="col-2 text-muted fw-semibold">Model Year</div>
        <div class="col-7">{{ $product->model_year ?? 'N/A' }}</div>
    </div>

    <div class="row">
        <div class="col-2 text-muted fw-semibold">City</div>
        <div class="col-7">{{ $product->city ?? 'N/A' }}</div>
    </div>

</div>

                {{-- Auction Card --}}
                @if($product->auction)
             
                <div class="auction-box p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold text-success mb-0">
                            🔥 Auction Live
                        </h4>

                        <a href="{{ route('user.auction.show',$product->auction->id) }}"
                           class="btn gradient-btn px-4">
                            Go to Auction
                        </a>
                    </div>

                    <div class="row text-center">

                        <div class="col-4">
                            <small class="text-muted">Start Price</small>
                            <h6 class="fw-bold">₹{{ $product->auction->start_price }}</h6>
                        </div>

                        <div class="col-4">
                            <small class="text-muted">Current Bid</small>
                            <h6 class="fw-bold text-primary">
                                ₹{{ $product->auction->current_price }}
                            </h6>
                        </div>

                        <div class="col-4">
                            <small class="text-muted">Ends At</small>
                            <h6 class="fw-bold">
                                {{ date('d M Y, h:i A', strtotime($product->auction->end_time)) }}
                            </h6>
                        </div>

                    </div>

                </div>
                @endif

            </div>

        </div>

    </div>

</div>

@endsection
