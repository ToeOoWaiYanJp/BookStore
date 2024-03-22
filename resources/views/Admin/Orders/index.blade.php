@extends('Admin.Layout.master')

@section('content')
    <div class="container">
        <div class="modal fade" id="detailPopup" data-bs-keyboard="false" tabindex="-1" aria-labelledby="detailPopupLabel"
            aria-hidden="true">
            <div class="modal-dialog text-center">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="container-fluid" id="showOrderDetails">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="updatePopup" data-bs-keyboard="false" tabindex="-1" aria-labelledby="updatePopup"
            aria-hidden="true">
            <div class="modal-dialog text-center">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <button id="closeModal" type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="container-fluid">
                            <h6 class="fw-bold mb-4">Update status</h6>
                            <div class="d-flex gap-2">
                                <select id="status" class="form-select border-secondary">
                                    <option value="disabled" disabled selected>....Choose an option...</option>
                                    <option value="0">Pending</option>
                                    <option value="1">Delivered</option>
                                </select>
                                <input order_id="" id="updateOrder" type="submit" value="Update"
                                    class="btn btn-outline-primary">
                            </div>
                            <p id="error" class="mb-0 text-danger"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="py-3 overflow-x-scroll">
            <table id="allOrders" class="admin-table w-100 text-center bg-light rounded shadow-sm"
                style="min-width: 700px;">
                <thead class="border-bottom border-dark-subtle">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Amount Due</th>
                        <th>Paid</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Order Details</th>
                        <th>Update Status</th>
                        <th>Delete Orderz</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#allOrders").DataTable({
                "severSide": true,
                "processing": true,
                "ajax": {
                    url: '/admin/orders',
                    error: function($e) {
                        console.log($e);
                    }
                },
                "columns": [{
                        "data": "id",
                        'className': 'text-center'
                    },
                    {
                        "data": "name",
                        'className': 'text-center'
                    },
                    {
                        "data": "total",
                        'className': 'text-center'
                    },
                    {
                        "data": "paid",
                        'className': 'text-center'
                    },
                    {
                        "data": "status",
                        'className': 'text-center'
                    },
                    {
                        "data": "created_at",
                        'className': 'text-center'
                    },
                    {
                        "data": "orderDetail",
                        'className': 'text-center'
                    },
                    {
                        "data": "orderUpdate",
                        'className': 'text-center'
                    },
                    {
                        "data": "orderDelete",
                        'className': 'text-center'
                    },
                ],
                rowCallback: function(row, data) {
                    var rowId = "order_row_" + data.id;

                    $(row).addClass(rowId);
                },
            });

            $(document).on("click", "#getOrderDetails", function() {
                let orderID = $(this).attr('order_id');
                $.ajax({
                    url: `/admin/order/${orderID}/details`,
                    type: 'GET',
                    success: function(resp) {
                        let innerHtml = "";
                        for (let key in resp) {
                            if (key.indexOf('book') === 0) {
                                innerHtml += `
                                <div class="row align-items-center border-bottom border-2 border-dark border-opacity-25">
                                    <div class="col-3 p-0">
                                        <div class="p-md-3">
                                            <img src="${resp[key]['image']}" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                    <div class="col-9">
                                        <div class="p-3">
                                            <p class="fw-bold">${resp[key]['name']}</p>
                                            <small class="text-muted">By: <strong>${resp[key]['author']}</strong></small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-3">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Format:</small>
                                            ${resp[key]['format']}
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-5">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Quantity:</small>
                                            ${resp[key]['quantity']}
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Price:</small>
                                            $${resp[key]['price']}
                                        </div>
                                    </div>
                                </div>`;
                                // console.log("this is a book");
                            }
                            if (key.indexOf("gift") === 0) {
                                innerHtml += `
                                <div class="row align-items-center border-bottom border-2 border-dark border-opacity-25">
                                    <div class="col-3 p-0">
                                        <div class="p-md-3">
                                            <img src="${resp[key]['image']}" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                    <div class="col-9">
                                        <div class="p-3">
                                            <p class="fw-bold">${resp[key]['price']}$ gift Card</p>
                                            <small class="text-muted">To: <strong>${resp[key]['to']}</strong></small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Quantity:</small>
                                            ${resp[key]['quantity']}
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3">
                                            <small class="text-muted fw-bold">Price:</small>
                                            $${resp[key]['price']}
                                        </div>
                                    </div>
                                </div>`;
                                // console.log("this is a gift card");
                            }
                        }
                        $("#showOrderDetails").html(innerHtml);
                    },
                    error: function(e) {
                        console.log(e);
                    }
                })
            })

            $(document).on('click', "#updateOrderDetails", function() {
                $("#updateOrder").attr('order_id', $(this).attr('order_id'));
            })

            $(document).on('click', '#updateOrder', function() {
                let value = $("#status").val();
                let orderID = $(this).attr('order_id');
                if (value === "1" || value === "0") {
                    $.ajax({
                        url: `/admin/order/${orderID}/update-status`,
                        type: "POST",
                        data: {
                            status: value,
                        },
                        success: function(resp) {
                            $("#closeModal").click();
                            let text = resp['status'] === "1" ? "Delivered" : "Pending";
                            $(`#order_${resp['id']}`).html(text);
                            Toast.fire({
                                icon: 'success',
                                title: "Order status updated successfully!"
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
                } else {
                    $("#error").html("Please select a status.");
                }
            })

            $(document).on("click", "#deleteOrder", function() {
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
                        let orderID = $(this).attr('order_id');
                        $.ajax({
                            url: `/admin/order/${orderID}/delete`,
                            type: 'POST',
                            success: function(resp) {
                                $(".order_row_" + resp['id']).addClass("d-none");
                                Toast.fire({
                                    icon: 'success',
                                    title: "Order deleted successfully!"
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
