@extends('home.base')

@section('content')

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h2>Checkout</h2>

            </div>
            <div class="col-8">
                <div class="card">
                    <div class="card-header">Enter Address Details for Delivery</div>
                    <div class="card-body">
                        <form action="" method="post">
                            @csrf
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col">
                                        <label for="">Fullname</label>
                                        <input type="text" class="form-control" value="{{ old('fullname') }}"
                                            name="fullname">
                                        @error('fullname')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="">Contact</label>
                                        <input type="number" class="form-control" value="{{ old('alt_contact') }}"
                                            name="alt_contact">
                                        @error('alt_contact')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="">Landmark</label>
                                        <input type="text" class="form-control" value="{{ old('landmark') }}"
                                            name="landmark">
                                        @error('landmark')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col">
                                        <label for="">street_name</label>
                                        <input type="text" class="form-control" value="{{ old('street_name') }}"
                                            name="street_name">
                                        @error('street_name')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="">area</label>
                                        <input type="text" class="form-control" value="{{ old('area') }}" name="area">
                                        @error('area')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="">pincodee</label>
                                        <input type="text" class="form-control" value="{{ old('pincodee') }}"
                                            name="pincode">
                                        @error('pincodee')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label for="">City</label>
                                        <select class="form-select" value="{{ old('city') }}" name='city'>
                                            <option value="">select city</option>
                                            <option value="purnia">Purnia</option>
                                            <option value="bhagalpur">Bhagalpur</option>
                                            <option value="forbisgang">Forbisgang</option>
                                            <option value="patna">Patna</option>
                                        </select>
                                        @error('city')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="">state</label>
                                        <select class="form-select" value="{{ old('city') }}" name="state">
                                            <option value="">select state</option>
                                            <option value="bihar">Bihar</option>
                                            <option value="mumbai">Mumbai</option>
                                        </select>
                                        @error('state')
                                            <p class="text-danger small">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="">type</label> <br>
                                        <input type="radio" name="type" value="o"> Office
                                        <input type="radio" name="type" value="h" checked> Home
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <input type="submit" value="Save Address" class=" btn btn-success w-100 mt-3 btn-lg">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <div class="col-4">

                <form action="{{ route('pay.now') }}" method="POST">
                    @csrf

                    <div class="d-flex">
                        <h2 class="text-info fw-bold h4">Total Balance: ₹{{ $net_payable }}</h2>

                    </div>

                    <select name="address_id" class="form-select form-select-lg ">
                        <option value="">Select Saved Address</option>
                        @foreach ($addresses as $add)
                            <option value="{{ $add->id }}">
                                {{ $add->street_name }}, {{ $add->landmark }}, {{ $add->area }} |
                                {{ $add->city }} - {{ $add->pincode }} ({{ $add->state }})
                            </option>
                        @endforeach

                    </select>

                    <div class="mt-3">
                        @if($net_payable >= 1000)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="payment_method" value="COD" id="cod">
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>
                        @else
                            <div class="alert alert-warning p-2">
                                Cash on Delivery is not available for orders above ₹1000.
                            </div>
                        @endif
                    </div>



                   <button type="submit" class="btn btn-primary btn-lg w-100 mt-3">Place Order</button>




                </form>


            </div>
        </div>
    </div>




@endsection