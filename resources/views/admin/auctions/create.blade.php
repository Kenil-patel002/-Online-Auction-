@extends('admin.layout.app')

@section('content')
<div class="container mt-4">
    <h2>Create Auction</h2>
    

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.auctions.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Select Product</label>
            <select name="product_id" class="form-control" required>
                <option value="">-- Select Product --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }} (₹{{ $product->price }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Price</label>
            <input type="number" name="start_price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="datetime-local" name="start_time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="datetime-local" name="end_time" class="form-control" required>
        </div>

        <div class="mb-3">
<label>Minimum Increment</label>
<input type="number" name="min_increment" class="form-control">
</div>




        <button class="btn btn-primary">Create Auction</button>
    </form>
</div>
@endsection
