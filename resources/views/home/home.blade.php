@extends('home.base')

@section('content')

    <div class="container mt-4">
        @foreach ($categories as $cat)
            <div class="container mb-5">
                <div class="row mb-3">
                    <div class="col-12">
                        <h2>{{ $cat->cat_title }}</h2>
                    </div>

                </div>
                <div class="row reveal">
                    @if ($cat->product && count($cat->product) > 0)
                        @foreach ($cat->product as $item)
                            <div class="col-md-3 mb-4">
                                <div class="card  shadow-sm" style="transition: all 0.3s ease-in-out;"
                                    onmouseover="this.classList.add('shadow-lg')" onmouseout="this.classList.remove('shadow-lg')">


                                    <div style="position: relative; height: 120px; overflow: hidden;">
                                        {{-- Product Image --}}
                                        <img src="{{ asset('uploads/products/' . $item->image) }}" alt="Product Image" class="w-100"
                                            style="height: 120px; object-fit: cover;">

                                        {{-- Veg/Non-Veg Icon Overlay --}}
                                        @if($item->isVeg == '1')
                                            <img src="{{ asset('images/vegg.png') }}" alt="Veg Icon"
                                                style="position: absolute; top: 5px; right: 5px; width: 40px; height: 40px;">
                                        @else
                                            <img src="{{ asset('images/non-veg.jpg') }}" alt="Non-Veg Icon"
                                                style="position: absolute; top: 5px; right: 5px; width: 36px; height: 36px;">
                                        @endif
                                    </div>

                                    <div class="card-body">
                                        <h5 class="card-title">{{ $item->title ?? 'No Tital available.' }}</h5>
                                        

<!-- 
                                        <p class="card-text text-truncate" title="{{ $item->description }}">
                                            {{ $item->description ?? 'No description available.' }}

                                        </p> -->

                                        <p class="card-text">
                                            <strong>₹{{ $item->price }}</strong>
                                            <del class="text-muted">₹{{ $item->discount_price }}</del>
                                            <a href="{{ route('addToCart', $item->id) }}" class="btn btn-success btn-sm rounded-0 ms-3"> Add to Cart</a>

                                        </p>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <p>No products in this category.</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

@endsection