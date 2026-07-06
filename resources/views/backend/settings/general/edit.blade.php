@extends('backend.master')

@section('title', 'Edit General Settings')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="breadcrumb-item" href="{{ route('general.settings') }}">General Settings</a>
            <span class="breadcrumb-item active">Edit General Settings</span>
        </nav>

        <div class="sl-pagebody">

            <div class="row row-sm mg-t-20">

                <div class="col-xl-12">
                    <div class="card pd-20 pd-sm-40 form-layout form-layout-4">
                        <div class="row">
                            <label class="col-sm-4 form-control-label">Site Name: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="text" class="form-control" id="name" placeholder="Enter site name"
                                    value="{{ $data->site_name }}">
                            </div>
                        </div><!-- row -->
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Site Email: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="text" class="form-control" id="email" placeholder="Enter site email"
                                    value="{{ $data->site_email }}">
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Site Phone: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="text" class="form-control" id="phone" placeholder="Enter site phone"
                                    value="{{ $data->site_phone }}">
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Site Address: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="text" class="form-control" id="address" placeholder="Enter site address"
                                    value="{{ $data->site_address }}">
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Site Logo:</label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="file" id="logo" class="form-control">
                            </div>
                        </div>
                        <div class="form-layout-footer mg-t-30">
                            <button class="btn btn-info mg-r-5 updateGeneralSettings" data-id="{{ $data->id }}">Save</button>
                        </div><!-- form-layout-footer -->
                    </div><!-- card -->
                </div><!-- col-6 -->
            </div><!-- card -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
    <script type="module" src="{{ asset('backend/js/generalSettings.js') }}"></script>
@endsection
