@extends('admin.layout.app')

@section('content')
<div class="container-fluid" style="background-color: #f8f9fa; min-height: 100vh; padding: 20px;">

    {{-- Page Title --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <h2 class="mb-2 mb-md-0 text-primary">Admin Dashboard</h2>
        <span class="text-muted">Welcome, Admin</span>
    </div>

    <div class="row g-3 mb-4">

    <div class="col-6 col-sm-6 col-md-3">
        <div class="card shadow-sm border-0 text-center bg-white rounded-3">
            <div class="card-body">
                <h6 class="text-muted">Total Users</h6>
                <h3 class="fw-bold text-dark">{{ $totalUsers }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-sm-6 col-md-3">
        <div class="card shadow-sm border-0 text-center bg-white rounded-3">
            <div class="card-body">
                <h6 class="text-muted">Total Auctions</h6>
                <h3 class="fw-bold text-dark">{{ $totalAuctions }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-sm-6 col-md-3">
        <div class="card shadow-sm border-0 text-center bg-white rounded-3">
            <div class="card-body">
                <h6 class="text-muted">Active Auctions</h6>
                <h3 class="fw-bold text-success">{{ $activeAuctions }}</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-sm-6 col-md-3">
        <div class="card shadow-sm border-0 text-center bg-white rounded-3">
            <div class="card-body">
                <h6 class="text-muted">Total Bids</h6>
                <h3 class="fw-bold text-primary">{{ $totalBids }}</h3>
            </div>
        </div>
    </div>

</div>


    {{-- Recent Bids --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Recent Bids</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Product</th>
                            <th>Bid Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    
                       <tbody>
                            @foreach($recentBids as $key => $bid)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $bid->user->name ?? 'N/A' }}</td>
                                <td>{{ $bid->auction->product->name ?? 'N/A' }}</td>
                                <td>₹{{ number_format($bid->bid_amount) }}</td>
                                <td>{{ $bid->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>

                    
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
