@extends('backend.master')

@section('title', 'Edit Featured Product')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="breadcrumb-item" href="">Featured Products</a>
            <span class="breadcrumb-item active">Edit Product</span>
        </nav>

        <div class="sl-pagebody">

            <div class="row row-sm mg-t-20">

                <div class="col-xl-12">
                    <div class="card pd-20 pd-sm-40 form-layout form-layout-4">
                        <div class="row">
                            <label class="col-sm-4 form-control-label">Product Category: <span
                                    class="tx-danger">*</span></label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <select class="form-control" id="category_id">
                                    <option value="">Select a category</option>
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}" @if ($c->id == $product->category_id) selected @endif>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div><!-- row -->
                        <br>
                        <div class="row">
                            <label class="col-sm-4 form-control-label">Product Name: <span
                                    class="tx-danger">*</span></label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="text" class="form-control" id="name" placeholder="Enter product name"
                                    value="{{ $product->name }}">
                            </div>
                        </div><!-- row -->
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Old Price: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="number" class="form-control" id="old_price" placeholder="Enter old price"
                                    value="{{ $product->old_price }}">
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">New Price: <span class="tx-danger">*</span></label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="number" class="form-control" id="new_price" placeholder="Enter new price"
                                    value="{{ $product->new_price }}">
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Description: </label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <textarea rows="2" class="form-control" id="description"
                                    placeholder="Enter description">{{ $product->description }}</textarea>
                            </div>
                        </div>
                        <div class="row mg-t-20">
                            <label class="col-sm-4 form-control-label">Product Image:</label>
                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                <input type="file" id="image" class="form-control">
                            </div>
                        </div>
                        <div class="form-layout-footer mg-t-30">
                            <button class="btn btn-info mg-r-5 updateProduct">Save</button>
                        </div><!-- form-layout-footer -->
                    </div><!-- card -->
                </div><!-- col-6 -->
            </div><!-- card -->

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {

            $('.updateProduct').click(function (e) {
                e.preventDefault();

                let name = $('#name').val();
                let category_id = $('#category_id').val();
                let old_price = $('#old_price').val();
                let new_price = $('#new_price').val();
                let description = $('#description').val();


                if (category_id === '') {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Please Select A Category',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                } else if (name === '') {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Plz Enter Product Name',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                } else if (new_price <= 0) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Product New Price Should Be Positive Number',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                } else {
                    var data_form = new FormData();
                    data_form.append('name', name);
                    data_form.append('category_id', category_id);
                    data_form.append('new_price', new_price);
                    data_form.append('_method', 'PUT');

                    if (old_price > 0) {
                        data_form.append('old_price', old_price);
                    }

                    if (description !== '') {
                        data_form.append('description', description);
                    }

                    if ($('#image')[0].files.length > 0) {
                        let file = $('#image')[0].files[0];
                        data_form.append('image', file);
                    }

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    let id = {{ $product->id }};
                    $.ajax({
                        url: '/products/' + id,
                        type: 'post',
                        data: data_form,
                        contentType: false,
                        processData: false,
                        success: function (output) {
                            if (output.status) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: output.msg,
                                    icon: 'success',
                                    confirmButtonText: 'Ok'
                                }).then(function (e) {
                                    if (e.isConfirmed) {
                                        window.location.reload();
                                    }
                                });
                            }
                        },
                        error: function (xhr) {
                            console.log(xhr.responseText);
                        }
                    });

                }
            });
        });

    </script>
@endsection
