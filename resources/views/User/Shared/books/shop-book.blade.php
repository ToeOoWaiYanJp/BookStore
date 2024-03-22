<div class="card shadow-sm product-card">
    <div class="row h-100">
        <div class="col-5 p-0">
            <img src="{{ $book->getBookCover() }}" alt="" class="product-img">
        </div>
        <div class="col-7 d-flex align-items-center">
            <div class="card-body mt-4 p-1 text-center">
                <div class="d-flex flex-column gap-2 text-center mb-2">
                    <h6 class="card-title fw-bold">{{ $book->name }}</h6>
                    <p class="mb-0 text-muted">(By: {{$book->author->name}})</p>
                    <small>Price -
                        @if ($book->promotion)
                            <strong class="text-success fw-bold"><del
                                    class="text-black-50 me-2">${{ $book->price }}</del>${{ number_format((float)$book->price - ($book->discount / 100) * $book->price, 2, '.', '') }}</strong>
                        @else
                            <strong class="text-success">${{ $book->price }}</strong>
                        @endif
                    </small>
                    <div class="d-flex gap-1 justify-content-center">
                        @foreach ($book->categories->pluck('name')->take(2) as $name)
                            <small
                                class="text-muted bg-warning rounded-pill py-1 px-2 fw-bold">{{ $name }}</small>
                        @endforeach
                    </div>
                </div>
                @if (!$book->avaliable())
                    <small href="#" class="text-danger fw-bold">Out of Stock</small>
                @endif
                <div class="d-flex gap-2 justify-content-around pt-2 mt-2 border-top border-secondary-subtle">
                    <button id="setBookID" book_id="{{$book->id}}" data-bs-toggle="modal" data-bs-target="#chooseModal" class="btn border-0 p-1" {{$book->avaliable() ? '' : 'disabled' }}><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                    <a href="{{route('user.book.show',$book->id)}}" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                    <button book_id="{{{$book->id}}}" id="addWishList" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
