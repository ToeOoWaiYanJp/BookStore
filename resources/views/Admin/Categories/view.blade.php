@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-2 my-md-3">
        <h5 class="text-center py-2 fw-bold mb-2 author-table-head">
            View, Edit, or Delete Categories</h5>
        <ul class="nav nav-tabs author-table-text fw-bold" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link text-dark opacity-75 {{ $errors->any() || Route::is('admin.category.edit') ? '' : 'active' }}"
                    id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab"
                    aria-controls="home-tab-pane" aria-selected="true">View Categories</button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link text-dark opacity-75 {{ Route::is('admin.category.edit') ? 'bg-primary' : '' }} {{ $errors->any() || Route::is('admin.category.edit') ? 'active' : '' }}"
                    id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab"
                    aria-controls="profile-tab-pane" aria-selected="false">
                    {{ Route::is('admin.category.edit') ? 'Edit' : 'Add a' }}
                    Category
                </button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show overflow-x-scroll {{ $errors->any() || Route::is('admin.category.edit') ? '' : 'active show' }} "
                id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                <div>
                    <table id="categories" class="table shadow-sm text-center align-middle author-table-text w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th colspan="2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade author-table-text {{ $errors->any() || Route::is('admin.category.edit') ? 'active show' : '' }}"
                id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                @if (Route::is('admin.category.edit'))
                    <form action="{{ route('admin.category.update', $category->id) }}" method="POST"
                        class="d-flex flex-column gap-3 p-3 px-md-5 py-md-4 rounded bg-white shadow-sm"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="name" class="fw-bold text-secondary mb-1">Category's name: </label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Enter Category's Name" value={{ $category->name }}>
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="row d-flex align-items-center">
                            <a class="col-md-5 btn btn-danger fw-bold author-table-text shadow-sm"
                                href="{{ route('admin.category.index') }}">Cancel</a>
                            <input type="submit" value="Update Category"
                                class="col-md-5 offset-md-2 btn btn-info fw-bold opacity-75 author-table-text shadow-sm">
                        </div>
                    </form>
                @else
                    <form action="{{ route('admin.category.store') }}" method="POST"
                        class="d-flex flex-column gap-3 p-3 px-md-5 py-md-4 rounded bg-white shadow-sm"
                        enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label for="name" class="fw-bold text-secondary mb-1">Category's name: </label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Enter Category's Name">
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <input type="submit" value="Add Category"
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
            $("#categories").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/admin/category',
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
                        'data': 'update'
                    },
                    {
                        'data': 'delete'
                    }
                ]
            })
        })

        document.getElementById('home-tab').addEventListener('click', function() {
            if (document.getElementById('profile-tab').classList.contains('bg-primary')) {
                document.getElementById('profile-tab').classList.remove('bg-primary')
            }
        });

        document.getElementById('profile-tab').addEventListener('click', function() {
            if (!document.getElementById('profile-tab').classList.contains('bg-primary')) {
                document.getElementById('profile-tab').classList.add('bg-primary')
            }
        });
    </script>
@endsection
