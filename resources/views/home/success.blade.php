@extends('home.base')

@section('content')
    <div class="container mt-5 text-center">
        <div class="card shadow p-5">
            <!-- Green tick -->
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="#28a745"
                    class="bi bi-check-circle-fill mb-3" viewBox="0 0 16 16">
                    <path
                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03l-3.47-3.47 1.06-1.06L6.97 8.94l4.47-4.47 1.06 1.06-5.53 5.53z" />
                </svg>
            </div>

            <h2 class="text-success">Order Placed Successfully!</h2>
            <p class="text-muted">Thank you for shopping with us.</p>

            <div class="mt-4">
                <h5>Order ID: <strong>#{{ $order->id }}</strong></h5>
                <p>Total Amount: ₹{{ $order->total_amount }}</p>
            </div>

            <div class="mt-4">
                <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Continue Shopping</a>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-success btn-lg">View Order</a>
            </div>
        </div>
    </div>
@endsection