@extends('admin.adminBase')

@section('content')

    <div class="container">
        <div class="row mt-4">
            <div class="col-12">
                <h2 class="display-6">Manage Category ({{ count($categories) }})</h2>
                <div class="row">
                    <div class="col-9">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->cat_title }}</td>
                                        <td>

                                            <div class="d-flex gap-2">
                                                <form action="{{ route('admin.category.delete', ['id' => $item->id]) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                                <a href="#rock{{ $loop->index }}" class="btn btn-info btn-sm"
                                                    data-bs-toggle="modal">Edit</a>


                                                <!-- Edit Form  usign bootstrap modal -->
                                                <div class="modal fade" id="rock{{ $loop->index }}">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">Edit Category</div>
                                                            <div class="modal-body">
                                                                <div class="card">
                                                                    <div class="card-body">
                                                                        <form action="{{ Route('admin.category.update',$item->id) }}" method="post">
                                                                            @csrf

                                                                            <div class="mb-3">
                                                                                <label for="">Title</label>
                                                                                <input type="text" name="cat_title"
                                                                                    value="{{ old('cat_title', $item->cat_title) }}"
                                                                                    class="form-control">
                                                                                @error('cat_title')
                                                                                    <p class="small text-danger">{{ $message }}</p>
                                                                                @enderror
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                <input type="submit" value="Update Category"
                                                                                    class="btn btn-success">
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-3">
                        <div class="card">
                            <div class="card-body">
                                <form action="" method="post">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="">Title</label>
                                        <input type="text" name="cat_title" value="{{ old("cat_title") }}"
                                            class="form-control">
                                        @error('cat_title')
                                            <p class="small text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <input type="submit" value="Create Category" class="btn btn-success">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection