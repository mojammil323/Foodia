@extends('admin.adminBase')

@section('content')

    <div class="container">
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning ">
                        <p class=" h4 fw-bold text-center">Manage Cart ({{ count($carts) }})</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-12">

                        @foreach ($carts as $item)
                            <div class="card mt-4">
                                <div class="card-header">
                                    <table class="table">
                                        <tr>
                                            <th>Order Id</th>
                                            <td>{{ $item->id }}</td>
                                            <th>Order By</th>
                                            <td>{{ $item->users->name }}</td>
                                            <th>Contact Us</th>
                                            <td>{{ $item->users->email }}</td>
                                        </tr>

                                    </table>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Qty</th>
                                            <th>Product Image</th>
                                        </tr>
                                        @foreach ($item->orderItem as $i)
                                            <tr>
                                                <td>{{$i->id  }}</td>
                                                <td>{{$i->product->title  }}</td>
                                                <td>{{$i->qty  }}</td>
                                                <td>
                                                    <img src="{{ asset('uploads/products/' . $i->product->image) }}" width="50"
                                                        alt="">
                                                </td>

                                                </td>
                                            </tr>

                                        @endforeach
                                    </table>
                                </div>
                            </div>

                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection