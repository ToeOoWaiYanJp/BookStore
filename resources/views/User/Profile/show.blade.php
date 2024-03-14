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
                        <a class="text-secondary text-decoration-none"
                            href="{{ route('user.profile.edit', auth()->id()) }}">Edit Profile<i
                                class="fa-solid fa-square-pen ms-2"></i></a>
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
                        <a href="wishlist.php" class="text-warning mb-3">My Wishlist<i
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
            <ul class="nav nav-underline px-5 mb-3" id="myTab" role="tablist">
                <li class="nav-item me-3" role="presentation">
                    <button class="nav-link text-warning active" id="home-tab" data-bs-toggle="tab"
                        data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane"
                        aria-selected="true">Order History</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-warning" id="profile-tab" data-bs-toggle="tab"
                        data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane"
                        aria-selected="false">Pending Order</button>
                </li>
            </ul>
            <div class="tab-content d-flex justify-content-center" id="myTabContent">
                <div class="tab-pane fade show active text-light" id="home-tab-pane" role="tabpanel"
                    aria-labelledby="home-tab" tabindex="0">Order History</div>
                <div class="tab-pane fade text-light" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab"
                    tabindex="0">Pending Order</div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // $(document).ready(function() {
        //     $(document).on("click", "#downloadPDF", function() {
        //         let book = $(this).attr("book");
        //         $.ajax({
        //             type: "GET",
        //             url: `http://localhost:8000/book/${book}/pdfDownload`,
        //             success: function(resp) {
        //             },
        //             error: function(e) {

        //             }
        //         })
        //     })
        // })
    </script>
@endsection
