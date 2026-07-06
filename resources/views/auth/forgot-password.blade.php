@extends('auth.master')

@section('title', 'Forgot Passowrd')
@section('content')
    <div class="d-flex align-items-center justify-content-center bg-sl-primary ht-100v">

        <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white">
            <div class="signin-logo tx-center tx-24 tx-bold tx-inverse">starlight <span
                    class="tx-info tx-normal">admin</span></div>
            <div class="tx-center mg-b-60">Professional Admin Template Design</div>
            <div class="form-group">
                <input type="text" id="email" class="form-control" placeholder="Enter your Email">
            </div><!-- form-group --><br><br>
            <button type="submit" class="btn btn-info btn-block loginBtn">Sign In</button>
        </div><!-- login-wrapper -->

    </div><!-- d-flex -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {

            $('.loginBtn').click(function (e) {

                e.preventDefault();
                let email = $('#email').val();

                if (email === "") {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Plz Enter Ur Email',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                } else {

                    $.ajax({
                        method: 'post',
                        url: '/user/reset-password',
                        data: {
                            email: email,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            if (response.data === 0) {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Wrong Email',
                                    icon: 'error',
                                    confirmButtonText: 'Ok'
                                });
                            } else {
                                Swal.fire({
                                    title: 'Success!',
                                    text: 'Reset Password Link Sent To Your Email',
                                    icon: 'success',
                                    confirmButtonText: 'Ok'
                                });
                            }
                        }
                    });
                }
            });
        });
    </script>
@endsection
