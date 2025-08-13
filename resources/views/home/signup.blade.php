@extends('home.base')

@section('content')

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header text-center">
                        <h4>Regiter Here</h4>
                    </div>
                    <div class="card-body">


                        <form method="POST" action="{{ route('signup') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="">Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                                    placeholder="Saim Hussain">
                                @error('name')
                                    <p class="small text-danger">{{ $message }}</p>

                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="">Email address</label>
                                <input type="text" name="email" value="{{ old('email') }}" class="form-control"
                                    placeholder="jyoti@gmail.com">
                                @error('email')
                                    <p class="small text-danger">{{ $message }}</p>

                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="">Password</label>
                                <input type="password" name="password" value="{{ old('password') }}" class="form-control"
                                    placeholder="*******">
                                @error('email')
                                    <p class="small text-danger">{{ $message }}</p>

                                @enderror
                            </div>


                            <button type="submit" class="btn btn-danger w-100">Creat an Account </button>
                        </form>
                         <div class="row mt-3">
                            <a href="{{ route("login") }}">Already Register?</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection