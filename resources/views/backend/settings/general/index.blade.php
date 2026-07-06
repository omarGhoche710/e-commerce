@extends('backend.master')

@section('title', 'General Settings')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">General Settings</span>
        </nav>

        <div class="sl-pagebody">

            <div class="card pd-20 pd-sm-40 mg-t-50">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-primary mg-b-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Site Name</th>
                                <th>Site Email</th>
                                <th>Site Phone</th>
                                <th>Site Address</th>
                                <th>Site Logo</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->site_name }}</td>
                                    <td>{{ $data->site_email }}</td>
                                    <td>{{ $data->site_phone }}</td>
                                    <td>{{ $data->site_address }}</td>
                                    <td>{!! $data->checkLogo() !!}</td>
                                    <td>
                                        <div class="d-flex ">
                                            <a href="{{ route('general.settings.edit', $data->id) }}"
                                                class="btn btn-outline-primary w-100 mr-1">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                        </tbody>
                    </table>
                </div><!-- table-responsive -->
            </div><!-- card -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection
