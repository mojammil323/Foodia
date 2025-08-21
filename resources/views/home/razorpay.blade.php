@extends('home.base')

@section('content')

    <div class="container text-center mt-5">
        <h1>Congratulation to continiouss tha Order..</h1>
        <h3>Are Conforn to Pay</h3>
        <button id="rzp-button1" class="btn btn-success btn-lg mt-3 mb-5">Pay ₹{{ $amount / 100 }}</button>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "{{ $key }}",
            "amount": "{{ $amount }}",
            "currency": "INR",
            "name": "Foodiya",
            "description": "Test Transaction",
            "order_id": "{{ $orderId }}",
            "handler": function (response) {
                // yaha success route hit karwa do
                fetch("{{ route('payment.success') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(response)
                }).then(res => res.text())
                    .then(data => alert(data));
            },
            "theme": {
                "color": "#3399cc"
            }
        };
        var rzp1 = new Razorpay(options);
        document.getElementById('rzp-button1').onclick = function (e) {
            rzp1.open();
            e.preventDefault();
        }
    </script>
@endsection