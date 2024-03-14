@extends('User.Layout.master')

@section('content')
    <div class="min-vh-100 container-fluid-lg p-0">
        <h3 class="mt-3 text-center">My Books</h3>
        <div class="container-fluid">
            <div class="d-flex column-gap-3 row-gap-4 p-0 p-md-4 mb-3 flex-wrap">
                @if (!empty($books))
                    @foreach ($books as $book)
                        @include('User.Shared.books.mybook')
                    @endforeach
                @endif
            </div>
        </div>
        <div class="d-flex justify-content-center mb-3">
            @if (!empty($books))
                {{ $books->links() }}
            @endif
        </div>
    </div>
@endsection
