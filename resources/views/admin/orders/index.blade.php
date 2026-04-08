@extends('admin.layout.app')

@section('content')
<div class="container py-5">

    <h3 class="mb-4">Orders</h3>

    {{-- Search & Filters --}}
   <div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="">
            <div class="row g-3 align-items-end">

                <!-- Search by Name -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search by Name</label>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Enter Customer Name"
                           value="{{ request('search') }}">
                </div>

                <!-- Payment Method -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="">All Payment Methods</option>
                        <option value="COD" {{ request('payment_method') == 'COD' ? 'selected' : '' }}>COD</option>
                        <option value="Online" {{ request('payment_method') == 'Online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>

                <!-- Order Status -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Order Status</label>
                    <select name="order_status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Pending" {{ request('order_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Confirmed" {{ request('order_status') == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
    {{-- Orders Table --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Full Name</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Total</th>
                    <th>Payment Method</th>
                    <th>Payment Status</th>
                    <th>Order Status</th>
                    <th>Placed At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user_id }}</td>
                    <td>{{ $order->full_name }}</td>
                    <td>{{ $order->mobile }}</td>
                    <td>{{ $order->address }}</td>
                    <td>₹ {{ number_format($order->total_amount,2) }}</td>
                    <td>{{ $order->payment_method }}</td>
                    <td>{{ ucfirst($order->payment_status) }}</td>
                    <td>{{ ucfirst($order->order_status) }}</td>
                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">No orders found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $orders->links() }}
    </div>

</div>
@endsection