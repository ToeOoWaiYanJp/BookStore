@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-4">
        <div class="row row-gap-3 justify-content-center">
            <div class="col-12 px-2 px-lg-5">
                <div class="rounded bg-secondary bg-opacity-25 shadow p-2 overflow-x-scroll">
                    <h5 class="ms-3 py-1">Admin Table</h5>
                    <table id="subadmin" class="admin-table w-100 bg-light rounded" style="min-width: 500px">
                        <thead class="border-bottom border-dark border-opacity-25">
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>User Name</th>
                                <th>Role</th>
                                <th>Last Active</th>
                                <th colspan="2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            @if (empty($editing))
                <div class="col-md-7">
                    <div class=" bg-light rounded p-3 shadow">
                        <h5 class="fw-bold text-center">Add Admin</h5>
                        <form action="{{ route('admin.subadmin.store') }}" method="POST"
                            class="d-flex flex-column gap-3 p-2 rounded">
                            @csrf
                            <input type="text" name="username" class="form-control" placeholder="Username">
                            @error('username')
                                <p class="text-danger mb-0">{{ $message }}</p>
                            @enderror
                            <input type="text" name="email" class="form-control" placeholder="Email">
                            @error('email')
                                <p class="text-danger mb-0">{{ $message }}</p>
                            @enderror
                            <select name="role" class="form-select">
                                <option value="view">View Access Admin</option>
                                <option value="edit">Edit Access Admin</option>
                                <option value="full">Full Access Admin</option>
                            </select>
                            <input type="text" name="password" class="form-control" placeholder="Enter password">
                            @error('password')
                                <p class="text-danger mb-0">{{ $message }}</p>
                            @enderror
                            <input type="text" name="password_confirmation" class="form-control"
                                placeholder="Confirm password">
                            <input type="submit" class="btn btn-primary my-2" value="Add">
                        </form>
                    </div>
                </div>
            @else
                <div class="col-md-7">
                    <div class=" bg-light rounded p-3 shadow">
                        <h5 class="fw-bold text-center">Add Admin</h5>
                        <form action="{{ route('admin.subadmin.edit-subadmin.update',$admin->id) }}" method="POST"
                            class="d-flex flex-column gap-3 p-2 rounded">
                            @csrf
                            <input type="text" name="username" value="{{ $admin->username }}" class="form-control"
                                placeholder="Username">
                            @error('username')
                                <p class="text-danger mb-0">{{ $message }}</p>
                            @enderror
                            <input type="text" name="email" value="{{ $admin->email }}" class="form-control"
                                placeholder="Email" disabled>
                            <select name="role" class="form-select">
                                <option value="view" {{ $admin->role === 'view' ? 'selected' : '' }}>View Access Admin
                                </option>
                                <option value="edit" {{ $admin->role === 'edit' ? 'selected' : '' }}>Edit Access Admin
                                </option>
                                <option value="full" {{ $admin->role === 'full' ? 'selected' : '' }}>Full Access Admin
                                </option>
                            </select>
                            <div class="d-flex align-items-center justify-content-around" style="column-gap: 1rem;">
                                <a href="{{ route('admin.subadmin.index') }}" class="btn btn-danger flex-grow-1">Cancel</a>
                                <input type="submit" class="btn btn-primary my-2 flex-grow-1" value="Update">
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#subadmin").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/admin/subadmin',
                    error: function(e) {
                        console.log(e)
                    }
                },
                'columns': [{
                        'data': 'id'
                    },
                    {
                        'data': 'email'
                    },
                    {
                        'data': 'username'
                    },
                    {
                        'data': 'role'
                    },
                    {
                        'data': 'last_active_at'
                    },
                    {
                        'data': 'update'
                    },
                    {
                        'data': 'delete'
                    },
                    {
                        'data': 'ban'
                    },
                ]
            })
        })
    </script>
@endsection
