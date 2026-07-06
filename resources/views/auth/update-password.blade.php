@extends('auth.master')

@section('title', 'Update Password')
@section('content')
    <div class="d-flex align-items-center justify-content-center bg-sl-primary ht-100v">

        <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white">
            <div class="signin-logo tx-center tx-24 tx-bold tx-inverse">starlight <span
                    class="tx-info tx-normal">admin</span></div>
            <div class="tx-center mg-b-60">Professional Admin Template Design</div>
            <div class="form-group">
                <input type="password" id="password" class="form-control" placeholder="Enter new password">
                <span style="color: red" class="error-text" id="error_pwd"></span>
            </div><!-- form-group -->
            <div class="form-group">
                <input type="password" id="password_confirmation" class="form-control" placeholder="Confirm your passowrd">
                <span style="color: red" class="error-text" id="error_Cpwd"></span>
            </div><!-- form-group -->
            <button type="submit" class="btn btn-info btn-block updatePasswordBtn">Update Password</button>
        </div><!-- login-wrapper -->

    </div><!-- d-flex -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {

            $('.updatePasswordBtn').on('click', function (e) {

                e.preventDefault();
                $('.error-text').html('');
                let input = {
                    password: $('#password').val(),
                    password_confirmation: $('#password_confirmation').val(),
                    id: Number('{{ $id }}')
                }
                $.ajax({
                    method: 'post',
                    url: '/user/updated-password',
                    data: input,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.data === 1) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Password Updated Successfully',
                                icon: 'success',
                                confirmButtonText: 'Ok'
                            });

                            setTimeout(function () {
                                window.location.href = '/login';
                            }, 2000);
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.password) {
                            $('#error_pwd').html(errors.password[0]);
                        }

                        if (errors.password_confirmation) {
                            $('#error_Cpwd').html(errors.password_confirmation[0]);
                        }
                    }
                });
            });
        });
    </script>
@endsection
