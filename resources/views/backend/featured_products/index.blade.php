@extends('backend.master')

@section('title', 'Featured Products')

@section('style')
    <style>
        img {
            width: 50px;
            height: 50px;
        }
    </style>
@endsection


@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Featured Products</span>
        </nav>

        <div class="sl-pagebody">
            <div class="sl-page-title">
                <h5>Products</h5>
            </div><!-- sl-page-title -->

            <div class="card pd-20 pd-sm-40 mg-t-50">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-primary mg-b-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>category</th>
                                <th>Old Price</th>
                                <th>New Price</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $val)
                                <tr>
                                    <td>{{ $val->id }}</td>
                                    <td>{{ $val->name }}</td>
                                    <td>{{ $val->category->name }}</td>
                                    <td>{{ $val->old_price ? $val->old_price : '' }}</td>
                                    <td>{{ $val->new_price }}</td>
                                    <td>{{ $val->description ? $val->description : '' }}</td>
                                    <td>
                                        @if($val->image && File::exists(public_path('products/' . $val->image)))
                                            <a href="{{ asset('products/' . $val->image) }}">
                                                <img src="{{ asset('products/' . $val->image) }}" alt="Product Image">
                                            </a>
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('featured.products.edit', $val->id) }}"
                                                class="btn btn-outline-primary w-50 mr-1">
                                                Edit
                                            </a>
                                            <a href="#" class="btn btn-outline-danger w-50 deleteProduct"
                                                data-id="{{ $val->id }}">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $products->links('pagination::bootstrap-4') }}
                </div><!-- table-responsive -->
            </div><!-- card -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
    <script>
        $(document).on('click', '.deleteProduct', function (e) {
            e.preventDefault();

            let id = $(this).data('id');
            let token = $('meta[name="csrf-token"]').attr('content');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This product will be deleted permanently!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: '/products/' + id,
                        type: 'DELETE',
                        data: {
                            _token: token
                        },
                        success: function (res) {
                            Swal.fire(
                                'Deleted!',
                                res.message ?? 'Product deleted successfully',
                                'success'
                            );

                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        },
                    });

                }
            });
        });
    </script>
@endsection
