@extends('front.layout.app')

@section('content')

<div class="container py-5">

    <!-- Page Title -->
    <div class="d-flex align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            🏆 Auction Winners
        </h2>
    </div>
      <form method="GET" action="{{ route('user.winners.index') }}" class="mb-3">
    <div class="row">
        
        <!-- Search -->
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search product..." 
                   value="{{ request('search') }}">
        </div>

        <!-- Min Price -->
        <div class="col-md-3">
            <input type="number" name="min_price" class="form-control" 
                   placeholder="Min Price"
                   value="{{ request('min_price') }}">
        </div>

        <!-- Max Price -->
        <div class="col-md-3">
            <input type="number" name="max_price" class="form-control" 
                   placeholder="Max Price"
                   value="{{ request('max_price') }}">
        </div>

        <!-- Button -->
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Search
            </button>
        </div>

    </div>
</form>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

        <div class="table-responsive">
          
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Auction</th>
                        <th>Product</th>
                        <th>Winner</th>
                        <th>Winning Price</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($winners as $auction)
                <tr class="align-middle">

                    <!-- Auction ID -->
                    <td class="fw-semibold">#{{ $auction->id }}</td>

                    <!-- Product -->
                    <td>
                        <div class="d-flex align-items-center gap-3">

                            @if($auction->product && $auction->product->image)
                                <img src="{{ asset('uploads/products/'.$auction->product->image) }}"
                                     width="50"
                                     class="rounded shadow-sm">
                            @endif

                            <div>
                                <div class="fw-semibold">
                                    {{ $auction->product->name ?? 'Product Deleted' }}
                                </div>
                                <small class="text-muted">
                                    Auction Ended
                                </small>
                            </div>
                        </div>
                    </td>

                    <!-- Winner -->
                    <td>
                        @if($auction->winner)
                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                {{ $auction->winner->name }}
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">
                                No Winner
                            </span>
                        @endif
                    </td>

                    <!-- Winning Price -->
                    <td class="fw-bold text-success">
                        ₹ {{ number_format($auction->current_price) }}
                    </td>

                    <!-- Action -->
                    <td>
                        @if(auth()->check() && auth()->id() == $auction->winner_user_id)

                            @if(in_array($auction->id, $cartAuctionIds))
                                <a href="{{ route('user.cart.index') }}"
                                   class="btn btn-success btn-sm px-3">
                                   🧾 Go To Cart
                                </a>
                            @else
                                <form action="{{ route('user.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="auction_id" value="{{ $auction->id }}">
                                    <button class="btn btn-primary btn-sm px-3">
                                        🛒 Add To Cart
                                    </button>
                                </form>
                            @endif

                        @else
                            <span class="badge bg-secondary px-3 py-2">
                                -
                            </span>
                        @endif
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        No winners yet
                    </td>
                </tr>
                @endforelse

                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-4">
    {{ $winners->links() }}
</div>
        </div>

    </div>
</div>

@endsection