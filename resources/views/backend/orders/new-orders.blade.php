@extends('backend.master')

@section('title', 'Products')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">New Orders</span>
        </nav>

        <div class="sl-pagebody">
            <div class="sl-page-title">
                <h5>New Orders</h5>
            </div><!-- sl-page-title -->

            <div class="card pd-20 pd-sm-40 mg-t-50" >
                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-danger" id="deleteAllOrders" data-type="new" style="cursor: pointer;">
                        Delete All New Orders
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-primary mg-b-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Payment Method</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $val)
                                <tr>
                                    <td>{{ $val->id }}</td>
                                    <td>{{ $val->first_name }}</td>
                                    <td>{{ $val->last_name }}</td>
                                    <td>{{ $val->email }}</td>
                                    <td>{{ $val->phone }}</td>
                                    <td>{{ $val->payment_method }}</td>
                                    <td>{{ $val->amount() }}</td>
                                    <td>{{ $val->status }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="#" class="btn btn-outline-danger w-100 deleteOrder"
                                                data-id="{{ $val->id }}">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $orders->links('pagination::bootstrap-4') }}
                </div><!-- table-responsive -->
            </div><!-- card -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection


@section('js')
    <script type="module" src="{{ asset('backend/js/orders.js') }}"></script>
@endsection
