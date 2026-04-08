@extends('front.layout.app')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#198754'
    });
</script>
@endif

{{-- 🔥 SLIDER --}}
<div id="auctionSlider" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#auctionSlider" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#auctionSlider" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#auctionSlider" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="{{ asset('images/slider/car1.jpg') }}" class="d-block w-100 slider-img">
            <div class="carousel-caption">
                <h2>Bid Smart, Win Premium Products</h2>
                <p>Join the most trusted auction platform</p>
                <a href="{{ route('user.auctions.index') }}" class="btn btn-primary">Start Bidding</a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/slider/watch.jpg') }}" class="d-block w-100 slider-img">
            <div class="carousel-caption">
                <h2>Exclusive Deals Everyday</h2>
                <p>Find rare and valuable items</p>
                <a href="{{ route('user.auctions.index') }}" class="btn btn-success">Explore Now</a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/slider/Electronics.jpg') }}" class="d-block w-100 slider-img">
            <div class="carousel-caption">
                <h2>100% Secure Payments</h2>
                <p>Safe & transparent bidding system</p>
                <a href="{{ route('user.auctions.index') }}" class="btn btn-warning">Join Today</a>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#auctionSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#auctionSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

{{-- 🔥 FEATURED LIVE AUCTIONS --}}
{{-- 🔥 FEATURED LIVE AUCTIONS --}}
<div class="container my-5 product-section">
    <h3 class="mb-4">🔥 Featured Live Auctions</h3>

    <div class="row">
        @foreach($featuredAuctions as $index => $auction)
        <div class="col-md-4 mb-4 product-item {{ $index >= 3 ? 'd-none extra-product' : '' }}">
            
            <div class="card shadow h-100 border-0 auction-card"
                 onclick="window.location='{{ route('user.auction.show', $auction->id) }}'">

                {{-- IMAGE --}}
                <div class="img-wrapper">
                    <img src="{{ asset('uploads/products/'.$auction->product->image) }}" 
                         class="img-fluid">

                  
                </div>

                {{-- BODY --}}
                <div class="card-body">
                    <h5>{{ $auction->product->name }}</h5>
                    <p>Current Bid: <strong>₹{{ $auction->current_price }}</strong></p>

                    <a href="{{ route('user.auction.show', $auction->id) }}" 
                       class="btn btn-sm btn-primary w-100"
                       onclick="event.stopPropagation()">
                        Bid Now
                    </a>
                </div>

            </div>

        </div>
        @endforeach
    </div>

    @if(count($featuredAuctions) > 3)
    <div class="text-center mt-3">
        <button class="btn btn-outline-primary viewMoreBtn">View More</button>
    </div>
    @endif
</div>

{{-- 🔥 CATEGORIES --}}
<div class="container my-5">
    <h3 class="mb-4">📂 Browse by Categories</h3>
    <div class="row text-center">
        @foreach($categories as $cat)
        <div class="col-md-2 col-6 mb-3">
    <div class="card category-card p-3 shadow-sm text-center">
        <h6 class="category-text">{{ $cat->name }}</h6>
    </div>
</div>
        @endforeach
    </div>
</div>

{{-- 🔥 UPCOMING AUCTIONS --}}
<div class="container my-5 product-section">
    <h3 class="mb-4">⏳ Upcoming Auctions</h3>

    <div class="row">
        @foreach($upcomingAuctions as $index => $auction)
        <div class="col-md-4 mb-4 product-item {{ $index >= 3 ? 'd-none extra-product' : '' }}">
    <div class="card shadow h-100 border-0">

        <div class="img-wrapper">
            <img src="{{ asset('uploads/products/'.$auction->product->image) }}" 
                 class="img-fluid">

            
        </div>

        <div class="card-body">
            <h5>{{ $auction->product->name }}</h5>

            <p>
                Starts At: 
                <strong>{{ \Carbon\Carbon::parse($auction->start_time)->format('d M Y, h:i A') }}</strong>
            </p>

            <button class="btn btn-outline-secondary w-100" disabled>
                Coming Soon
            </button>
        </div>

    </div>
</div>
        @endforeach
    </div>

    @if(count($upcomingAuctions) > 3)
    <div class="text-center mt-3">
        <button class="btn btn-outline-primary viewMoreBtn">View More</button>
    </div>
    @endif
</div>

{{-- 🔥 WHY CHOOSE US --}}
<div class="bg-light py-5">
    <div class="container">
        <h3 class="mb-4 text-center">⭐ Why Choose Us</h3>
        <div class="row text-center">
            <div class="col-md-3 mb-3">🔒 Secure Payments</div>
            <div class="col-md-3 mb-3">⚡ Real-time Bidding</div>
            <div class="col-md-3 mb-3">👥 Verified Users</div>
            <div class="col-md-3 mb-3">📞 24/7 Support</div>
        </div>
    </div>
</div>

{{-- 🔥 JS --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".viewMoreBtn").forEach(button => {

        button.addEventListener("click", function () {

            const section = this.closest(".product-section");

            section.querySelectorAll(".extra-product").forEach(el => {
                el.classList.toggle("d-none");
            });

            this.innerText = this.innerText === "View More" ? "View Less" : "View More";

        });

    });

});
</script>




@endsection