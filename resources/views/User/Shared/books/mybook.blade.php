<div class="container bg-light rounded mybooks-card shadow-sm border">
    <div class="row">
        <div class="col-6">
            <a href="{{ route('user.book.show', $book->id) }}" class="mybooks-link rounded-start position-relative">
                <img src="{{ $book->getBookCover() }}" class="book-img rounded-start h-100" alt="">
                <span class="mybooks-details-span">View Details</span>
            </a>
        </div>
        <div class="col-6 d-flex flex-column justify-content-center pt-2">
            <h5 class="fw-bold">{{ $book->name }}</h5>
            <p class="mb-0 text-muted">(By: {{$book->author->name}})</p>
            <p>Category:
                @foreach ($book->categories()->pluck('name') as $name)
                    {{ $name }},
                @endforeach
            </p>
            @if (strpos($book->pivot->format, '1e') !== false)
                <a href="{{route('user.book.download.pdf',$book->id)}}" class="btn btn-warning opacity-75 fw-bold mt-3">Download<i
                        class="fa-solid fa-download ms-2"></i></a>
            @endif
            <a href="{{ route('user.book.show', $book->id) }}#reviewsection"
                class="btn btn-outline-secondary fw-bold mt-2 mb-3">Review</a>
        </div>
    </div>
</div>
