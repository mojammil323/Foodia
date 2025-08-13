<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Test Batter</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />

    <style>
        /* Page Load Animation */
        body {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        body.loaded {
            opacity: 1;
            transform: translateY(0);
        }

        /* Scroll Reveal Animation */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

</head>

<body style="background-color: #e0edf8ff;">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #000080;">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('home.index') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="150">
            </a>

            <!-- Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Left Space -->
                <ul class="navbar-nav me-auto"></ul>

                <!-- Search Box (Center) -->
                <form class="d-flex mx-auto my-2" style="max-width: 500px; width: 60%;" action="" method="GET">
                    <div class="input-group w-60">
                        <input type="search" class="form-control form-control" name="query"
                            placeholder="Search your favorite food..." aria-label="Search" required>
                        <button class="btn btn-dark " type="submit">Search</button>
                    </div>
                </form>

                <!-- Right Menu -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('home.index') }}" class="nav-link">Home</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="#" class="nav-link text-capitalize fw-bold">{{ auth()->user()->name }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('logout') }}" class="nav-link">Logout</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('cart') }}" class="nav-link">Cart</a>
                        </li>
                    @endauth
                    @guest
                        <li class="nav-item">
                            <a href="{{ route('signup') }}" class="nav-link">Create an Account</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Login</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- sub header -->

    <div class="navbar navbar-expand-lg navbar-dark bg-secondary py-0 small">
        <div class="container">
            <div class="navbar-nav">
                <a href="" class="nav-item nav-link">Home</a>
                <a href="" class="nav-item nav-link">Manage Category</a>
                <a href="" class="nav-item nav-link">Manage carts</a>
                <a href="" class="nav-item nav-link">Manage Product</a>
                <a href="" class="nav-item nav-link">Insert Product</a>

            </div>
        </div>
    </div>

    @section('content')
    @show

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Bootstrap JS (important for toggler) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toastr Messages -->
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-center"
        };

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif
    </script>


    <!-- footer part -->


    <div class="container-fluid bg-dark py-5 reveal">
        <div class="row px-3 px-md-5 text-white">
            <!-- Logo and description -->
            <div class="col-12 col-md-4 mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="200">
                <p class="text-secondary mt-3">
                    Foodya is a modern online food ordering and delivery platform where users can order delicious meals
                    from their favorite restaurants, street food stalls, and home chefs.
                    Our mission is simple – to deliver fresh, tasty, and affordable food right to your doorstep without
                    any hassle.
                </p>
            </div>

            <!-- More About -->
            <div class="col-6 col-md-3 mb-4">
                <h5 class="fw-bold">More About Foodia</h5>
                <div class="mt-2">
                    <!-- <a href="#" class="nav-link text-white"><i class="bi bi-house-fill"></i> Home</a> -->
                    <a href="#" class="nav-link text-white"><i class="bi bi-escape"></i> About</a>
                    <a href="#" class="nav-link text-white"><i class="bi bi-telephone-forward"></i> Contact Us</a>
                    <a href="#" class="nav-link text-white"><i class="bi bi-book"></i> foods</a>
                    <a href="#" class="nav-link text-white"><i class="bi bi-basket3-fill"></i> Shipping Info</a>
                </div>
            </div>

            <!-- Social Media -->
            <div class="col-6 col-md-2 mb-4">
                <h6 class="fw-bold">Social Media Links</h6>
                <a href="#" class="nav-link text-white"><i class="bi bi-instagram"></i> Instagram</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-facebook"></i> Facebook</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-youtube"></i> YouTube</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-twitter"></i> Twitter</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-pinterest"></i> Pinterest</a>
            </div>

            <!-- Policies -->
            <div class="col-12 col-md-3 mb-4">
                <h6 class="fw-bold">Manage All Policy</h6>
                <a href="#" class="nav-link text-white"><i class="bi bi-columns-gap"></i> Terms & Conditions</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-bag-dash-fill"></i> Return & Refund Policy</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-filter-square-fill"></i> Browse by Category</a>
                <a href="#" class="nav-link text-white"><i class="bi bi-bug-fill"></i> Careers & Jobs</a>
            </div>
        </div>

        <!-- Social Icons Bottom -->
        <div class="text-center mt-4">
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <!-- Example social icons -->
                <h3 class="fw-bold text-white h1">🫵🏻ـــــــــــــــﮩ٨ـ❤️️</h3>

            </div>
            <p class="text-secondary mt-3">© 2025 Foodya Pvt. Ltd. – Serving Happiness, One Meal at a Time. All Rights
                Reserved.</p>
        </div>
    </div>


    <script>
        // Page Load Animation
        window.addEventListener("load", function () {
            document.body.classList.add("loaded");
        });

        // Scroll Reveal Animation
        function revealOnScroll() {
            const reveals = document.querySelectorAll(".reveal");
            reveals.forEach((el) => {
                const windowHeight = window.innerHeight;
                const revealTop = el.getBoundingClientRect().top;
                const revealPoint = 100; // trigger point

                if (revealTop < windowHeight - revealPoint) {
                    el.classList.add("active");
                }
            });
        }

        window.addEventListener("scroll", revealOnScroll);
        window.addEventListener("load", revealOnScroll);
    </script>


</body>


</html>