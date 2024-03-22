@extends('User.Layout.master')

@section('title', 'My Profile')

@section('content')
    <div class="container-fluid min-vh-100 bg-profile">
        <div class="d-flex gap-3 flex-column py-3">
            <div class="row flex-column flex-lg-row">
                <div class="col-lg-4 text-center mb-4 mb-lg-0 py-4 pb-lg-0">
                    <img src="{{ $user->getImage() }}" class="profile-img border-3 border-dark" alt="">
                    <h3 class="text-white pt-3">{{ $user->username }}</h3>
                    <p class="text-white-50 opacity-50">{{ $user->email }}</p>
                    <div class="d-flex flex-column mt-4 mt-md-5 gap-3 align-items-center">
                        <a class="text-secondary text-decoration-none" href="{{ route('user.profile.edit') }}">Edit
                            Profile<i class="fa-solid fa-square-pen ms-2"></i></a>
                        <a class="btn btn-danger w-75" href="{{ route('user.logout') }}">Logout</a>
                    </div>
                </div>
                <!-- Recent Books section start  -->
                <div class="col-lg-8 p-0">
                    <div class="d-flex flex-column px-2 px-md-4 mb-4">
                        <a href="{{ route('user.profile.mybooks') }}" class="text-warning mb-3">Recently Purchased<i
                                class="fa-solid fa-angles-right ms-1"></i></a>
                        <div class="d-flex row-gap-2 column-gap-3 align-items-center flex-wrap">
                            @if (count($recentlyPurchased))
                                @foreach ($recentlyPurchased as $book)
                                    @include('User.Shared.books.profile-purchased')
                                @endforeach
                            @else
                                <div class="text-white text-center col my-5">No Books purchased yet.</div>
                            @endif
                        </div>
                    </div>
                    <hr class="text-secondary">
                    <div class="d-flex flex-column px-2 px-md-4">
                        <a href="{{ route('user.wishlist.index') }}" class="text-warning mb-3">My Wishlist<i
                                class="fa-solid fa-angles-right ms-1"></i></a>
                        <div class="d-flex row-gap-2 column-gap-3 align-items-center flex-wrap">
                            @if (count($wishlists))
                                @foreach ($wishlists as $book)
                                    @include('User.Shared.books.profile-wishlist')
                                @endforeach
                            @else
                                <div class="text-white text-center col my-5">No Books added to wishlist yet.</div>
                            @endif
                        </div>
                    </div>

                </div>
                <!-- Recent Books section end  -->
            </div>
            <hr class="text-secondary my-3">
            <div class="row" id="giftCard">
                <livewire:gift-card>
                    <div class="col-md-9">
                        <ul class="nav nav-underline px-5 mb-3" id="myTab" role="tablist">
                            <li class="nav-item me-3" role="presentation">
                                <button class="nav-link text-warning active" id="home-tab" data-bs-toggle="tab"
                                    data-bs-target="#home-tab-pane" type="button" role="tab"
                                    aria-controls="home-tab-pane" aria-selected="true">Order History</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-warning" id="profile-tab" data-bs-toggle="tab"
                                    data-bs-target="#profile-tab-pane" type="button" role="tab"
                                    aria-controls="profile-tab-pane" aria-selected="false">Pending Order</button>
                            </li>
                        </ul>
                        <div class="tab-content d-flex justify-content-center" id="myTabContent" style="overflow-y: scroll;">
                            <div class="tab-pane fade show active text-light " id="home-tab-pane" role="tabpanel"
                                aria-labelledby="home-tab" tabindex="0">
                                <!-- order history -->
                                <table id="completedOrder"
                                    class="table table-striped text-center align-middle rounded overflow-hidden ">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Payment</th>
                                            <th class="text-center">Paid</th>
                                            <th class="text-center">Delivery Option</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- <tr>
                                            <td class="px-4 py-3">1</td>
                                            <td class="px-4 py-3">Book1</td>
                                            <td class="px-4 py-3">1</td>
                                            <td class="px-4 py-3">$100</td>
                                            <td class="px-4 py-3">12.2.2024</td>
                                            <td class="px-4 py-3">Complete</td>
                                            <td class="px-4 py-3"><a href="#" class="btn btn-danger">Check details</a>
                                            </td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane fade text-light" id="profile-tab-pane" role="tabpanel"
                                aria-labelledby="profile-tab" tabindex="0">
                                <table id="pendingOrder"
                                    class="table table-striped text-center align-middle rounded overflow-hidden">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Payment</th>
                                            <th class="text-center">Paid</th>
                                            <th class="text-center">Delivery Option</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
            </div>
        </div>

        <div class="modal fade" id="detailPopup" data-bs-keyboard="false" tabindex="-1" aria-labelledby="detailPopupLabel"
            aria-hidden="true">
            <div class="modal-dialog text-center">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="container-fluid" id="showOrderDetails">
                            {{-- <div class="row align-items-center border-bottom border-2 border-dark border-opacity-25">
                                <div class="col-3 p-0">
                                    <div class="p-md-3">
                                        <img src="../img/book1.jpg" class="img-fluid" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="p-3">
                                        <p class="fw-bold">Network and Cyber Security Book</p>
                                        <small class="text-muted">By: <strong>Aung Zay</strong></small>
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-3">
                                    <div class="p-3">
                                        <small class="text-muted fw-bold">Format:</small>
                                        E-Book, Hardcopy
                                    </div>
                                </div>
                                <div class="col-6 col-md-5">
                                    <div class="p-3">
                                        <small class="text-muted fw-bold">Quantity:</small>
                                        3
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="p-3">
                                        <small class="text-muted fw-bold">Price:</small>
                                        $22.30
                                    </div>
                                </div>
                            </div>
                            <div class="row align-items-center border-bottom border-2 border-dark border-opacity-25">
                                <div class="col-3 p-0">
                                    <div class="p-md-3">
                                        <img src="../img/book1.jpg" class="img-fluid" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="p-3">
                                        <p class="fw-bold">Network and Cyber Security Book</p>
                                        <small class="text-muted">By: <strong>Aung Zay</strong></small>
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-3">
                                    <div class="p-3">
                                        <small class="text-muted fw-bold">Format:</small>
                                        E-Book, Hardcopy
                                    </div>
                                </div>
                                <div class="col-6 col-md-5">
                                    <div class="p-3">
                                        <small class="text-muted fw-bold">Quantity:</small>
                                        3
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="p-3">
                                        <small class="text-muted fw-bold">Price:</small>
                                        $22.30
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#completedOrder").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/order/history',
                    data: {
                        "filter": "completed"
                    },
                    error: function(e) {
                        console.log(e)
                    }
                },
                'columns': [{
                        'data': 'id',
                        'className': 'text-center'
                    },
                    {
                        'data': 'email',
                        'className': 'text-center'
                    },
                    {
                        'data': 'payment',
                        'className': 'text-center'
                    },
                    {
                        'data': 'paid',
                        'className': 'text-center'
                    },
                    {
                        'data': 'delivery_option',
                        'className': 'text-center'
                    },
                    {
                        'data': 'status',
                        'className': 'text-center'
                    },
                    {
                        'data': 'detail',
                        'className': 'text-center'
                    },
                ]
            })

            $("#pendingOrder").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/order/history',
                    data: {
                        "filter": "pending"
                    },
                    error: function(e) {
                        console.log(e)
                    }
                },
                'columns': [{
                        'data': 'id',
                        'className': 'text-center'
                    },
                    {
                        'data': 'email',
                        'className': 'text-center'
                    },
                    {
                        'data': 'payment',
                        'className': 'text-center'
                    },
                    {
                        'data': 'paid',
                        'className': 'text-center'
                    },
                    {
                        'data': 'delivery_option',
                        'className': 'text-center'
                    },
                    {
                        'data': 'status',
                        'className': 'text-center'
                    },
                    {
                        'data': 'detail',
                        'className': 'text-center'
                    },
                ]
            })

            $(document).on("click", "#getOrderDetails", function() {
                let orderID = $(this).attr('order_id');
                $.ajax({
                    url: `/order/${orderID}/details`,
                    type: 'GET',
                    success: function(resp) {
                        let innerHtml = "";
                        for (let key in resp) {
                            if (key.indexOf('book') === 0) {
                                innerHtml += `
                                <div class="row align-items-center border-bottom border-2 border-dark border-opacity-25">
                                    <div class="col-3 p-0">
                                        <div class="p-md-3">
                                            <img src="${resp[key]['image']}" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                    <div class="col-9">
                                        <div class="p-3">
                                            <p class="fw-bold">${resp[key]['name']}</p>
                                            <small class="text-muted">By: <strong>${resp[key]['author']}</strong></small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-3">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Format:</small>
                                            ${resp[key]['format']}
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-5">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Quantity:</small>
                                            ${resp[key]['quantity']}
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Price:</small>
                                            $${resp[key]['price']}
                                        </div>
                                    </div>
                                </div>`;
                                // console.log("this is a book");
                            }
                            if (key.indexOf("gift") === 0) {
                                innerHtml += `
                                <div class="row align-items-center border-bottom border-2 border-dark border-opacity-25">
                                    <div class="col-3 p-0">
                                        <div class="p-md-3">
                                            <img src="${resp[key]['image']}" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                    <div class="col-9">
                                        <div class="p-3">
                                            <p class="fw-bold">${resp[key]['price']}$ gift Card</p>
                                            <small class="text-muted">To: <strong>${resp[key]['to']}</strong></small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Quantity:</small>
                                            ${resp[key]['quantity']}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Price:</small>
                                            $${resp[key]['price']}
                                        </div>
                                    </div>
                                </div>`;
                                // console.log("this is a gift card");
                            }
                        }
                        $("#showOrderDetails").html(innerHtml);
                    },
                    error: function(e) {
                        console.log(e);
                    }
                })
            })
        })
    </script>
@endsection
