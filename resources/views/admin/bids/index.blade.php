@extends('admin.layout.app')

@section('content')

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <h3 class="fw-bold mb-3 mb-md-0">📊 All Bids (Admin)</h3>

<div class="card shadow-sm mb-3 mt-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.bids.index') }}">
            <div class="row g-3">

                {{-- User Search --}}
                <div class="col-md-3">
                    <input type="text"
                           name="user"
                           value="{{ request('user') }}"
                           class="form-control"
                           placeholder="Search User">
                </div>

                {{-- Product Search --}}
                <div class="col-md-3">
                    <input type="text"
                           name="product"
                           value="{{ request('product') }}"
                           class="form-control"
                           placeholder="Search Product">
                </div>

                {{-- Status Dropdown --}}
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Won" {{ request('status')=='Won'?'selected':'' }}>Won</option>
                        <option value="Lost" {{ request('status')=='Lost'?'selected':'' }}>Lost</option>
                        <option value="Pending" {{ request('status')=='Pending'?'selected':'' }}>Pending</option>
                    </select>
                </div>

                {{-- From Date --}}
                <div class="col-md-2">
                    <input type="date"
                           name="from_date"
                           value="{{ request('from_date') }}"
                           class="form-control">
                </div>

                {{-- To Date --}}
                <div class="col-md-2">
                    <input type="date"
                           name="to_date"
                           value="{{ request('to_date') }}"
                           class="form-control">
                </div>

                {{-- Buttons --}}
                <div class="col-md-12 d-flex mt-2">
                    <button class="btn btn-primary me-2">
                        Filter
                    </button>

                    <a href="{{ route('admin.bids.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>  
        <span class="badge bg-dark fs-6">
            Total Bids: {{ $bids->total() ?? $bids->count() }}
        </span>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#ID</th>
                            <th>User</th>
                            <th>Product</th>
                            <th>Auction</th>
                            <th>Bid Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bids as $bid)
                        <tr>

                            <td class="fw-semibold">#{{ $bid->id }}</td>

                            {{-- User --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center"
                                         style="width:35px;height:35px;font-size:14px;">
                                        {{ strtoupper(substr($bid->user->name,0,1)) }}
                                    </div>
                                    <span>{{ $bid->user->name }}</span>
                                </div>
                            </td>

                            {{-- Product --}}
                            <td>{{ $bid->auction->product->name ?? '-' }}</td>

                            {{-- Auction ID --}}
                            <td>
                                <span class="badge bg-secondary">
                                    #{{ $bid->auction_id }}
                                </span>
                            </td>

                            {{-- Bid Amount --}}
                            <td class="fw-bold text-success">
                                ₹ {{ number_format($bid->bid_amount) }}
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($bid->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($bid->status == 'won')
                                    <span class="badge bg-success">Won</span>
                                @else
                                    <span class="badge bg-danger">Lost</span>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td>
                                {{ $bid->created_at->format('d M Y, h:i A') }}
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No bids found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap">
                <div class="text-muted small">
                    Showing {{ $bids->firstItem() ?? 0 }}
                    to {{ $bids->lastItem() ?? 0 }}
                    of {{ $bids->total() ?? $bids->count() }} results
                </div>

                <div>
                    {{ $bids->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
