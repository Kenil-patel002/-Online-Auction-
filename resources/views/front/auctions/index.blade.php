 
@extends('front.layout.app')

@section('content')
<div class="container py-5">
   <form method="GET" action="{{ route('user.auctions.index') }}" class="mb-5">
    <div class="card border-0 shadow-sm rounded-4 p-4 auction-filter-card">

        <div class="row g-3 align-items-end">

            {{-- Sort --}}
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Sort By</label>
                <select name="sort" class="form-select rounded-3">
                    <option value="">Default</option>

                    <option value="low_high" 
                        {{ request('sort')=='low_high'?'selected':'' }}>
                        Price: Low → High
                    </option>

                    <option value="high_low" 
                        {{ request('sort')=='high_low'?'selected':'' }}>
                        Price: High → Low
                    </option>

                    <option value="ending_soon" 
                        {{ request('sort')=='ending_soon'?'selected':'' }}>
                        Ending Soon
                    </option>
                </select>
            </div>

            {{-- Min Price --}}
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Min Price</label>
                <input type="number"
                       name="min_price"
                       value="{{ request('min_price') }}"
                       class="form-control rounded-3"
                       placeholder="₹ 0">
            </div>

            {{-- Max Price --}}
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Max Price</label>
                <input type="number"
                       name="max_price"
                       value="{{ request('max_price') }}"
                       class="form-control rounded-3"
                       placeholder="₹ 5000000">
            </div>

            {{-- Buttons --}}
            <div class="col-lg-3 col-md-6 d-grid">
                <button class="btn btn-dark rounded-3 fw-semibold">
                    🔍 Apply Filter
                </button>
            </div>

        </div>

    </div>
</form>
    <h2 class="fw-bold mb-4">🔥 Live Auctions</h2>

    <div class="row g-4">

        @foreach($auctions as $auction)
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">

            <div class="card auction-card h-100 border-0">

                <div class="image-wrapper">
                    <img src="{{ asset('uploads/products/'.$auction->product->image) }}"
                         class="card-img-top"
                         alt="Product">
                </div>

                <div class="card-body">

                    <h4 class="fw-bold mb-2">
                        {{ $auction->product->name }}
                    </h4>

                    <p class="mb-1 text-muted">
                        Start Price: ₹{{ $auction->start_price }}
                    </p>

                    <p class="fw-bold text-dark mb-2">
                        Current Price: ₹{{ $auction->current_price }}
                    </p>

                    <div class="timer-badge mb-3">
                        ⏳ <span class="countdown"
                            data-end="{{ strtotime($auction->end_time) }}"></span>
                    </div>

                    <a href="{{ route('user.auction.show',$auction->id) }}"
                       class="btn gradient-btn w-100">
                       View & Bid
                    </a>

                </div>

            </div>

        </div>
        @endforeach

    </div>
</div>

@endsection 
<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll('.countdown').forEach(function(el){

        const endTime = parseInt(el.dataset.end);

        setInterval(function(){

            let now = Math.floor(Date.now()/1000);
            let distance = endTime - now;

            if(distance <= 0){
                el.innerHTML = "Auction Ended";
                return;
            }

            let days = Math.floor(distance / 86400);
            let hours = Math.floor((distance % 86400) / 3600);
            let minutes = Math.floor((distance % 3600) / 60);

            el.innerHTML = days+"d "+hours+"h "+minutes+"m";

        },1000);

    });

});
</script>

