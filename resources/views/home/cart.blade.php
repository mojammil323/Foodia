@extends('home.base')

@section('content')

    <style>
        /* Mobile screen adjustments */
        @media (max-width: 576px) {
            h2 {
                font-size: 20px;
            }

            .card-body .col-2 {
                flex: 0 0 40%;
                max-width: 40%;
            }

            .card-body .col-10 {
                flex: 0 0 60%;
                max-width: 60%;
            }

            .card-body img {
                max-height: 100px;
                object-fit: contain;
            }

            .col-5 {
                margin-top: 10px;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 577px) and (max-width: 992px) {
            .card-body img {
                max-height: 120px;
                object-fit: contain;
            }
        }
    </style>

    <div class="container mt-5">
        <div class="row reveal">
            <div class="col-12 mb-3">
                <h2>My Cart ({{ $count = count($order->orderItem) }})</h2>
            </div>

            @if ($count)
                <div class="col-lg-8 col-md-7 col-sm-12">
                    @php
                        $total_price = $total_discount_price = $net_payable = 0;
                        $delivery_charge = 50;
                    @endphp

                    @foreach ($order->orderItem as $item)
                        <div class="card mt-2">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <!-- Product Image -->
                                    <div class="col-4 col-sm-3 col-md-2">
                                        <img src="{{ asset('uploads/products/' . $item->product->image) }}" alt="Product Image"
                                            class="w-100 rounded border">
                                    </div>

                                    <!-- Product Details -->
                                    <div class="col-8 col-sm-9 col-md-10">
                                        <h2 class="h6 text-capitalize">{{ $item->product->title }}</h2>
                                        <div>
                                            <h6 class="mb-1">
                                                ₹{{ $item->product->discount_price * $item->qty }}/-
                                                <del class="text-muted">
                                                    ₹{{ $item->product->price * $item->qty }}/-
                                                </del>
                                            </h6>
                                        </div>
                                        <!-- Quantity Buttons -->
                                        <div class="mt-2">
                                            <a href="{{ route('removeFromCart', $item->product->id) }}"
                                                class="btn btn-sm btn-danger">-</a>
                                            <span class="mx-2">{{ $item->qty }}</span>
                                            <a href="{{ route('addToCart', $item->product->id) }}"
                                                class="btn btn-sm btn-success">+</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                            $total_price += ($item->product->price * $item->qty);
                            $total_discount_price += ($item->product->discount_price * $item->qty);
                        @endphp
                    @endforeach
                </div>

                <!-- Summary Section -->
                <div class="col-lg-4 col-md-5 col-sm-12 mt-3 mt-md-0">
                    <div class="list-group">
                        <span class="list-group-item d-flex justify-content-between">
                            Total Price
                            <strong>₹{{ $total_price }}</strong>
                        </span>
                        <span class="list-group-item bg-success text-white d-flex justify-content-between">
                            Discount
                            <strong>₹{{ $total_price - $total_discount_price }}</strong>
                        </span>
                        <span class="list-group-item d-flex justify-content-between">
                            Tax (GST 18%)
                            <strong>₹{{ $gst = $total_discount_price * 0.18 }}</strong>
                        </span>
                        @php
                            $net_payable = $total_discount_price + $gst;
                            $delivery_charge = ($net_payable <= 500) ? 50 : 0;
                        @endphp
                        <span class="list-group-item d-flex justify-content-between">
                            Delivery Charge
                            <strong>
                                @if ($delivery_charge)
                                    ₹{{ $delivery_charge }}
                                @else
                                    Free
                                @endif
                            </strong>
                        </span>
                        <span class="list-group-item h5 fw-bold d-flex justify-content-between">
                            Net Payable
                            <strong>₹{{ $net_payable + $delivery_charge }}</strong>
                        </span>
                    </div>
                    <div class="row mt-3 g-2">
                        <div class="col-6">
                            <a href="{{ route('home.index') }}" class="btn btn-warning w-100">Add More</a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('checkout') }}" class="btn btn-success w-100">Proceed</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-12 text-center">
                    <h2 class="display-6 fw-bold text-secondary">Cart is Empty 😫</h2>
                    <a href="{{ route('home.index') }}" class="btn btn-lg btn-dark mt-3">Shop Now 👍</a>
                </div>
            @endif
        </div>
    </div>

@endsection