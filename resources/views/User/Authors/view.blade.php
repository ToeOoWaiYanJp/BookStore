@extends('User.Layout.master')

@section('content')
    <div class="container-fluid p-0 bg-secondary-subtle">
        <!-- Modal Pop-up start -->
        <!-- Add to Cart Success Modal -->
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-center">
                    <div class="modal-body pb-1 pt-3 fw-bold">
                        <h1 id="successModalLabel"><i
                                class="fa-solid fa-check border border-3 border-dark bg-warning rounded-circle p-3"></i>
                        </h1>
                        <p class="mt-4">Product Has Been Added to Cart!</p>
                    </div>
                    <div class="modal-footer mx-auto">
                        <button type="button" class="btn btn-warning px-4 py-1 fw-bold opacity-75"
                            data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Add to Cart Failed Modal -->
        <div class="modal fade" id="failedModal" tabindex="-1" aria-labelledby="failedModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-center">
                    <div class="modal-body pb-1 pt-3 fw-bold">
                        <h1 id="failedModalLabel"><i
                                class="fa-solid fa-xmark border border-3 border-dark bg-warning rounded-circle py-3 px-4"></i>
                        </h1>
                        <p class="mt-4">Product is already in the Cart!</p>
                    </div>
                    <div class="modal-footer mx-auto">
                        <button type="button" class="btn btn-warning px-4 py-1 fw-bold opacity-75"
                            data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Pop-up end -->

        <div class="container-fluid px-3 my-3">
            <div class="row align-items-center">
                <div class="col-md-3 px-5 mb-4 p-md-3">
                    <img src="{{ $author->getAuthorImage() }}" alt=""
                        class="w-100 rounded-circle author-detail-img border border-3 shadow-sm border-secondary">
                </div>
                <div class="col-md-9 p-0 ps-md-2 pe-md-4 text-center text-md-start">
                    <div class="ps-md-2">
                        <h4 class="fw-bold pb-1">{{ $author->name }}</h4>
                        @foreach ($author->categories->pluck('name') as $name)
                            <a href="#" class="text-decoration-none">
                                <small class="text-light bg-secondary py-1 px-2 rounded-pill">{{ $name }}</small>
                            </a>
                        @endforeach
                        <p class="text-muted mt-4">{{ $author->description }}</p>
                    </div>
                    <hr class="text-secondary my-4">
                    <div class="row mx-auto">
                        <div class="col-4 p-1">
                            <div
                                class="bg-warning bg-opacity-75 p-3 shadow-sm rounded author-details-head text-black-50 fw-bold h-100 d-flex flex-column justify-content-center">
                                <span class="fs-3 d-block text-dark">{{ count($author->books) }}</span> Books Out
                            </div>
                        </div>
                        <div class="col-4 p-1">
                            <div
                                class="bg-warning bg-opacity-75 p-3 shadow-sm rounded author-details-head text-black-50 fw-bold h-100 d-flex flex-column justify-content-center">
                                <span class="fs-3 d-block text-dark">{{ count($author->categories) }}</span> Categories
                            </div>
                        </div>
                        <div class="col-4 p-1">
                            <div
                                class="bg-warning bg-opacity-75 p-3 shadow-sm rounded author-details-head text-black-50 fw-bold h-100 d-flex flex-column justify-content-center">
                                <span class="fs-3 d-block text-dark">{{ empty($totalBooksSold) ? "0" : $totalBooksSold }}</span> Total Books Sold
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="text-secondary my-4 d-block d-md-none">
            <div class="container-fluid p-0 my-3 my-md-0">
                <ul class="nav nav-underline col-gap-3 row-gap-1 d-flex justify-content-center justify-content-md-start"
                    id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-dark author-details-text py-1 py-md-2" id="allbooks-tab"
                            data-bs-toggle="tab" data-bs-target="#allbooks-tab-pane" type="button" role="tab"
                            aria-controls="allbooks-tab-pane" aria-selected="true">Recent Books</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark author-details-text py-1 py-md-2" id="upcoming-tab"
                            data-bs-toggle="tab" data-bs-target="#upcoming-tab-pane" type="button" role="tab"
                            aria-controls="disabled-tab-pane" aria-selected="false">Upcoming Books</button>
                    </li>
                </ul>
                <div class="tab-content mt-4" id="myTabContent">

                    <div class="tab-pane fade show active" id="allbooks-tab-pane" role="tabpanel"
                        aria-labelledby="allbooks-tab" tabindex="0">
                        <!-- best sellers author section start -->
                        <div class="mb-3 mb-md-4 px-2">
                            <h5 class="fw-bold m-0 author-details-head text-muted">Best Sellers by Author: </h5>
                        </div>
                        <div class="row row-gap-2 mx-0 mx-md-3">
                            {{-- <div class="d-flex justify-content-center">
                                <p class="mb-0 text-danger">Not Yet Added</p>
                            </div> --}}
                            @if (count($bestSellers))
                                @foreach ($bestSellers as $book)
                                    @include('User.Shared.books.book')
                                @endforeach
                            @else
                                <div class="d-flex justify-content-center">
                                    <p class="mb-0">There is currently no book.</p>
                                </div>
                            @endif
                        </div>
                        <!-- best sellers author section end -->
                        <hr class="text-secondary my-4">
                        <!-- Highest Reviewed author section start -->
                        <div class="mb-3 mb-md-4 px-2">
                            <h5 class="fw-bold m-0 author-details-head text-muted">Highest Reviewed by Fans: </h5>
                        </div>
                        <div class="row row-gap-2 mx-0 mx-md-3">
                            @if (count($author->books->whereNotNull('published_at')))
                                @foreach ($author->books->whereNotNull('published_at')->sortByDesc(function ($book) {
                return count($book->reviews);
            })->take(6) as $book)
                                    @include('User.Shared.books.book')
                                @endforeach
                            @else
                                <div class="d-flex justify-content-center">
                                    <p class="mb-0">There is currently no book.</p>
                                </div>
                            @endif
                        </div>
                        <!-- Highest Reviewed author section end -->
                    </div>

                    <!-- Coming soon author section start -->
                    <div class="tab-pane fade" id="upcoming-tab-pane" role="tabpanel" aria-labelledby="upcoming-tab"
                        tabindex="0">
                        <div class="mb-3 mb-md-4 px-2">
                            <h5 class="fw-bold m-0 author-details-head text-muted">Upcoming Books by Author: </h5>
                        </div>
                        <div class="row row-gap-2 mx-0 mx-md-3">
                            @if (count($author->books->whereNull('published_at')))
                                @foreach ($author->books->whereNull('published_at')->take(6) as $book)
                                    @include('User.Shared.books.upcoming')
                                @endforeach
                            @else
                                <div class="d-flex justify-content-center">
                                    <p class="mb-0">There is currently no book.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- coming soon author section end -->
                </div>
            </div>
        </div>
    </div>
@endsection
