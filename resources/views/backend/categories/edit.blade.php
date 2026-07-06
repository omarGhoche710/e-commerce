@extends('backend.master')

@section('title', 'Edit Category')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Edit Category</span>
        </nav>

        <div class="sl-pagebody">

            <div class="row row-sm mg-t-20">
                <div class="col-xl-12">
                    <div class="card pd-20 pd-sm-40 form-layout form-layout-4">
                        <div class="row">
                            <label class="col-sm-4 form-control-label">Category Name: <span
                                    class="tx-danger">*</span></label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="text" id="name" value="{{ $category->name }}" class="form-control"
                                    placeholder="Enter category name">
                            </div>
                        </div><!-- row -->
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Category Order: <span
                                    class="tx-danger">*</span></label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="number" id="order" value="{{ $category->order }}" class="form-control"
                                    placeholder="Enter category order">
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Category Image: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="file" id="image" class="form-control">
                            </div>
                        </div>
                        <div class="form-layout-footer mg-t-30">
                            <button class="btn btn-info mg-r-5" id="updateCate">Save</button>
                        </div><!-- form-layout-footer -->
                    </div><!-- card -->
                </div><!-- col-6 -->
            </div><!-- row -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {

            $('#updateCate').click(function (e) {
                e.preventDefault();
                let id = {{ $category->id }};
                let name = $('#name').val();
                let order = $('#order').val();

                if (name.length === 0) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Plz Enter Category Name',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    })
                } else {
                    data_form = new FormData();

                    data_form.append('name', name);
                    data_form.append('_method', 'PUT');

                    if (order !== '') {
                        data_form.append('order', order);
                    }

                    if ($('#image')[0].files.length > 0) {
                        let file = $('#image')[0].files[0];
                        data_form.append('image', file);
                    }

                    $.ajax({
                        method: 'post',
                        url: '/category/' + id,
                        data: data_form,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            if (response.data === 1) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: 'Category Updated Successfully',
                                    icon: 'success',
                                    confirmButtonText: 'Ok'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload();
                                        // Just If the user click on Ok
                                    }
                                });
                            } else if (response.data === 0) {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Category Already Exists',
                                    icon: 'error',
                                    confirmButtonText: 'Ok'
                                })
                            }
                        }
                    });
                }
            });
        });
    </script>
@endsection
