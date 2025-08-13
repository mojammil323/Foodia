@extends('home.base')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12"><h2>Checkout</h2></div>

        <div class="col-8">
            <div class="card">
                <div class="card-header">Enter Address Details for Delivery</div>
                <div class="card-body">
                    <form id="checkout-form" method="POST" action="{{ route('payment.success') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col">
                                <label>Fullname</label>
                                <input type="text" class="form-control" name="fullname" required>
                            </div>
                            <div class="col">
                                <label>Contact</label>
                                <input type="number" class="form-control" name="alt_contact" required>
                            </div>
                            <div class="col">
                                <label>Landmark</label>
                                <input type="text" class="form-control" name="landmark" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label>Street Name</label>
                                <input type="text" class="form-control" name="street_name" required>
                            </div>
                            <div class="col">
                                <label>Area</label>
                                <input type="text" class="form-control" name="area" required>
                            </div>
                            <div class="col">
                                <label>Pincode</label>
                                <input type="text" class="form-control" name="pincode" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label>City</label>
                                <select class="form-select" name="city" required>
                                    <option value="">Select City</option>
                                    <option value="purnia">Purnia</option>
                                    <option value="bhagalpur">Bhagalpur</option>
                                    <option value="forbisgang">Forbisgang</option>
                                    <option value="patna">Patna</option>
                                </select>
                            </div>
                            <div class="col">
                                <label>State</label>
                                <select class="form-select" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="bihar">Bihar</option>
                                    <option value="mumbai">Mumbai</option>
                                </select>
                            </div>
                            <div class="col">
                                <label>Type</label><br>
                                <input type="radio" name="type" value="o"> Office
                                <input type="radio" name="type" value="h" checked> Home
                            </div>
                        </div>

                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">

                        <button type="button" class="btn btn-danger btn-lg w-100" id="rzp-button">Make Payment ₹{{ $amount }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-4">
            <h4>Pay ₹{{ $amount }}</h4>
            <p>Secure payment via Razorpay</p>
        </div>
    </div>
</div>

<!-- Razorpay script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $key }}",
        "amount": "{{ $amount * 100 }}",
        "currency": "INR",
        "name": "My Laravel Store",
        "description": "Product Payment",
        "order_id": "{{ $order_id }}",
        "handler": function (response) {
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('checkout-form').submit();
        }
    };

    var rzp1 = new Razorpay(options);
    document.getElementById('rzp-button').onclick = function (e) {
        rzp1.open();
        e.preventDefault();
    };
</script>
@endsection
