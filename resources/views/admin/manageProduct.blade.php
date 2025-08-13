@extends('admin.adminBase')

@section('content')

    <div class="container">
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning ">
                        <p class=" h4 fw-bold text-center">Manage Product ({{ count($products) }})</p>
                    </div>
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>title</th>
                                <th>IsVeg</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->title }}</td>
                                    
                                    <td>
                                        @if($item->isVeg == '1')
                                            <img src="{{ asset('images/vegg.png') }}" width="40" alt="Veg">
                                        @else
                                            <img src="{{ asset('images/non-veg.jpg') }}" width="40" alt="Non-Veg">
                                        @endif
                                    </td>

                                    <td>₹{{ $item->discount_price }} <del>₹{{ $item->price }}</del></td>
                                    <td><img src="{{ asset('uploads/products/' . $item->image) }}" width="50" alt=""></td>
                                    <td>{{ $item->description }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>{{ $item->category->cat_title ?? 'No Category' }}</td>



                                    <td>
                                        <div class="btn-group">
                                            <a href="" class="btn btn-danger">delete</a>
                                        </div>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

@endsection