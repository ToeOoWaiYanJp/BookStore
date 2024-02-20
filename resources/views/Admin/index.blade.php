@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-4">
        <div class="row row-gap-2">
            <div class="col-sm-6 col-md-3 px-2 px-lg-4">
                <div class="h-100 d-flex align-items-center gap-3 bg-primary bg-opacity-75 rounded px-5 py-4 shadow">
                    <i class="fa-solid fa-user fs-1 me-1"></i>
                    <div>
                        <h5 class="fw-bold">2330</h5>
                        <span class="text-black-50 fw-bold">Users</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 px-2 px-lg-4">
                <div class="h-100 d-flex align-items-center gap-3 bg-warning bg-opacity-75 rounded px-5 py-4 shadow">
                    <i class="fa-solid fa-message fs-1 me-1"></i>
                    <div>
                        <h5 class="fw-bold">5.5k</h5>
                        <span class="text-black-50 fw-bold">Reviews</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 px-2 px-lg-4">
                <div class="h-100 d-flex align-items-center gap-3 bg-danger bg-opacity-75 rounded px-5 py-4 shadow">
                    <i class="fa-solid fa-chart-line fs-1 me-1"></i>
                    <div>
                        <h5 class="fw-bold">112.1k</h5>
                        <span class="text-black-50 fw-bold">Books sold</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 px-2 px-lg-4">
                <div class="h-100 d-flex align-items-center gap-3 bg-success bg-opacity-75 rounded px-5 py-4 shadow">
                    <i class="fa-solid fa-clipboard-list fs-1 me-1"></i>
                    <div>
                        <h5 class="fw-bold">32.5k</h5>
                        <span class="text-black-50 fw-bold">Orders placed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row row-gap-3">
            <div class="col-xxl-7 px-3 py-3 overflow-x-scroll">
                <div class="d-flex align-items-center justify-content-between gap-2 mx-2 mb-2">
                    <h5 class="fw-bold mb-0">Highest Selling Books</h5>
                    <a href="#" class="btn fw-bold text-secondary">All Books<i
                            class="fa-solid fa-angles-right align-middle ms-1"></i></a>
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
                        <tr class="border-bottom">
                            <td>1</td>
                            <td><img src="../img/book1.jpg" alt="" class="table-product-img"></td>
                            <td>Percy Jackson: Sea of Monsters</td>
                            <td>376</td>
                        </tr>
                        <tr class="border-bottom">
                            <td>2</td>
                            <td><img src="../img/book1.jpg" alt="" class="table-product-img"></td>
                            <td>MST and its glory</td>
                            <td>3243</td>
                        </tr>
                        <tr class="border-bottom">
                            <td>3</td>
                            <td><img src="../img/book1.jpg" alt="" class="table-product-img"></td>
                            <td>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate nemo laudantium
                                repellendus maiores! Laboriosam, explicabo harum!</td>
                            <td>37444</td>
                        </tr>
                        <tr class="border-bottom">
                            <td>4</td>
                            <td><img src="../img/book1.jpg" alt="" class="table-product-img"></td>
                            <td>King Arthur meets Kyan Sitthar</td>
                            <td>376</td>
                        </tr>
                        <tr class="border-bottom">
                            <td>5</td>
                            <td><img src="../img/book1.jpg" alt="" class="table-product-img"></td>
                            <td>Ninjago: The Thunders of Drakk</td>
                            <td>20000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-xxl-5 px-3 py-3 overflow-x-scroll">
                <div class="d-flex align-items-center justify-content-between gap-2 mx-2 mb-2">
                    <h5 class="fw-bold mb-0">Pending orders</h5>
                    <a href="#" class="btn fw-bold text-secondary">All Orders<i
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
                        <tr class="border-bottom">
                            <td>1</td>
                            <td>Jack Wilder</td>
                            <td><small>12-2-2023</small></td>
                            <td class="text-center"><a href="#" class="btn btn-success">View</a></td>
                        </tr>
                        <tr class="border-bottom">
                            <td>2</td>
                            <td>Zack</td>
                            <td><small>12-2-2023</small></td>
                            <td class="text-center"><a href="#" class="btn btn-success">View</a></td>
                        </tr>
                        <tr class="border-bottom">
                            <td>3</td>
                            <td>Toe Oo</td>
                            <td><small>12-2-2023</small></td>
                            <td class="text-center"><a href="#" class="btn btn-success">View</a></td>
                        </tr>
                        <tr class="border-bottom">
                            <td>4</td>
                            <td>Aung Zay</td>
                            <td><small>12-2-2023</small></td>
                            <td class="text-center"><a href="#" class="btn btn-success">View</a></td>
                        </tr>
                        <tr class="border-bottom">
                            <td>5</td>
                            <td>Thu Lin Shan</td>
                            <td><small>12-2-2023</small></td>
                            <td class="text-center"><a href="#" class="btn btn-success">View</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
