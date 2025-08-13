<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Pannel | {{ env('APP_NAME') }} - test Batter</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <!-- Toastr CSS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> <!-- Toastr JS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">



</head>

<body>
    <div class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="" class="navbar-brand">Admin Pannel | {{ env("APP_NAME") }}</a>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header text-center">
                        <h4>Admin Login</h4>
                    </div>
                    <div class="card-body">


                        <form method="POST" action="">
                            @csrf

                            <div class="mb-3">
                                <label for="">Email address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                    placeholder="jyoti@gmail.com">

                            </div>
                            <div class="mb-3">
                                <label for="">Password</label>
                                <input type="password" name="password" value="{{ old('password') }}"
                                    class="form-control" placeholder="*******">

                            </div>


                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>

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

</html>