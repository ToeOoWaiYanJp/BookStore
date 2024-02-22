@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-4">
        <div class="row row-gap-3">
            <div class="col-md-8 px-2 px-lg-5">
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay8@gmail.com</td>
                                <td>Admin Zay</td>
                                <td>Sale Admin</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Remove</small></a></td>
                            </tr>
                            <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay1@gmail.com</td>
                                <td>Aung Zay</td>
                                <td>Sale Admin</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Remove</small></a></td>
                            </tr>
                            <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay7@gmail.com</td>
                                <td>Aung Zay</td>
                                <td>Sale Admin</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Remove</small></a></td>
                            </tr>
                            <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay9@gmail.com</td>
                                <td>Aung Zay</td>
                                <td>Sale Admin</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Remove</small></a></td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-4">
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
                        'data': 'action'
                    },
                ]
            })
        })
    </script>
@endsection
