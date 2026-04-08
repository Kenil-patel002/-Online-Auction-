@extends('admin.layout.app')

@section('content')

<div class="container mt-4">

    <h3 class="mb-3">Winning Auctions</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Auction ID</th>
                <th>Product</th>
                <th>Winner</th>
                <th>Winning Price</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        @forelse($winners as $auction)
            <tr>
                <td>#{{ $auction->id }}</td>

                <td>
                    {{ $auction->product->name ?? 'N/A' }}
                </td>

                <td>
                    @if($auction->winner)
                        {{ $auction->winner->name }}
                    @else
                        <span class="text-danger">No Winner</span>
                    @endif
                </td>

                <td>
                    ₹ {{ number_format($auction->current_price) }}
                </td>

                <td>
                    @if($auction->status == 1)
                        <span class="badge bg-success">Completed</span>
                    @else
                        <span class="badge bg-warning">Running</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No winners yet</td>
            </tr>
        @endforelse
        </tbody>

    </table>

</div>

@endsection