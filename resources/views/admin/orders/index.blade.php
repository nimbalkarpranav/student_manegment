@extends('layoute')

@section('content1')
<div class="container">
    <h2 class="mb-4">All Orders</h2>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Order No</th>
                <th>User</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $key => $order)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->user->user_name ?? 'N/A' }}</td>
                <td>₹{{ $order->total_amount }}</td>
                <td>
                    <span class="badge bg-warning">
                        {{ $order->payment_status }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-info">
                        {{ $order->order_status }}
                    </span>
                </td>
                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ url('/admin/orders/'.$order->id) }}" class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
