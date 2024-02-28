<div class="d-flex bg-light shadow-sm p-2 p-sm-3 gap-2 rounded w-100">
    <img src="{{ $book->getBookCover() }}" class="wishlist-img border border-dark-subtle" alt="">
    <div class="d-flex flex-column justify-content-around w-100">
        <h6 class="fw-bold">{{ $book->name }}</h6>
        <small class="text-muted mb-2">$
            @if ($book->promotion)
                {{ $book->price - ($book->discount / 100) * $book->price }}
            @else
                {{ $book->price }}
            @endif
        </small>
        @if ($book->avaliable())
            <small class="text-success fw-bold mb-2">In Stock</small>
        @else
            <small class="text-danger fw-bold mb-2">Out of Stock</small>
        @endif
        <div class="d-flex">
            @if ($book->avaliable())
                <div class="w-50 pe-1">
                    <a href="#" class="btn btn-primary opacity-75 shadow-sm w-100"><i
                            class="fa-solid fa-cart-plus" aria-hidden="true"></i></a>
                </div>
            @endif
            <div class="w-50 ps-1">
                <a href="#" class="btn btn-danger shadow-sm w-100"><i class="fa-solid fa-trash"
                        aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</div>
