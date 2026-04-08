@extends('admin.layout.app') {{-- tamaro main admin layout --}}

@section('content')
<div class="container">
    <h2>Edit Auction</h2>

    <form action="{{ route('admin.auctions.update', $auction->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Product Name --}}
        <select name="product_id" class="form-control" required>
    @foreach($products as $product)
        <option value="{{ $product->id }}"
            {{ $auction->product_id == $product->id ? 'selected' : '' }}>
            {{ $product->name }}
        </option>
    @endforeach
</select>
s
        {{-- Start Price --}}
        <div class="mb-3">
            <label class="form-label">Start Price</label>
            <input type="number"
                   name="start_price"
                   class="form-control"
                   value="{{ old('start_price', $auction->start_price) }}"
                   required>
        </div>

        {{-- Start Time --}}
        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="datetime-local"
                   name="start_time"
                   class="form-control"
                   value="{{ old('start_time', date('Y-m-d\TH:i', strtotime($auction->start_time))) }}"
                   required>
        </div>

        {{-- End Time --}}
        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="datetime-local"
                   name="end_time"
                   class="form-control"
                   value="{{ old('end_time', date('Y-m-d\TH:i', strtotime($auction->end_time))) }}"
                   required>
        </div>

        <button type="submit" class="btn btn-success">
            Update Auction
        </button>

        <a href="{{ route('admin.auctions.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>
@endsection
