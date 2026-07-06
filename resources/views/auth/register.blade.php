@extends('auth.master')

@section('title', 'Register')
@section('content')
    <div class="d-flex align-items-center justify-content-center bg-sl-primary ht-md-100v">
        <div class="login-wrapper wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white">
            <div class="signin-logo tx-center tx-24 tx-bold tx-inverse"> <span class="tx-info tx-normal">Create New
                    Account</span></div>
            <br>
            <div class="form-group">
                <input type="text" id="name" class="form-control" placeholder="Enter your name">
                <span style="color: red" class="error-text" id="error_name"></span>
            </div><!-- form-group -->
            <div class="form-group">
                <input type="email" id="email" class="form-control" placeholder="Enter your email">
                <span style="color: red" class="error-text" id="error_email"></span>
            </div><!-- form-group -->
            <div class="form-group">
                <input type="password" id="password" class="form-control" placeholder="Enter your password">
                <span style="color: red" class="error-text" id="error_pwd"></span>
            </div>
            <div class="form-group">
                <input type="password" id="password_confirmation" class="form-control" placeholder="Confirm your password">
                <span style="color: red" class="error-text" id="error_Cpwd"></span>
            </div><!-- form-group -->

            <div class="form-group tx-12">By clicking the Sign Up button below, you agreed to our privacy policy and
                terms of use of our website.</div>
            <button type="submit" class="btn btn-info btn-block newAccount">Sign Up</button>

            <div class="mg-t-40 tx-center">Already have an account? <a href="{{ route('login') }}" class="tx-info">Sign
                    In</a></div>
        </div><!-- login-wrapper -->
    </div><!-- d-flex -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {
            $('.btn-block').click(function (e) {
                e.preventDefault();
                $('.error-text').html('');
                let input = {
                    name: $('#name').val(),
                    email: $('#email').val(),
                    password: $('#password').val(),
                    password_confirmation: $('#password_confirmation').val()
                }
                $.ajax({
                    method: 'post',
                    url: '/new-account',
                    data: input,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        if (res.data === 1) {
                            window.location.href = '{{ route('home') }}'
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.name) {
                            $('#error_name').html(errors.name[0]);
                        }

                        if (errors.email) {
                            $('#error_email').html(errors.email[0]);
                        }

                        if (errors.password) {
                            $('#error_pwd').html(errors.password[0]);
                        }

                        if (errors.password_confirmation) {
                            $('#error_Cpwd').html(errors.password_confirmation[0]);
                        }
                    }
                });
            })
        })
    </script>
@endsection
