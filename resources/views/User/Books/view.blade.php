@extends('User.Layout.master')

@section('content')
    <div class="container-fluid p-0 bg-secondary-subtle">

        <div class="container-lg my-5">
            <div class="row gap-4 gap-md-0 mb-5">
                <div class="col-md-5 text-center">
                    <img src="{{ $book->getBookCover() }}" class="details-img" alt="">
                </div>

                <div class="col-md-7">
                    <div class="d-flex flex-column p-3 gap-2 rounded">
                        <h2 class="fw-bolder">{{ $book->name }}</h2>
                        <h5>By <a href="author_details.php" class="text-dark fw-bold">{{ $book->author->name }}</a></h5>
                        <div class="mt-2 mb-4 d-flex align-items-center gap-1">
                            <i class="fa-solid fa-star fs-5" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star fs-5" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star fs-5" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star fs-5" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star fs-5"></i>
                            <small class="ms-1 ps-2 border-start border-secondary-subtle text-muted"><strong>37</strong>
                                Reviews</small>
                        </div>
                        <div class="d-flex fw-bold gap-3">
                            @foreach ($book->categories->pluck('name') as $name)
                                <small class="rounded-pill bg-warning px-3 py-2 shadow-sm">{{ $name }}</small>
                            @endforeach
                            @if ($book->stock > 0)
                                <small class="rounded-pill bg-info px-3 py-2 shadow-sm"><i
                                        class="fa-solid fa-check"></i>Available</small>
                            @else
                                <small class="rounded-pill bg-danger px-3 py-2 shadow-sm"><i
                                        class="fa-solid fa-exclamation me-1"></i>Out Of Stock</small>
                            @endif
                            <!-- <small class="rounded-pill bg-success px-3 py-2 shadow-sm"><i class="fa-solid fa-check"></i>Available</small> -->
                        </div>
                        <br>
                        <h3 class="fw-bolder">Overview</h3>
                        <p class="my-1 text-muted">
                            {{ $book->description }}
                        </p>

                        @if ($book->promotion)
                            <p class="fs-4 fw-bold"><del
                                    class="text-black-50 me-2">${{ $book->price }}</del>${{ $book->price - ($book->discount / 100) * $book->price }}
                            </p>
                        @else
                            <p class="fs-4 fw-bold">{{ $book->price }}</p>
                        @endif
                        <div class="d-flex gap-2 my-2">
                            <form action="">
                                <input type="submit" class="btn btn-success" value="Add to Cart">
                            </form>
                            <a href="../Pages/shop.php" class="btn btn-outline-dark">Back to Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
            <h5 class="mb-4" id="reviewsection">People's opinions on this book: </h5>
            <div class="row my-2">
                <div class="col-md-8">
                    <div class="row mb-5 mb-md-0">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border border-dark-subtle rounded bg-light">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="../img/bg_test.jpg" class="review-profile" alt="">
                                    <div>
                                        <span class="fw-bold">Aung Zay</span><br>
                                        <small>1hr ago</small>
                                        <div>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <small>
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit qui explicabo nulla sit,
                                    deleniti alias incidunt dolorum ipsum voluptatem deserunt quis vitae exercitationem non
                                    saepe iusto excepturi similique! Id, voluptatibus.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border border-dark-subtle rounded bg-light">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="../img/bg_test.jpg" class="review-profile" alt="">
                                    <div>
                                        <span class="fw-bold">Aung Zay</span><br>
                                        <small>10min ago</small>
                                        <div>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <small>
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit qui explicabo nulla sit,
                                    deleniti alias incidunt dolorum ipsum voluptatem deserunt quis vitae exercitationem non
                                    saepe iusto excepturi similique! Id, voluptatibus.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border border-dark-subtle rounded bg-light">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="../img/bg_test.jpg" class="review-profile" alt="">
                                    <div>
                                        <span class="fw-bold">Aung Zay</span><br>
                                        <small>1/24/2024</small>
                                        <div>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <small>
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit qui explicabo nulla sit,
                                    deleniti alias incidunt dolorum ipsum voluptatem deserunt quis vitae exercitationem non
                                    saepe iusto excepturi similique! Id, voluptatibus.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border border-dark-subtle rounded bg-light">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="../img/bg_test.jpg" class="review-profile" alt="">
                                    <div>
                                        <span class="fw-bold">Aung Zay</span><br>
                                        <small>1/24/2024</small>
                                        <div>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <small>
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit qui explicabo nulla sit,
                                    deleniti alias incidunt dolorum ipsum voluptatem deserunt quis vitae exercitationem non
                                    saepe iusto excepturi similique! Id, voluptatibus.
                                </small>
                            </div>
                        </div>
                        <div class="text-end">
                            <a href="#" class="btn btn-outline-primary">Show all reviews</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <form action="" class="d-flex flex-column gap-3 border p-3 rounded shadow bg-light">
                        <p class="fw-bold text-muted">Share your opinion:</p>
                        <div class="d-flex gap-2" style="cursor: default;">
                            <div class="position-relative px-1">
                                <input type="radio" name="rating" class="invisible" id="star1" value="1"
                                    onclick="starFunction(1)">
                                <label for="star1" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star1_icon"></i></label>
                            </div>
                            <div class="position-relative px-1">
                                <input type="radio" name="rating" class="invisible" id="star2" value="2"
                                    onclick="starFunction(2)">
                                <label for="star2" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star2_icon"></i></label>
                            </div>
                            <div class="position-relative px-1">
                                <input type="radio" name="rating" class="invisible" id="star3" value="3"
                                    onclick="starFunction(3)">
                                <label for="star3" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star3_icon"></i></label>
                            </div>
                            <div class="position-relative px-1">
                                <input type="radio" name="rating" class="invisible" id="star4" value="4"
                                    onclick="starFunction(4)">
                                <label for="star4" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star4_icon"></i></label>
                            </div>
                            <div class="position-relative px-1">
                                <input type="radio" name="rating" class="invisible" id="star5" value="5"
                                    onclick="starFunction(5)">
                                <label for="star5" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star5_icon"></i></label>
                            </div>
                        </div>
                        <textarea class="form-control bg-secondary-subtle" name="" id="" cols="30" rows="5"
                            placeholder="Your review.."></textarea>
                        <input type="submit" class="btn btn-primary mt-4" value="Post Review">
                    </form>
                </div>
            </div>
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
                    @if(!empty($book->published_at))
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