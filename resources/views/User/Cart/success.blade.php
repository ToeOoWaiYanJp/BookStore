@extends('User.Layout.master')

@section('content')
    <div class="row my-5">
        <div class="col-md-6 offset-md-3 my-5">
            <div class="bg-dark text-white p-4 rounded shadow-lg text-center">
                <h1 class="border-bottom border-light d-inline border-2">Thank You For Your Purchase</h1>
                <p class="mt-4">
                    Thank you for purchasing from our website. We hope you like
                    it. Your order will be delivered to you shortly.
                    <strong class="border-bottom">Please login to see your order
                        history<small>(optional).</small></strong> Your order will be delivered to you regardless. If there
                    was any
                    unsatisfactory or issues, please contact us via social link shown belown at the bottom of the page.
                </p>
                <a class="btn btn-outline-light" href="{{ route('user.book.index') }}">Back to Shopping</a>
            </div>
        </div>
    </div>
@endsection
