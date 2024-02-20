@extends('Admin.Layout.master')

@section('content')
    <div class="container">
        <div class="mt-4 d-flex justify-content-end">
            <a href="{{ route('admin.book.create') }}" class="btn btn-success">Add New Book</a>
        </div>
        <!-- order search section start -->
            {{-- <div class="my-3">
                <ul class="nav nav-underline px-3 mb-3" id="myTab" role="tablist">
                    <li class="nav-item me-2" role="presentation">
                        <button class="nav-link text-primary active" id="home-tab" data-bs-toggle="tab"
                            data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane"
                            aria-selected="true">Search by:</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary" id="profile-tab" data-bs-toggle="tab"
                            data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane"
                            aria-selected="false">Filter by:</button>
                    </li>
                </ul>
                <div class="tab-content my-4" id="myTabContent">
                    <div class="tab-pane fade show active text-light" id="home-tab-pane" role="tabpanel"
                        aria-labelledby="home-tab" tabindex="0">
                        <form class="d-flex gap-2 m-2">
                            <input type="search" class="form-control" id="dt-search-0" aria-controls="book" placeholder="Book ID, Book Name">
                            <input type="submit" value="Search" class="btn btn-outline-secondary">
                        </form>
                    </div>
                    <div class="tab-pane fade text-light" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab"
                        tabindex="0">
                        <form action="" class="d-flex flex-column gap-2 m-3">
                            <select name="" id="" class="form-select">
                                <option value="">Status</option>
                                <option value="">Pending</option>
                                <option value="">Delivered</option>
                                <option value="">Paid</option>
                                <option value="">Cancelled</option>
                            </select>
                            <input type="date" name="" id="" class="form-control">
                            <input type="submit" value="Filter" class="btn btn-outline-primary mt-3">
                        </form>
                    </div>
                </div>
            </div> --}}

        <!-- order search section end -->

        <div class="py-3 overflow-x-scroll">
            <table id="book" class="admin-table w-100 text-center bg-light rounded shadow-sm" style="min-width: 700px;">
                <thead class="border-bottom border-dark-subtle">
                    <tr>
                        <th>Book ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Stock</th>
                        <th>Issued Date</th>
                        <th>Update Status</th>
                        <th>Delete Book</th>
                    </tr>
                </thead>
                <tbody>
                  
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#book").DataTable({
                'severSide' : true,
                'processing' : true,
                'ajax' : {
                    url: '/admin/book',
                    error: function(e) {
                        console.log(e)
                    }
                },
                'columns' : [
                    {'data' : 'id'},
                    {'data' : 'image'},
                    {'data' : 'name'},
                    {'data' : 'price'},
                    {'data' : 'status'},
                    {'data' : 'stock'},
                    {'data' : 'published_at'},
                    {'data' : 'update'},
                    {'data' : 'delete'},
                ]
            })
        })
    </script>
@endsection

{{-- <tr class="border-bottom border-black-50">
    <th>1121</th>
    <th><img src="../img/book1.jpg" width="100px" height="120px"></th>
    <th>AungZay</th>
    <th>$2222</th>
    <th>Pending</th>
    <th>30</th>
    <th>12.12.23</th>
    <th><a href="#" class="text-primary">Update</a></th>
    <th><a href="#" class="text-danger">Delete</a></th>
</tr>
<tr class="border-bottom border-black-50">
    <th>4342</th>
    <th><img src="../img/book1.jpg" width="100px" height="120px"></th>
    <th>Htet Naing</th>
    <th>$3399</th>
    <th>Delivered</th>
    <th>50</th>
    <th>12.12.23</th>
    <th><a href="#" class="text-primary">Update</a></th>
    <th><a href="#" class="text-danger">Delete</a></th>
</tr>
<tr class="border-bottom border-black-50">
    <th>67544</th>
    <th><img src="../img/book1.jpg" width="100px" height="120px"></th>
    <th>Thu Lin Shan</th>
    <th>$5500</th>
    <th>Paid</th>
    <th>50</th>
    <th>12.12.23</th>
    <th><a href="#" class="text-primary">Update</a></th>
    <th><a href="#" class="text-danger">Delete</a></th>
</tr>
<tr class="border-bottom border-black-50">
    <th>67544</th>
    <th><img src="../img/book1.jpg" width="100px" height="120px"></th>
    <th>Thu Lin Shan</th>
    <th>$5500</th>
    <th>Cancelled</th>
    <th>40</th>
    <th>12.12.23</th>
    <th><a href="#" class="text-primary">Update</a></th>
    <th><a href="#" class="text-danger">Delete</a></th>
</tr> --}}