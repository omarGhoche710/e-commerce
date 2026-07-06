@extends('backend.master')

@section('title', 'Users')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Users</span>
        </nav>

        <div class="sl-pagebody">
            <div class="sl-page-title">
                <h5>Users</h5>
            </div><!-- sl-page-title -->

            <div class="card pd-20 pd-sm-40 mg-t-50">
                @if ($users->count() == 0)
                    <div class="alert alert-info text-center">
                        No users found.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-primary mg-b-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $val)
                                    <tr>
                                        <td>{{ $val->id }}</td>
                                        <td>{{ $val->name }}</td>
                                        <td>{{ $val->email }}</td>
                                        <td>{{ $val->created_at->diffForHumans() }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="#" class="btn btn-outline-danger w-100 deleteUser"
                                                    data-id="{{ $val->id }}">
                                                    Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $users->links('pagination::bootstrap-4') }}
                    </div><!-- table-responsive -->
                @endif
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
