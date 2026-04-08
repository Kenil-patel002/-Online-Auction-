@extends('front.layout.app')

@section('content')

<div class="container py-5">

    <div class="row g-4">

        {{-- Product Image --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 p-3 product-card">
                <img src="{{ asset('uploads/products/'.$auction->product->image) }}"
                     class="img-fluid rounded-4"
                     alt="Product">
            </div>
        </div>

        {{-- Bid Card --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top">

                <h2 class="fw-bold">{{ $auction->product->name }}</h2>

                <p class="text-muted">
                    Start Price: ₹{{ $auction->start_price }}
                </p>

                <h3 class="text-danger fw-bold">
                    Current Bid: ₹{{ $auction->current_price }}
                </h3>

                <p>Condition: {{ $auction->product->condition ?? 'N/A' }}</p>
                <p>Views: {{ $auction->product->views ?? 0 }}</p>
                <p>Model Year: {{ $auction->product->model_year ?? 'N/A' }}</p>
                <p>City: {{ $auction->product->city ?? 'N/A' }}</p>

                {{-- Timer --}}
                <div class="my-3">
                    ⏳ Time Left:
                    <span class="countdown"
                          data-end="{{ strtotime($auction->end_time) }}">
                    </span>
                </div>

                {{-- BID FORM --}}
                @if($auction->status != 'completed')

                <form action="{{ route('user.bids.store') }}" method="POST" novalidate>
                    @csrf

                    <input type="hidden" name="auction_id" value="{{ $auction->id }}">

                    <input type="number"
                           name="bid_amount"
                           value="{{ old('bid_amount') }}"
                           min="{{ $auction->current_price + 1 }}"
                           class="form-control mb-2"
                           placeholder="Enter your bid amount"
                           required>

                    {{-- Inline Error (optional) --}}
                    @error('bid_amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <button type="submit" class="btn btn-primary w-100 mt-2">
                        Place Bid
                    </button>

                </form>

                @endif


                {{-- Bid History --}}
                <h5 class="mt-4">Bid History</h5>

                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($auction->bids->sortByDesc('bid_amount') as $bid)
                        <tr>
                            <td>{{ $bid->user->name }}</td>
                            <td>₹{{ $bid->bid_amount }}</td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>

    </div>

</div>

@endsection


{{-- SweetAlert CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Timer Script --}}
<script>
document.addEventListener("DOMContentLoaded", function(){

    const timer = document.querySelector('.countdown');

    if(timer){

        const endTime = parseInt(timer.dataset.end);

        const interval = setInterval(function(){

            const now = Math.floor(Date.now()/1000);
            const distance = endTime - now;

           if(distance <= 0){
    clearInterval(interval);
    timer.innerHTML = "Auction Ended";

    // Button disable karo instead reload
    let btn = document.querySelector('button[type="submit"]');
    if(btn){
        btn.disabled = true;
        btn.innerText = "Auction Closed";
    }

    return;
}

            let days = Math.floor(distance / 86400);
            let hours = Math.floor((distance % 86400) / 3600);
            let minutes = Math.floor((distance % 3600) / 60);
            let seconds = distance % 60;

            timer.innerHTML =
                days+"d "+ hours+"h "+ minutes+"m "+ seconds+"s";

        },1000);
    }
});
</script>

{{-- ✅ Success Popup --}}
@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function(){
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#28a745'
    });
});
</script>
@endif

{{-- ❌ Manual Error Popup --}}
@if(session('error'))
<script>
document.addEventListener("DOMContentLoaded", function(){
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{{ session('error') }}",
        confirmButtonColor: '#d33'
    });
});
</script>
@endif

{{-- ⚠️ Validation Error Popup --}}
@if ($errors->any())
<script>
document.addEventListener("DOMContentLoaded", function(){
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        text: "{{ $errors->first() }}",
        confirmButtonColor: '#d33'
    });
});
</script>
@endif