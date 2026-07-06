@extends('backend.master')

@section('title', 'Admin Profile')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Edit Profile</span>
        </nav>

        <div class="sl-pagebody">
            <div class="card pd-20 pd-sm-40">
                <div class="form-layout">
                    <div class="row mg-b-25">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Name: <span class="tx-danger">*</span></label>
                                <input class="form-control" type="text" name="name" value="{{ Auth::user()->name }}"
                                    placeholder="Enter name">
                                <span style="color: red" class="error-text" id="error_name"></span>
                            </div>
                        </div><!-- col-4 -->
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Email: <span class="tx-danger">*</span></label>
                                <input class="form-control" type="text" name="email" value="{{ Auth::user()->email }}"
                                    placeholder="Enter email address">
                                <span style="color: red" class="error-text" id="error_email"></span>
                            </div>
                        </div><!-- col-4 -->
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Password: <span class="tx-danger">*</span></label>
                                <input class="form-control" type="password" name="password" value="{{ Auth::user()->password }}"
                                    placeholder="Enter password">
                                <span style="color: red" class="error-text" id="error_pwd"></span>
                            </div>
                        </div><!-- col-4 -->
                    </div><!-- row -->

                    <div class="form-layout-footer">
                        <button class="btn btn-info mg-r-5 btnSave" data-admin-id="{{ Auth::user()->id }}">Save</button>
                    </div><!-- form-layout-footer -->
                </div><!-- form-layout -->
            </div><!-- card -->
        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
        <script type="module" src="{{ asset('backend/js/profile.js') }}"></script>
@endsection
