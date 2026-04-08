@extends('admin.layout.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Auctions</h2>
        <a href="{{ route('admin.auctions.create') }}" class="btn btn-primary">
            + Create Auction
        </a>
    </div>
    <div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.auctions.index') }}">
            <div class="row g-3">

                {{-- Product Search --}}
                <div class="col-md-4">
                    <input type="text"
                           name="product"
                           value="{{ request('product') }}"
                           class="form-control"
                           placeholder="Search Product Name">
                </div>

                {{-- Status Dropdown --}}
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="upcoming" {{ request('status')=='upcoming'?'selected':'' }}>Upcoming</option>
                        <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                        <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-md-4 d-flex">
                    <button type="submit" class="btn btn-primary w-100 me-2">
                        Filter
                    </button>

                    <a href="{{ route('admin.auctions.index') }}"
                       class="btn btn-secondary w-100">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Start Price</th>
                <th>Current Price</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($auctions as $auction)
                <tr>
                    <td>{{ ($auctions->currentPage() - 1) * $auctions->perPage() + $loop->iteration }}</td>
                    <td>{{ $auction->product->name }}</td>
                    <td>₹{{ $auction->start_price }}</td>
                    <td>₹{{ $auction->current_price }}</td>
                    <td>{{ $auction->start_time }}</td>
                    <td>{{ $auction->end_time }}</td>
                    <td>
                    
 @if($auction->status == 'upcoming')
<span class="badge bg-warning">Upcoming</span>

@elseif($auction->status == 'completed')
<span class="badge bg-danger">Completed</span>

@else
<span class="badge bg-success">Active</span>
@endif
</td>

                    <td>
                        {{-- Edit Icon --}}
                        <a href="{{ route('admin.auctions.edit', $auction->id) }}"
                           class="btn btn-sm btn-outline-primary rounded-circle me-2"
                           title="Edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        {{-- Delete Icon --}}
                        <form action="{{ route('admin.auctions.destroy', $auction->id) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirm('Are you sure you want to delete this auction?');">
                            @csrf
                            @method('DELETE')
                        
                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger rounded-circle"
                                    title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>


                </tr>
                
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No auctions found
                    </td>
                </tr>
            @endforelse
           
        </tbody>
    </table>
  @if($auctions->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $auctions->links() }}
    </div>
@endif

</div>
@endsection
