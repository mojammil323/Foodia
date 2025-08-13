<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Pannel | {{ env('APP_NAME') }} - test Batter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" /><!-- Toastr CSS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> <!-- Toastr JS -->

</head>

<body>
    <div class="navbar navbar-expand-lg navbar-dark " style="background-color: #41443cff;">
        <div class="container">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" width="150">
            <div class="navbar-nav">
                <a href="{{ route("adminLogout") }}" class="nav-item nav-link">Logout</a>

            </div>
        </div>
    </div>

    <div class="navbar navbar-expand-lg navbar-dark bg-secondary py-0 small">
        <div class="container">
            <div class="navbar-nav">
                <a href="{{ route("admin.dashboard") }}" class="nav-item nav-link">Home</a>
                <a href="{{ route("admin.category") }}" class="nav-item nav-link">Manage Category</a>
                <a href="{{ route("admin.cart.index") }}" class="nav-item nav-link">Manage carts</a>
                <a href="{{ route("admin.product.index") }}" class="nav-item nav-link">Manage Product</a>
                <a href="{{ route("admin.product.insert") }}" class="nav-item nav-link">Insert Product</a>

            </div>
        </div>
    </div>

    @section('content')

    @show

    <script>
        // toastr config
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-center",
             "timeOut": "3000"
        };

        // show error message
        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        // show success message
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif
    </script>



</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>

</html>