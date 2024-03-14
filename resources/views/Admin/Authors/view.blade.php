@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-2 my-md-3">
        <h5 class="text-center py-2 fw-bold mb-2 author-table-head">View, Edit, or Delete Authors</h5>
        <ul class="nav nav-tabs author-table-text fw-bold" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link text-dark opacity-75  {{ $errors->any() || Route::is('admin.author.edit') ? '' : 'active' }}"
                    id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab"
                    aria-controls="home-tab-pane" aria-selected="true">View Authors</button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link text-dark opacity-75 {{ Route::is('admin.author.edit') ? 'bg-primary' : '' }} {{ $errors->any() || Route::is('admin.author.edit') ? 'active' : '' }}"
                    id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab"
                    aria-controls="profile-tab-pane" aria-selected="false">
                    @if (Route::is('admin.author.edit'))
                        {{ 'Edit' }}
                    @else
                        {{ 'Add an' }}
                    @endif
                    Author
                </button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade overflow-x-scroll {{ $errors->any() || Route::is('admin.author.edit') ? '' : 'active show' }}"
                id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                <div>
                    <table id="author" class="table shadow-sm text-center align-middle author-table-text w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Categories</th>
                                <th>Books</th>
                                <th>Books Released</th>
                                <th colspan="2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade author-table-text  {{ $errors->any() || Route::is('admin.author.edit') ? 'active show' : '' }}"
                id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                @if (Route::is('admin.author.edit'))
                    <form action="{{ route('admin.author.update', $author->id) }}" method="POST"
                        class="d-flex flex-column gap-3 p-3 px-md-5 py-md-4 rounded bg-white shadow-sm"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="name" class="fw-bold text-secondary mb-1">Author's name: </label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Enter Author's Name" value="{{ $author->name }}">
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <label for="description" class="fw-bold text-secondary mb-1">Description </label>
                            <textarea type="text" name="description" id="description" class="form-control"
                                placeholder="Enter Author's Description">{{ $author->description }}</textarea>
                            @error('description')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <label for="image" class="fw-bold text-secondary mb-1">Image </label>
                            <input type="file" name="image" id="image" class="form-control">
                            @error('image')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <img class="mt-3" src="{{ $author->getAuthorImage() }}" style="width: 100px;">
                        </div>


                        <div>
                            <h6 class="fw-bold text-secondary mb-2 author-table-text">Categories: </h6>
                            @if (!empty($categories))
                                @foreach ($categories as $category)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="categories[]" type="checkbox"
                                            id="inlineCheckbox{{ $category->id }}" value="{{ $category->id }}"
                                            @foreach ($author->categories->pluck('id') as $id)
                                                    {{ $category->id == $id ? 'checked' : '' }} @endforeach>
                                        <label class="form-check-label"
                                            for="inlineCheckbox{{ $category->id }}">{{ $category->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                            @error('categories')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <small class="d-block mt-3">Can't find it? <a href="#"
                                    class="text-decoration-none fw-bold">Add new category</a></small>
                        </div>
                        <div class="row d-flex align-items-center">
                            <a class="col-md-5 btn btn-danger fw-bold author-table-text shadow-sm"
                                href="{{ route('admin.author.index') }}">Cancel</a>
                            <input type="submit" value="Update Author"
                                class="col-md-5 offset-md-2 btn btn-info fw-bold opacity-75 author-table-text shadow-sm">
                        </div>
                    </form>
                @else
                    <form action="{{ route('admin.author.store') }}" method="POST"
                        class="d-flex flex-column gap-3 p-3 px-md-5 py-md-4 rounded bg-white shadow-sm"
                        enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label for="name" class="fw-bold text-secondary mb-1">Author's name: </label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Enter Author's Name">
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <label for="description" class="fw-bold text-secondary mb-1">Description </label>
                            <textarea type="text" name="description" id="description" class="form-control"
                                placeholder="Enter Author's Description"></textarea>
                            @error('description')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <label for="image" class="fw-bold text-secondary mb-1">Image </label>
                            <input type="file" name="image" id="image" class="form-control">
                            @error('image')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <h6 class="fw-bold text-secondary mb-2 author-table-text">Categories: </h6>
                            @if (!empty($categories))
                                @foreach ($categories as $category)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="categories[]" type="checkbox"
                                            id="inlineCheckbox{{ $category->id }}" value="{{ $category->id }}">
                                        <label class="form-check-label"
                                            for="inlineCheckbox{{ $category->id }}">{{ $category->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                            @error('categories')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                            <small class="d-block mt-3">Can't find it? <a href="{{route('admin.category.create')}}"
                                    class="text-decoration-none fw-bold">Add new category</a></small>
                        </div>
                        <input type="submit" value="Add Author"
                            class="btn btn-info fw-bold opacity-75 author-table-text shadow-sm mt-2">
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script>
        $(document).ready(function() {
            $("#author").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/admin/author',
                    error: function(e) {
                        console.log(e)
                    }
                },
                'columns': [{
                        'data': 'id'
                    },
                    {
                        'data': 'name'
                    },
                    {
                        'data': 'image'
                    },
                    {
                        'data': 'categories'
                    },
                    {
                        'data': 'books'
                    },
                    {
                        'data': 'released'
                    },
                    {
                        'data': 'update'
                    },
                    {
                        'data': 'delete'
                    },
                ]
            })
        })

        document.getElementById('home-tab').addEventListener('click',function() {
            if(document.getElementById('profile-tab').classList.contains('bg-primary')) {
                document.getElementById('profile-tab').classList.remove('bg-primary')
            }
        });

        document.getElementById('profile-tab').addEventListener('click',function() {
            if(!document.getElementById('profile-tab').classList.contains('bg-primary')) {
                document.getElementById('profile-tab').classList.add('bg-primary')
            }
        });
    </script>
@endsection
