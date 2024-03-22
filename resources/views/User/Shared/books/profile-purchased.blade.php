<div class="owned-card rounded bg-dark">
    <div class="d-flex flex-md-column align-items-center text-start text-md-center gap-2 position-relative">
        <div class="owned-img-div">
            <img src="{{ $book->getBookCover() }}" class="book-img rounded-top" alt="">
        </div>
        <div class="d-flex flex-column justify-content-center pb-md-3">
            <h6 class="text-white-50">{{ $book->name }}</h6>
            <p class="mb-0 text-muted">(By: {{$book->author->name}})</p>
            <div>
                @foreach ($book->categories()->pluck('name')->take(2) as $name)
                    <small class="rounded-pill bg-black text-secondary px-2">{{ $name }}</small>
                @endforeach
            </div>
            @if (strpos($book->pivot->format, '1e') !== false)
                <a id="downloadPDF" book="{{$book->id}}" href="{{route('user.book.download.pdf',$book->id)}}"
                    class="btn btn-dark border border-2 border-secondary border-opacity-25 mt-2 me-2 position-absolute top-0 end-0"><i
                        class="fa-solid fa-download"></i></a>
            @endif
        </div>
    </div>
</div>
