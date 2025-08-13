@extends('home.base')

@section('content')

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header text-center">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                       
                        <form method="POST" action={{ route('login') }}>
                            @csrf

                            <div class="mb-3">
                                <label for="">Email address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                    placeholder="jyoti@gmail.com">
                                @error('email')
                                    <p class="small text-danger">{{ $message }}</p>

                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="">Password</label>
                                <input type="password" name="password" value="{{ old('password') }}" class="form-control"
                                    placeholder="*******">
                                @error('password')
                                    <p class="small text-danger">{{ $message }}</p>

                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Login</button>
                        </form>

                        <div class="row mt-3">
                            <a href="{{ route("signup") }}">Yet Not Register</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection