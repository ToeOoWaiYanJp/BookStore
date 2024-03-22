@extends('User.Layout.master')

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6 offset-md-3 border border-dark-subtle rounded-4 bg-dark-subtle p-4 shadow-lg my-5 position-relative">
                <a href={{route('user.logout')}} class="position-absolute top-0 end-0 text-danger text-decoration-none fw-bold p-4">Logout</a>
                <h1 class="d-flex justify-content-center align-items-center text-decoration-underline mb-0"><img
                        src="{{ asset('img/book.png') }}" class="me-2" style="height: 35px;">Verify Email</h1>
                <p class="mb-0 mt-3">Please verify your email to know that it is you who is trying to login.This is to
                    prevent false login with other email. Please Click the button below to verify.</p>
                <div class="d-flex justify-content-center my-3">
                    <a id="verifyEmail" href="javascript:void(0)" class="btn btn-primary">Send Email Verification Code</a>
                </div>
                <p>If this isn't you who created the account, no further action is required.</p>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#verifyEmail").click(function() {
                console.log("test");
                $.ajax({
                    url: '/verify-email/generate',
                    type: 'get',
                    success: function(resp) {
                        console.log(resp);
                    },
                    error: function(e) {
                        console.log(e);
                    }
                })
            })
        })
    </script>
@endsection
