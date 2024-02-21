@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-4">
        <div class="row row-gap-3">
            <div class="col-12 px-2 px-lg-5">
                <div class="rounded bg-secondary bg-opacity-25 shadow p-2 overflow-x-scroll">
                    <h5 class="ms-3 py-1">User Table</h5>
                    <table id="user" class="admin-table w-100 bg-light rounded" style="min-width: 500px">
                        <thead class="border-bottom border-dark border-opacity-25">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Last Active</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay897</td>
                                <td>Aung Zay</td>
                                <td>aungzay123@gmail.com</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Ban Account</small></a></td>
                            </tr>
                            <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay897</td>
                                <td>Aung Zay</td>
                                <td>aungzay123@gmail.com</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Ban Account</small></a></td>
                            </tr>
                            <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay897</td>
                                <td>Aung Zay</td>
                                <td>aungzay123@gmail.com</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Unban Account</small></a></td>
                            </tr>
                            <tr class="border-bottom">
                                <td>1</td>
                                <td>AungZay897</td>
                                <td>Aung Zay</td>
                                <td>aungzay123@gmail.com</td>
                                <td>21-2-2023</td>
                                <td><a href="#" class="btn btn-danger"><small>Ban Account</small></a></td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#user").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/admin/user',
                    error: function(e) {
                        console.log(e)
                    }
                },
                'columns': [{
                        'data': 'id'
                    },
                    {
                        'data': 'username'
                    },
                    {
                        'data': 'name'
                    },
                    {
                        'data': 'email'
                    },
                    {
                        'data': 'last_active_at'
                    },
                    {
                        'data': 'action'
                    }
                ]
            })
        })
    </script>
@endsection