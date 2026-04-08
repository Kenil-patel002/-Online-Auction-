@extends('front.layout.app')

@section('content')

<div class="container py-4">
    <h3>My Payments</h3>

    <table class="table table-bordered">
        <tr>
            <th>Auction</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>

        @foreach($payments as $payment)
        <tr>
            <td>#{{ $payment->auction_id }}</td>
            <td>₹ {{ $payment->amount }}</td>
            <td>{{ $payment->status }}</td>
        </tr>
        @endforeach
    </table>
</div>

@endsection
