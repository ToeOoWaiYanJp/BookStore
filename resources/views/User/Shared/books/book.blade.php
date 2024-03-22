<div class="col-6 col-md-3 col-lg-2 px-1 px-md-2">
    <div class="text-center border border-2 bg-white d-flex flex-column home-section-books h-100">
        <div class="position-relative overflow-hidden h-100">
            <img src="{{$book->getBookCover()}}" class="h-100 w-100 object-fit-contain" alt="">
            <div
                class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                <button id="setBookID" book_id="{{$book->id}}" class="btn book-btn border-0" data-bs-toggle="modal" data-bs-target="#chooseModal" {{$book->avaliable() ? '' : 'disabled' }}><i
                        class="fa-solid fa-cart-shopping fs-5"></i></button>
                <a href="{{route('user.book.show',$book->id)}}" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                <button book_id="{{{$book->id}}}" id="addWishList" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></button>
            </div>
        </div>
        <div class="p-2 border-top">
            <h6 class="fw-bold">{{ $book->name }}</h6>
            <p class="mb-0 text-muted">(By: {{$book->author->name}})</p>
            @if ($book->promotion)
                <small class="text-success fw-bold"><del class="text-black-50 me-2">${{$book->price}}</del>${{ $book->price - (($book->discount / 100) * $book->price)   }}</small>
            @else
                <small class="text-success fw-bold">${{ $book->price }}</small>
            @endif
        </div>
    </div>
</div>
