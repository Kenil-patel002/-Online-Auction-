@extends('admin.layout.app')

@section('content')

<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">📈 Highest Bids</h4>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Auction ID</th>
                            <th>Product</th>
                            <th>Highest Bid</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($highestBids as $bid)
                        <tr>

                            <td class="ps-3 fw-semibold">
                                #{{ $bid->auction_id }}
                            </td>

                            <td>
                                {{ $bid->auction->product->name ?? '-' }}
                            </td>

                            <td class="fw-bold text-success">
                                ₹ {{ number_format($bid->highest_amount) }}
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                No bids found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
