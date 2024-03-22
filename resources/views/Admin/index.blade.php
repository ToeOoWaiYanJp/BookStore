@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-4">
        <div class="row row-gap-2">
            <a href="{{route('admin.user.chart')}}" class="col-sm-6 col-md-3 px-2 px-lg-4 text-decoration-none text-dark">
                <div class="h-100 d-flex align-items-center gap-3 bg-primary bg-opacity-75 rounded px-5 py-4 shadow text-decoration-none text-dark">
                    <i class="fa-solid fa-user fs-1 me-1 text-decoration-none text-dark"></i>
                    <div>
                        <h5 class="fw-bold text-decoration-none text-dark">{{ $user_count }}</h5>
                        <span class="text-black-50 fw-bold text-decoration-none text-dark">Users</span>
                    </div>
                </div>
            </a>
            <a href="{{route('admin.review.chart')}}" class="col-sm-6 col-md-3 px-2 px-lg-4 text-decoration-none text-dark">
                <div class="h-100 d-flex align-items-center gap-3 bg-warning bg-opacity-75 rounded px-5 py-4 shadow text-decoration-none text-dark">
                    <i class="fa-solid fa-message fs-1 me-1 text-decoration-none text-dark"></i>
                    <div>
                        <h5 class="fw-bold text-decoration-none text-dark">{{ $review_count }}</h5>
                        <span class="text-black-50 fw-bold text-decoration-none text-dark">Reviews</span>
                    </div>
                </div>
            </a>
            <a href="{{route('admin.books-sold.chart')}}" class="col-sm-6 col-md-3 px-2 px-lg-4 text-decoration-none text-dark">
                <div class="h-100 d-flex align-items-center gap-3 bg-danger bg-opacity-75 rounded px-5 py-4 shadow text-decoration-none text-dark">
                    <i class="fa-solid fa-chart-line fs-1 me-1 text-decoration-none text-dark"></i>
                    <div>
                        <h5 class="fw-bold text-decoration-none text-dark">{{ $books_sold }}</h5>
                        <span class="text-black-50 fw-bold text-decoration-none text-dark">Books sold</span>
                    </div>
                </div>
            </a>
            <a href="{{route('admin.order.chart')}}" class="col-sm-6 col-md-3 px-2 px-lg-4 text-decoration-none text-dark">
                <div class="h-100 d-flex align-items-center gap-3 bg-success bg-opacity-75 rounded px-5 py-4 shadow text-decoration-none text-dark">
                    <i class="fa-solid fa-clipboard-list fs-1 me-1 text-decoration-none text-dark"></i>
                    <div>
                        <h5 class="fw-bold text-decoration-none text-dark">{{ $order_count }}</h5>
                        <span class="text-black-50 fw-bold text-decoration-none text-dark">Orders placed</span>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row row-gap-3">
            <div class="col-xxl-7 px-3 py-3 overflow-x-scroll">
                <div class="d-flex align-items-center justify-content-start gap-2 mx-2 mb-2">
                    <h5 class="fw-bold mb-0">Highest Selling Books</h5>
                </div>
                <table class="admin-table shadow rounded-4 bg-light w-100" style="min-width: 500px;">
                    <thead class="border-bottom border-dark-subtle text-center">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Sold this month</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($highestSoldBooks))
                            @foreach ($highestSoldBooks as $book)
                                <tr class="border-bottom">
                                    <td class="text-center">{{ $book['id'] }}</td>
                                    <td class="text-center"><img src="{{ $book['image'] }}" alt=""
                                            class="table-product-img"></td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column">
                                            <p class="mb-0">{{ $book['name'] }}</p><small class="text-muted">By:
                                                {{ $book['author'] }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $book['total_sold'] }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="col-xxl-5 px-3 py-3 overflow-x-scroll">
                <div class="d-flex align-items-center justify-content-between gap-2 mx-2 mb-2">
                    <h5 class="fw-bold mb-0">Pending orders</h5>
                    <a href="{{ route('admin.order.index') }}" class="btn fw-bold text-secondary">All Orders<i
                            class="fa-solid fa-angles-right align-middle ms-1"></i></a>
                </div>
                <table class="admin-table shadow rounded-4 bg-light w-100 text-center" style="min-width: 400px;">
                    <thead class="border-bottom border-dark-subtle">
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Order_Date</th>
                            <th>Order_Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($pendingOrders))
                            @foreach ($pendingOrders as $order)
                                <tr class="border-bottom">
                                    <td>{{$order->id}}</td>
                                    <td>{{$order->first_name. " " . $order->last_name }}</td>
                                    <td><small>{{$order->created_at->diffForHumans()}}</small></td>
                                    <td class="text-center"><a href="{{route('admin.order.index')}}" class="btn btn-success">View</a></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
