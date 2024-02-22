@extends('Admin.Layout.master')

@section('content')
    <div class="container mb-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.book.index') }}" class="btn btn-danger my-3">Back</a>
        </div>
        <div class=" bg-light rounded p-3 shadow">
            <h5 class="fw-bold text-center">Edit Book</h5>
            <form action="{{ route('admin.book.update', $book->id) }}" method="POST"
                class="d-flex flex-column gap-3 p-2 rounded" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="name">Book's Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            placeholder="Enter the name of the book" value="{{ $book->name }}">
                        @error('name')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="price">Book's Price</label>
                        <input type="text" name="price" id="price" class="form-control"
                            placeholder="Enter the price of the book" value="{{ $book->price }}">
                        @error('price')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="stock">In Stock</label>
                        <input type="text" name="stock" id="stock" class="form-control"
                            placeholder="Enter the stock of the book" value="{{ $book->stock }}">
                        @error('stock')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="status">Book Status:</label>
                        <select name="status" id="status" class="form-select">
                            <option value="none" {{ $book->status === 'none' ? 'selected' : '' }}>None</option>
                            <option value="best" {{ $book->status === 'best' ? 'selected' : '' }}>Best Sellers</option>
                            <option value="upcoming" {{ $book->status === 'upcoming' ? 'selected' : '' }}>Books Coming Soon
                            </option>
                            <option value="new" {{ $book->status === 'new' ? 'selected' : '' }}>New Books</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="author_id">Book Author:</label>
                        <select name="author_id" id="author_id" class="form-select">
                            @if (!empty($authors))
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}"
                                        {{ $author->id === $book->author_id ? 'selected' : '' }}>{{ $author->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <h6 class="fw-bold text-secondary mb-2 author-table-text">Categories: </h6>
                        <div id="author_categories">
                            @if (!empty($categories))
                                @foreach ($categories as $category)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="categories[]" type="checkbox"
                                            id="inlineCheckbox{{ $category->id }}" value="{{ $category->id }}"
                                            @foreach ($book->categories->pluck('id') as $id)
                                                {{ $category->id === $id ? 'checked' : '' }} @endforeach>
                                        <label class="form-check-label"
                                            for="inlineCheckbox{{ $category->id }}">{{ $category->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        @error('categories')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <small class="d-block mt-3">Can't find it? <a href="{{route('admin.category.create')}}"
                                class="text-decoration-none fw-bold">Add new category</a></small>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description">Book's Description</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Enter the description of the book">{{ $book->description }}</textarea>
                    @error('description')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="pages">Total Page</label>
                        <input type="text" name="pages" id="pages" class="form-control"
                            placeholder="Enter the total page of the book" value="{{ $book->pages }}">
                        @error('pages')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="language">Suported Language</label>
                        <input type="text" name="language" id="language" class="form-control"
                            placeholder="Enter the supported language of the book" value="{{ $book->language }}">
                        @error('language')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="dimension">Book's Dimension</label>
                        <input type="text" name="dimension" id="dimension" class="form-control"
                            placeholder="Enter the supported dimension of the book"
                            value="{{ $book->dimension ?? $book->dimension }}">
                        @error('dimension')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="published_at">Published at</label>
                        <input type="datetime-local" name="published_at" id="published_at" class="form-control"
                            {{ $book->published_at ? 'disabled' : '' }}>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label class="form-label" for="pdf">Upload PDF File</label>
                                <input type="file" name="pdf" id="pdf" class="form-control">
                                <a class="text-primary" href={{ route('admin.book.pdf', $book->id) }}
                                    target="_blank">View Book
                                    PDF</a>
                                @error('pdf')
                                    <p class="text-danger mb-0">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-md-4 d-flex align-items-center">
                                <label class="form-label mb-0 me-3" for="promotion">On Promotion</label>
                                <input type="checkbox" name="promotion" id="promotion" class="form-check-inline"
                                    {{ $book->promotion ? 'checked' : '' }}>
                                @error('discount')
                                    <p class="text-danger mb-0">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-md-8 {{ $book->promotion ? '' : 'd-none' }}"
                                id="discount-container">
                                <label class="form-label" for="discount">Discount ( % )</label>
                                <input type="text" name="discount" id="discount" class="form-control"
                                    placeholder="Enter the discount percentage"
                                    value="{{ $book->discount ?? $book->discount }}"
                                    {{ $book->promotion ? '' : 'disabled' }}>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-4">
                        <label class="form-label" for="image">Upload Book's Cover Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        @error('image')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <img src="{{ $book->getBookCover() }}" class="col-md-2 d-flex justify-content-center p-4">
                </div>


                <input type="submit" class="btn btn-primary my-2" value="Update">
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.getElementById('promotion').addEventListener('change', function() {
            const container = document.getElementById('discount-container');
            const discount = document.getElementById('discount');
            if (container.classList.contains('d-none')) {
                container.classList.remove('d-none');
                discount.removeAttribute('disabled');
            } else {
                container.classList.add('d-none');
                discount.disabled = true;
            }
        })


        $(document).ready(function() {
            $("#author_id").on("change", function(e) {
                $.ajax({
                    type: 'GET',
                    url: 'http://localhost:8000/admin/book/getCategories',
                    data: {
                        id: e.target.value
                    },
                    success: function({
                        categories
                    }) {
                        let innerHtml = "";
                        for (const category of categories) {
                            innerHtml += `
                            <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="categories[]" type="checkbox"
                                            id="inlineCheckbox${category['id']}" value="${category['id']}">
                                        <label class="form-check-label"
                                            for="inlineCheckbox${category['id']}">${category['name']}</label>
                                    </div>
                            `;
                        }
                        $("#author_categories").html(innerHtml);
                    },
                    error: function(error) {
                        console.log(error)
                    }
                })
            })
        })
    </script>
@endsection
