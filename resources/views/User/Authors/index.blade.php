@extends('User.Layout.master')

@section('content')
    <div class="container-fluid p-0 bg-dark-subtle">

        <div class="text-center py-4 bg-dark text-light">
            <h4>Our Authors</h4>
            <form action="{{ route('user.author.index') }}" method="GET" class="d-flex m-3 rounded px-0 px-md-5 mx-5 gap-2">
                @csrf
                <input type="search" name="author" id="" class="form-control" placeholder="Search authors.."
                    value="{{ !empty(request()->has('author')) ? request()->get('author') : '' }}">
                <button type="submit" class="btn btn-outline-secondary text-light">Search</button>
            </form>
        </div>
        <div class="min-vh-100 container-fluid pb-2">
            <!-- best selling authors section start -->
            <div class="row row-gap-3 px-2 my-3 mx-sm-3">
                @if (isset($authors))
                    @foreach ($authors as $author)
                        @include('User.Shared.authors.author')
                    @endforeach
                    <div class="d-flex justify-content-center">
                        {{ $authors->links() }}
                    </div>
                @else
                    <div class="d-flex justify-content-center">
                        <p class="mb-0">There is no Author yet.</p>
                    </div>
                @endif
            </div>
            <!-- best selling authors section end -->

        </div>

    </div>
@endsection
