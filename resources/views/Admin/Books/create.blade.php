@extends('Admin.Layout.master')

@section('content')
    <div class="container mb-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.book.index') }}" class="btn btn-danger my-3">Back</a>
        </div>
        <div class=" bg-light rounded p-3 shadow">
            <h5 class="fw-bold text-center">Add Book</h5>
            <form action="{{ route('admin.book.store') }}" method="POST" class="d-flex flex-column gap-3 p-2 rounded"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="name">Book's Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            placeholder="Enter the name of the book">
                        @error('name')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="price">Book's Price</label>
                        <input type="text" name="price" id="price" class="form-control"
                            placeholder="Enter the price of the book">
                        @error('price')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="stock">In Stock</label>
                        <input type="text" name="stock" id="stock" class="form-control"
                            placeholder="Enter the stock of the book">
                        @error('stock')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="status">Book Status:</label>
                        <select name="status" id="status" class="form-select">
                            <option value="none">None</option>
                            <option value="best">Best Sellers</option>
                            <option value="upcoming">Books Coming Soon</option>
                            <option value="new">New Books</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="author_id">Book Author:</label>
                        <select name="author_id" id="author_id" class="form-select">
                            @if (!empty($authors))
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <h6 class="fw-bold text-secondary mb-2 author-table-text">Categories: </h6>
                        <div id="author_categories">
                            @if (!empty($first_author))
                                @foreach ($first_author->categories as $category)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="categories[]" type="checkbox"
                                            id="inlineCheckbox{{ $category->id }}" value="{{ $category->id }}">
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
                    <textarea name="description" id="description" class="form-control" placeholder="Enter the description of the book"></textarea>
                    @error('description')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="pages">Total Page</label>
                        <input type="text" name="pages" id="pages" class="form-control"
                            placeholder="Enter the total page of the book">
                        @error('pages')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="language">Suported Language</label>
                        <input type="text" name="language" id="language" class="form-control"
                            placeholder="Enter the supported language of the book">
                        @error('language')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="dimension">Book's Dimension</label>
                        <input type="text" name="dimension" id="dimension" class="form-control"
                            placeholder="Enter the supported dimension of the book">
                        @error('dimension')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="published_at">Published at</label>
                        <input type="datetime-local" name="published_at" id="published_at" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label" for="pdf">Upload PDF File</label>
                        <input type="file" name="pdf" id="pdf" class="form-control">
                        @error('pdf')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label" for="image">Upload Book's Cover Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        @error('image')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6 d-flex align-items-center">
                        <label class="form-label mb-0 me-3" for="promotion">On Promotion</label>
                        <input type="checkbox" name="promotion" id="promotion" class="form-check-inline">
                        @error('discount')
                            <p class="text-danger mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="d-none form-group col-md-6" id="discount-container">
                        <label class="form-label" for="discount">Discount ( % )</label>
                        <input type="text" name="discount" id="discount" class="form-control"
                            placeholder="Enter the discount percentage">
                    </div>
                </div>
                <input type="submit" class="btn btn-primary my-2" value="Add">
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
                    success: function({categories}) {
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
