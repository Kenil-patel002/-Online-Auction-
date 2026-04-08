@extends('front.layout.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">My Bids</h2>
<form method="GET" class="mb-3 d-flex gap-2">

    <!-- Search -->
    <input type="text" name="search" class="form-control"
           placeholder="Search product..."
           value="{{ request('search') }}">

    <!-- Filter -->
    <select name="status" class="form-control">
        <option value="">All Status</option>
        <option value="Leading" {{ request('status')=='Leading' ? 'selected' : '' }}>Leading</option>
        <option value="Outbid" {{ request('status')=='Outbid' ? 'selected' : '' }}>Outbid</option>
        <option value="Won" {{ request('status')=='Won' ? 'selected' : '' }}>Won</option>
        <option value="Lost" {{ request('status')=='Lost' ? 'selected' : '' }}>Lost</option>
    </select>

    <button class="btn btn-primary">Apply</button>

</form>
    @if($bids->isEmpty())
        <div class="alert alert-info">
            You have not placed any bids yet.
        </div>
    @else
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>My Bid</th>
                    <th>Current Bid</th>
                    <th>Status</th>
                    <th>Auction Ends</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bids as $index => $bid)
                    @php
                        $auction = $bid->auction;
                        $currentBid = $auction->current_price;
                        $isWinning = $bid->bid_amount == $currentBid;
                    @endphp
                    <tr>
                        <td>{{ ($bids->currentPage() - 1) * $bids->perPage() + $loop->iteration }}</td>

                        <td>
                            <strong>{{ $auction->product->name ?? 'N/A' }}</strong>
                        </td>

                        <td>₹{{ number_format($bid->bid_amount) }}</td>

                        <td>₹{{ number_format($currentBid) }}</td>

                        <td>
                            @if($bid->status_label == 'Leading')
                                <span class="badge bg-warning">Leading</span>
                            @elseif($bid->status_label == 'Outbid')
                                <span class="badge bg-secondary">Outbid</span>
                            @elseif($bid->status_label == 'Won')
                                <span class="badge bg-success">Won</span>
                            @elseif($bid->status_label == 'Lost')
                                <span class="badge bg-danger">Lost</span>
                            @endif
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($auction->end_time)->format('d M Y h:i A') }}
                        </td>

                        <td>
                            <a href="{{ url('/user/auction/'.$auction->id) }}" 
                               class="btn btn-sm btn-primary">
                                View Auction
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
{{ $bids->appends(request()->query())->links() }}
</div>
@endsection
