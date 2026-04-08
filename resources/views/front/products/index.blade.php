@extends('front.layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">All Products</h2>
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 mb-3">
                <div class="card h-100 border-0 shadow-none" style="border: none !important; box-shadow: none !important;">



                    @if($product->image)
                        <img src="{{ asset('uploads/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">Price: ₹{{ $product->price }}</p>
                        <p class="card-text">SKU: {{ $product->sku }}</p>

                        <a href="{{ route('user.product.show', $product->id) }}" 
                            class="btn btn-primary">
                            View Details</a>

                       



                    </div>
                    <form method="POST" action="/wishlist/{{ $product->id }}"> @csrf <button class="btn btn-outline-danger">❤️ Wishlist</button>
                </div>
            </div>
        @empty
            <p>No products available right now.</p>
        @endforelse
    </div>
</div>
@endsection
