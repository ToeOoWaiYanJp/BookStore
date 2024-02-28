@extends('User.Layout.master')

@section('content')

    <body>
        <div class="container-fluid p-0 bg-secondary-subtle">
            <div class="container-lg py-4 min-vh-100">
                <h4 class="text-center fw-bold align-middle"><i class="fas fa-bookmark"></i> My Wishlist <i
                        class="fa-solid fa-bookmark"></i></h4>

                <!-- wishlist large view section start -->
                <table id="wishlist" class="table mt-4 text-center align-middle d-none d-md-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Book Cover</th>
                            <th>Book Title</th>
                            <th>Stock</th>
                            <th>Add to Cart</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- <tr>
                            <td>01</td>
                            <td><img src="../img/book1.jpg" alt="" class="wishlist-img border border-dark-subtle"></td>
                            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Culpa, aliquam amet</td>
                            <td class="text-success fw-bold">In Stock</td>
                            <td><a href="#" class="btn btn-info opacity-75 fw-bold shadow-sm">Add <i
                                        class="fa fa-cart-plus"></i></a></td>
                            <td><a href="#" class="btn btn-outline-danger opacity-75 fw-bold">Remove</a></td>
                        </tr> --}}

                    </tbody>
                </table>
                <!-- wishlist large view section end -->

                <!-- wishlist phone view section start -->
                <div class="d-flex mt-3 d-md-none flex-column row-gap-2 row-gap-sm-3 align-items-center px-md-0">

                    @if (isset($books))
                        @foreach ($books as $book)
                            @include('User.Shared.wishlist.phone-view')
                        @endforeach
                    @endif

                </div>
                <div class="d-flex justify-content-center mb-3">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
    </body>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            let datatable = $('#wishlist').DataTable({
                severSide: true,
                processing: true,
                ajax: {
                    url: '/wishlist',
                    error: function(e) {
                        console.log(e)
                    }
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'image'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'stock'
                    },
                    {
                        data: 'addToCart'
                    },
                    {
                        data: 'removeFromWishlist'
                    }
                ],
                rowCallback: function(row, data) {
                    var rowId = "row_" + data.id; // Assuming data.id is unique for each row

                    $(row).addClass(rowId);
                },
            })
        })
    </script>
@endsection
