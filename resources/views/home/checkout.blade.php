@extends('home.base')

@section('content')

    <div class="container mt-5">
        <div class="row">
            {{-- Address Form --}}
            <div class="col-8">
                <div class="col-12">
                    <h2>Checkout</h2>
                </div>
                <div class="card">
                    <div class="card-header">Enter Address Details for Delivery</div>
                    <div class="card-body">

                        <form action="" method="post"> @csrf <div class="mb-3">
                                <div class="row">
                                    <div class="col"> <label for="">Fullname</label> <input type="text" class="form-control"
                                            value="{{ old('fullname') }}" name="fullname"> @error('fullname') <p
                                            class="text-danger small">{{ $message }}</p> @enderror </div>
                                    <div class="col"> <label for="">Contact</label> <input type="number"
                                            class="form-control" value="{{ old('alt_contact') }}" name="alt_contact">
                                        @error('alt_contact') <p class="text-danger small">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col"> <label for="">Landmark</label> <input type="text" class="form-control"
                                            value="{{ old('landmark') }}" name="landmark"> @error('landmark') <p
                                            class="text-danger small">{{ $message }}</p> @enderror </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col"> <label for="">street_name</label> <input type="text"
                                            class="form-control" value="{{ old('street_name') }}" name="street_name">
                                        @error('street_name') <p class="text-danger small">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col"> <label for="">area</label> <input type="text" class="form-control"
                                            value="{{ old('area') }}" name="area"> @error('area') <p
                                            class="text-danger small">{{ $message }}</p> @enderror </div>
                                    <div class="col"> <label for="">pincodee</label> <input type="text" class="form-control"
                                            value="{{ old('pincodee') }}" name="pincode"> @error('pincodee') <p
                                            class="text-danger small">{{ $message }}</p> @enderror </div>
                                </div>
                                <div class="row">
                                    <div class="col"> <label for="">City</label> <select class="form-select"
                                            value="{{ old('city') }}" name='city'>
                                            <option value="">select city</option>
                                            <option value="purnia">Purnia</option>
                                            <option value="bhagalpur">Bhagalpur</option>
                                            <option value="forbisgang">Forbisgang</option>
                                            <option value="patna">Patna</option>
                                        </select> @error('city') <p class="text-danger small">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col"> <label for="">state</label> <select class="form-select"
                                            value="{{ old('city') }}" name="state">
                                            <option value="">select state</option>
                                            <option value="bihar">Bihar</option>
                                            <option value="mumbai">Mumbai</option>
                                        </select> @error('state') <p class="text-danger small">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col"> <label for="">type</label> <br> <input type="radio" name="type"
                                            value="o"> Office <input type="radio" name="type" value="h" checked> Home </div>
                                </div>
                                <div class="mb-3"> <input type="submit" value="Save Address"
                                        class=" btn btn-success w-100 mt-3 btn-lg"> </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Payment Form --}}
            <div class="col-4 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-info fw-bold h4">Total Balance: ₹{{ $net_payable }}</h2>

                        <form action="{{ route('create.order') }}" method="POST">
                            @csrf
                            <select name="address_id" class="form-select form-select-lg mb-3">
                                <option value="">Select Saved Address</option>
                                @foreach ($addresses as $add)
                                    <option value="{{ $add->id }}">
                                        {{ $add->street_name }}, {{ $add->landmark }}, {{ $add->area }} |
                                        {{ $add->city }} - {{ $add->pincode }} ({{ $add->state }})
                                    </option>
                                @endforeach
                            </select>

                            <input type="hidden" name="amount" value="{{ $net_payable }}">
                            <button type="submit" class="btn btn-primary btn-lg w-100 mt-3">Pay Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection