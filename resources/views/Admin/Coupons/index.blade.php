@extends('Admin.Layout.master')

@section('content')
    <div class="container-lg my-5">
        <div class="row">
            <div class="col-md-8 overflow-scroll">
                <table id="coupons" class="table table-striped shadow align-middle text-center">
                    <thead>
                        <tr>
                            <th class="text-center">Code</th>
                            <th class="text-center">Percent</th>
                            <th class="text-center">Max Redemptions</th>
                            <th class="text-center">Times Redeemed</th>
                            <th class="text-center">Redeem By</th>
                            <th class="text-center">Valid</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <div class="col-md-4">
                <form action="{{ route('admin.coupon.store') }}" method="POST"
                    class="bg-white p-4 rounded-2 d-flex flex-column gap-3">
                    @csrf
                    <h5 class="text-center fw-bold mb-3">Add New Coupon Code</h5>
                    <input name="id" type="text" class="form-control" placeholder="Code..">
                    @error('id')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                    <input name="percent" type="text" class="form-control" placeholder="Percent..">
                    @error('percent')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                    <label class="form-label">
                        Redeem By
                        <input name="redeem_by" type="date" class="form-control">
                    </label>
                    @error('redeem_by')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                    <input name="max_redemption" type="text" class="form-control" placeholder="Max Redemption..">
                    @error('max_redemption')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                    <input type="submit" value="Add" class="btn btn-outline-primary rounded-pill mt-3">
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#coupons").DataTable({
                'severSide': true,
                'processing': true,
                'ajax': {
                    url: '/admin/coupons',
                    error: function(e) {}
                },
                'columns': [{
                        "data": "id",
                        'className': 'text-center'
                    },
                    {
                        "data": "percent_off",
                        'className': 'text-center'
                    },
                    {
                        "data": "max_redemptions",
                        'className': 'text-center'
                    },
                    {
                        'data': 'times_redeemed',
                        'className': 'text-center'
                    },
                    {
                        "data": "redeem_by",
                        'className': 'text-center'
                    },
                    {
                        "data": "valid",
                        'className': 'text-center'
                    },
                    {
                        "data": "delete",
                        'className': 'text-center'
                    },
                ],
                rowCallback: function(row, data) {
                    var rowId = "row_" + data.id;

                    $(row).addClass(rowId);
                },
            })

            $(document).on('click', '#deleteCoupon', function() {
                let code = $(this).attr('code');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this post!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/coupons/delete',
                            type: 'GET',
                            data: {
                                code: code,
                            },
                            success: function(resp) {
                                $(".row_" + resp['code']).addClass('d-none');
                                Toast.fire({
                                    icon: 'success',
                                    title: "Coupon!"
                                })
                            },
                            error: function(e) {
                                let errorMessage = e.responseJSON.message;
                                Toast.fire({
                                    icon: 'error',
                                    title: errorMessage
                                })
                            }
                        })
                    }
                });
            })
        })
    </script>
@endsection
