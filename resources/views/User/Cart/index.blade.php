@extends('User.Layout.master')

@section('content')
    <div class="container min-vh-100 my-4">
        <div class="d-flex flex-column text-center position-relative min-vh-100">
            <div class="border-bottom border-dark py-3 fw-bold d-none d-md-flex justify-content-md-around">
                <div>Product</div>
                <div>Name</div>
                <div>Price</div>
                <div>Quantity</div>
                <div>Total</div>
                <div>Delete</div>
            </div>

            @if (!empty($cart))
                @foreach ($cart as $item => $value)
                    @if (strpos($item, 'book_') === 0)
                        <div class="row p-3 align-items-center border-bottom">
                            <div class="col-6 col-md-2">
                                <img src="{{ asset('storage/' . $value['image']) }}" class="cart-img my-3 shadow"
                                    alt="">
                            </div>
                            <div class="col-6 col-md-2">
                                <small class="fw-bold">{{ $value['name'] }}</small><br>
                                <small class="text-muted">( {{ $value['format'] }} )</small>
                            </div>
                            <div class="col-3 col-md-2"><small class="d-block text-muted">unit
                                    price:</small><small>${{ $value['price'] }}</small>
                            </div>
                            <div class="col-3 col-md-2"><input item="{{ $item }}" id="quantity" type="number"
                                    class="form-control text-center mx-auto" min=1 value="{{ $value['quantity'] }}"
                                    style="width: 70px;"
                                    {{ $value['format'] === 'EBook' || $value['format'] === 'EBook + Hard Copy' ? 'disabled' : '' }}>
                            </div>
                            <div class="col-3 col-md-2"><small class="d-block text-muted">total:</small><small
                                    id="{{ $item }}_total">${{ $value['price'] * $value['quantity'] }}</small></div>
                            <div class="col-3 col-md-2"><a
                                    href="{{ route('user.cart.item.destroy') }}?item={{ urlencode($item) }}"><i
                                        class="fa-solid fa-xmark fs-3" style="color: #ff0000;"></i></a></div>
                        </div>
                    @elseif (strpos($item, 'gift_card') === 0)
                        <div class="row p-3 align-items-center border-bottom">
                            <div class="col-6 col-md-2">
                                <img src="{{ asset($value['image']) }}" class="cart-img my-3 shadow" alt="">
                            </div>
                            <div class="col-6 col-md-2">
                                <small class="fw-bold">{{ $value['name'] }}</small><br>
                                <small class="text-muted">( To: {{ $value['to'] }} )</small>
                            </div>
                            <div class="col-3 col-md-2"><small class="d-block text-muted">unit
                                    price:</small><small>${{ $value['price'] / $value['quantity'] }}</small>
                            </div>
                            <div class="col-3 col-md-2"><input type="number" class="form-control text-center mx-auto" min=1
                                    max=1 value=1 style="width: 70px;" disabled></div>
                            <div class="col-3 col-md-2"><small
                                    class="d-block text-muted">total:</small><small>${{ $value['price'] }}</small></div>
                            <div class="col-3 col-md-2"><a
                                    href="{{ route('user.cart.item.destroy') }}?item={{ urlencode($item) }}"><i
                                        class="fa-solid fa-xmark fs-3" style="color: #ff0000;"></i></a></div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="row p-3 align-items-center border-bottom position-absolute top-50 start-50" style="transform: translate(-50%,-50%)">
                    <div>No items added to cart yet.</div>
                </div>
            @endif

        </div>
        @if (!empty($cart))
            <div class="row my-5">
                <div class="col-md-8">
                    <div class="d-flex flex-column flex-sm-row gap-2 mb-5">
                        <a href="{{ route('user.cart.destroy') }}" class="btn btn-danger rounded-pill">Clear Cart</a>
                        <a href="{{ route('user.book.index') }}" class="btn btn-outline-secondary rounded-pill">Back to
                            Shopping</a>
                    </div>
                </div>
                <div class="col-md-4 border px-3 py-4 bg-white shadow-sm">
                    <h3 class="text-center mb-4">Cart Total</h3>
                    <div class="d-flex justify-content-between">
                        <p>Subtotal: </p>

                        <p id="subTotal" val='{{ $subTotal }}'>${{ $subTotal }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p>Tax fee: </p>
                        <p>0.00</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p>Total: </p>
                        <p id="total" val='{{ $subTotal }}'>${{ $subTotal }}</p>
                    </div>
                    <a href="{{ route('user.cart.checkout.detail') }}"><i class="btn btn-primary w-100 mt-3">Proceed to
                            Checkout</i></a>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on("change", "#quantity", function() {
                let item = $(this).attr('item');
                let val = $(this).val();
                let total = $("#total").attr('val');
                $.ajax({
                    type: 'POST',
                    url: "/cart/update-quantity",
                    data: {
                        item: item,
                        quantity: val,
                        total: total
                    },
                    success: function(resp) {
                        $(`#${resp['item']}_total`).html(`$${resp['item_total_price']}`);
                        $("#subTotal").html(`$${resp['total']}`);
                        $("#total").html(`$${resp['total']}`);
                        $("#subTotal").attr('val', resp['total']);
                        $("#total").attr('val', resp['total']);
                    },
                    error: function() {
                        console.log("no");
                    }
                })
            })
        })
    </script>
@endsection
