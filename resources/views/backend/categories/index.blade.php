@extends('backend.master')

@section('title', 'Categories')

@section('style')
    <style>
        .btn-outline-danger {
            color: #dc3545 !important;
            cursor: pointer;
        }

        .btn-outline-danger:hover {
            color: white !important;
        }
    </style>
@endsection

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Categories</span>
        </nav>

        <div class="sl-pagebody">
            <div class="sl-page-title">
                <h5>Categories</h5>
            </div><!-- sl-page-title -->

            <div class="card pd-20 pd-sm-40 mg-t-50">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-primary mg-b-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Order</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $val)
                                <tr>
                                    <td>{{ $val->id }}</td>
                                    <td>{{ $val->name }}</td>
                                    <td>{{ $val->order }}</td>
                                    <td>{!! $val->checkImage() !!}</td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('category.edit', $val->id) }}"
                                                class="btn btn-outline-primary w-50 mr-1">
                                                Edit
                                            </a>
                                            <a href="#" class="btn btn-outline-danger w-50 deleteCate" data-id="{{ $val->id }}">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $data->links('pagination::bootstrap-4') }}
                </div><!-- table-responsive -->
            </div><!-- card -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
    <script>
        $(document).on('click', '.deleteCate', function (e) {
            e.preventDefault();

            let id = $(this).data('id');
            let token = $('meta[name="csrf-token"]').attr('content');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This category will be deleted permanently!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: '/category/' + id,
                        type: 'DELETE',
                        data: {
                            _token: token
                        },
                        success: function (res) {
                            Swal.fire(
                                'Deleted!',
                                res.message ?? 'Category deleted successfully',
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
