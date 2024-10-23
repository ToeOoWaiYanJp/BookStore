@extends('User.Layout.master')

@section('content')
    <div class="container-fluid p-0 bg-secondary-subtle">

        <div class="modal fade" id="chooseModal" tabindex="-1" aria-labelledby="chooseModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-center">
                    <div class="modal-body pb-1 pt-3 fw-bold">
                        <input type="hidden" value="" name="book" id="book_id">
                        <p class="mt-4">Choose the format that you would like to purchase..</p>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="inlineRadio1" value="1e_1h"
                                checked>
                            <label class="form-check-label" for="inlineRadio1">EBook + Hard Copy</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="inlineRadio2" value="1e">
                            <label class="form-check-label" for="inlineRadio2">Ebook</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="inlineRadio3" value="1h">
                            <label class="form-check-label" for="inlineRadio3">Hard Copy</label>
                        </div>
                        <div class="modal-footer d-flex justify-content-center">
                            <button id="addCart" type="submit" class="btn btn-warning px-4 py-1 fw-bold">Choose
                                Format</button>
                            <button id="closeChooseModal" type="button" class="btn btn-danger px-4 py-1"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid my-5">
            <div class="row gap-4 gap-md-0 mb-5 justify-content-center">
                <div class="col-md-5 col-xl-3 text-center">
                    <img src="{{$book->getBookCover()}}" class="details-img" alt="">
                    <div class="mt-4">
                        <a href="{{route('user.book.show.pdf',$book->id)}}" target="_blank" class="btn btn-outline-primary fw-bold rounded-pill">View PDF</a>
                    </div>
                </div>

                <div class="col-md-7 col-lg-6">
                    <div class="d-flex flex-column p-3 gap-2 rounded">
                        <h2 class="fw-bolder">{{ $book->name }}</h2>
                        <h5>By <a href="{{ route('user.author.show', $book->author->id) }}"
                                class="text-dark fw-bold">{{ $book->author->name }}</a></h5>
                        <div class="mt-2 mb-4 d-flex align-items-center gap-1">
                            {!! $book->getBookRating() !!}
                            <small class="ms-1 ps-2 border-start border-secondary-subtle text-muted"><strong>{{$book->reviews->count()}}</strong>
                                Reviews</small>
                        </div>
                        <div class="d-flex flex-column flex-sm-row gap-0 gap-sm-3">
                            <input id="format" name="formatBook" value="1e_1h" type="hidden">
                            <div id="selectFormat1"
                                class="text-decoration-none text-dark align-self-start mb-4 p-4 border border-2 rounded border-secondary bg-primary bg-opacity-25" style="cursor: pointer;">
                                Format : <strong>EBook+Hard Copy</strong>
                                <div class="mt-2">Price: <span class="fw-bold">${{number_format($book->getBookPrice(), 2, '.','')}}</span></div>
                            </div>
                            <div id="selectFormat2"
                                class="text-decoration-none text-dark align-self-start mb-4 p-4 border border-2 rounded border-dark-subtle bg-dark-subtle opacity-75" style="cursor: pointer;">
                                Format : <strong>EBook</strong>
                                <div class="mt-2">Price: <span class="fw-bold">${{number_format($book->getBookPrice() - ($book->getBookPrice() * 0.1), 2, '.','')}}</span></div>
                            </div>
                            <div id="selectFormat3"
                                class="text-decoration-none text-dark align-self-start mb-4 p-4 border border-2 rounded border-dark-subtle bg-dark-subtle opacity-75" style="cursor: pointer;">
                                Format : <strong>Hard Copy</strong>
                                <div class="mt-2">Price: <span class="fw-bold">${{number_format($book->getBookPrice() - ($book->getBookPrice() * 0.1), 2, '.','')}}</span></div>
                            </div>
                        </div>
                        <div class="d-flex fw-bold gap-3 flex-wrap">
                            @foreach ($book->categories->pluck('name') as $name)
                                <small class="rounded-pill bg-warning px-3 py-2 shadow-sm text-nowrap">{{ $name }}</small>
                            @endforeach
                            <!-- <small class="rounded-pill bg-success px-3 py-2 shadow-sm"><i class="fa-solid fa-check"></i>Available</small> -->
                        </div>
                        <div class="d-flex">
                            @if ($book->avaliable())
                                <p class="text-primary fw-bold px-3 py-2 mb-0"><i class="fa-solid fa-check"></i>Available
                                </p>
                            @else
                                <p class="text-danger fw-bold px-3 py-2 mb-0">x Unavailable</p>
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            @if ($book->avaliable())
                                <input book_id="{{$book->id}}" id="addCart1" type="submit" class="btn btn-success" value="Add to Cart">
                            @endif
                            <button book_id="{{{$book->id}}}" id="addWishList" type="submit" class="btn btn-warning shadow-sm opacity-75">Add To Wishlist</button>
                            <a href="{{route('user.book.index')}}" class="btn btn-outline-dark">Back to Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <h3 class="fw-bolder text-center">Overview</h3>
            <p class="my-1 text-muted text-center px-3">
                {{ $book->description }}
            </p>
            <div class="row justify-content-center">
                <div class="col-md-8 text-center py-4">
                    <h4 class="fw-bold">Book Details</h4>
                    <div>
                        <div class="d-flex gap-2">
                            <span class="text-secondary w-50 text-end">Language:</span>
                            <span class="w-50 text-start">{{$book->language}}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="text-secondary w-50 text-end">Pages:</span>
                            <span class="w-50 text-start">{{$book->pages}}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="text-secondary w-50 text-end">Dimensions:</span>
                            <span class="w-50 text-start">{{$book->dimension}}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="text-secondary w-50 text-end">Published Date:</span>
                            <span class="w-50 text-start">{{$book->published_at}}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="text-secondary w-50 text-end">Stock:</span>
                            <span class="w-50 text-start">{{$book->stock}}</span>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <livewire:reviews book="{{ $book->id }}">
        </div>
        <!-- recently reviewed section start -->
        <div class="container-lg p-0 mb-5">
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold m-0">More From {{ $book->author->name }}</h4>
                @if ($book->author->books->where('id', '!=', $book->id)->count() > 6)
                    <a href="#" class="btn btn-warning fw-bold opacity-75 shadow-sm rounded-0">View all</a>
                @endif
            </div>
            <div class="row row-gap-2 mx-0 mx-md-5">
                @foreach ($book->author->books->where('id', '!=', $book->id)->sortByDesc('created_at')->take(6) as $book)
                    @if (!empty($book->published_at))
                        @include('User.Shared.books.book')
                    @else
                        @include('User.Shared.books.upcoming')
                    @endif
                @endforeach
            </div>
        </div>
        <!-- recently reviewed section end -->
    </div>
@endsection

@section('script')
    <script>
        function starFunction(star) {
            for (let i = 1; i <= 5; i++) {
                if (i <= star) {
                    document.getElementById(`star${i}_icon`).style.color = "#ffd500";
                } else {
                    document.getElementById(`star${i}_icon`).style.color = "black";
                }
            }
        }
    </script>
@endsection
