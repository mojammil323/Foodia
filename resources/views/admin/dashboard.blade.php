@extends('admin.adminBase')

@section('content')

    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-8"></div>
                <div class="col-4 mt-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card bg-success text-white shadow">
                                <div class="card-body">
                                    <h2 class="display-3">{{ $categories }}+</h2>
                                    <p class="fw-bold">Total Category</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-danger text-white shadow">
                                <div class="card-body">
                                    <h2 class="display-3">{{ $products }}+</h2>
                                    <p class="fw-bold">Total Dishes</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1 g-3">
                        <div class="col-6">
                            <div class="card bg-warning text-white shadow">
                                <div class="card-body">
                                    <h2 class="display-3">39+</h2>
                                    <p class="fw-bold">Happy Customer</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-primary text-white shadow">
                                <div class="card-body">
                                    <h2 class="display-3">43+</h2>
                                    <p class="fw-bold">Total Orders</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection