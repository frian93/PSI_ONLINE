@extends('layout.app')
@section('title', 'RS Summary')
@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
    <style>
        .form-panel {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 1.5rem;
        }

        .form-label {
            margin-bottom: 0.2rem !important;
        }

        .form-panel h5 {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        .row-field {
            display: flex;
            align-items: center;
            margin-bottom: 0.2rem;
        }

        .row-field label {
            width: 90px;
            text-align: right;
            margin: 0 0.75rem 0 0;
            font-size: 0.85rem;
            color: #333;
            flex-shrink: 0;
        }

        .row-field .form-control,
        .row-field .form-select,
        .row-field .form-control-plaintext {
            font-size: 0.85rem;
            padding: 0.35rem 0.6rem;
            height: auto;
        }

        #rs_summary_table {
            width: 100% !important;
            table-layout: auto;
        }

        #rs_summary_table td,
        #rs_summary_table th {
            white-space: nowrap;
            padding: 4px 10px;
            line-height: 1.2;
        }

        .card-header {
            border-bottom: none;
        }

        #table_card_header {
            border-bottom: var(--bs-card-border-width) solid var(--bs-card-border-color);
        }

        .btn-close-sm {
            transform: scale(0.75);
        }

        #rs_itemized_table {
            font-size: 0.85rem;
        }
    </style>

@endsection


@section('content')

    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Requisition Slip Summary</b>
    </div>


    <div class="row g-3">
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Date From</label>
                <input type="date" class="form-control form-control-sm" id="filter_date_from">
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Date To</label>
                <input type="date" class="form-control form-control-sm" id="filter_date_to">
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Status</label>
                <select class="form-select form-select-sm" id="filter_status">
                    <option value="">All Status</option>
                    <option value="For Approval">For Approval</option>
                    <option value="For Picking">For Picking</option>
                    <option value="For Checking">For Checking</option>
                    <option value="For Releasing">For Releasing</option>
                    <option value="For Receiving">For Receiving</option>
                    <option value="For TS">For TS</option>
                    <option value="For SI&amp;TS">For SI&amp;TS</option>
                    <option value="For Pullout">For Pullout</option>
                    <option value="Complete">Complete</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Search</label>
                <input type="text" class="form-control form-control-sm" id="filter_search"
                    placeholder="RS No, Reference, Customer...">
            </div>
        </div>
    </div>
    <br>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="rs_summary_table">
            <thead class="table-light">
                <tr>
                    <th class="p-2" style="width: 5%">RS No</th>
                    <th class="p-2" style="width: 10%">Source</th>
                    <th class="p-2" style="width: 10%">Destination</th>
                    <th class="p-2" style="width: 10%">RS Type</th>
                    <th class="p-2" style="width: 10%">Date</th>
                    <th class="p-2" style="width: 10%">Discount</th>
                    <th class="p-2" style="width: 10%">Terms</th>
                    <th class="p-2" style="width: 10%">Address</th>
                    <th class="p-2" style="width: 10%">BuyerCode</th>
                    <th class="p-2" style="width: 10%">Customer</th>
                    <th class="p-2" style="width: 10%">Coor</th>
                    <th class="p-2">Status</th>
                    <th class="p-2" style="width: 5%">Details</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>



    <div class="modal fade" id="rs_itemized_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rs_itemized_modal_label"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding-left: 30px !important;">

                    <div id="approve_reject_wrapper">
                        <div class="d-flex align-items-center gap-2 me-3">
                            <span class="me-1 text-muted" style="font-size: 0.9rem;">Approve?</span>
                            <button type="button"
                                class="btn btn-success btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                id="rs_approve_btn" style="width: 32px; height: 32px;" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button type="button"
                                class="btn btn-danger btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                id="rs_reject_btn" style="width: 32px; height: 32px;" title="Reject">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>




                    <br>
                    <div class="row">
                        <!-- Column 1 -->
                        <div class="col-md-4">
                            <span class="fw-bold text-danger" id="rs_id" hidden></span>
                            <div class="row-field">
                                <label>RS No:</label>
                                <span class="fw-bold text-danger" id="rs_no"></span>
                            </div>
                            <div class="row-field">
                                <label for="tdate">Date:</label>
                                <input type="text" class="form-control" id="tdate">
                            </div>
                            <div class="row-field">
                                <label for="source">Source:</label>
                                <input type="text" class="form-control" id="source">

                            </div>
                            <div class="row-field">
                                <label for="destination">Destination:</label>
                                <input type="text" class="form-control" id="destination">

                            </div>
                        </div>

                        <!-- Column 2 -->
                        <div class="col-md-4">
                            <div class="row-field">
                                <label for="rsType">RS Type:</label>
                                <input type="text" class="form-control" id="rs_type">
                            </div>
                            <div class="row-field">
                                <label for="discount">Discount:</label>
                                <input type="text" class="form-control" id="discount">
                            </div>

                            <div class="row-field">
                                <label for="terms">Terms:</label>
                                <input type="text" class="form-control" id="terms">
                            </div>
                            <div class="row-field">
                                <label for="address">Address:</label>
                                <input type="text" class="form-control" id="address">
                            </div>
                        </div>

                        <!-- Column 3 -->
                        <div class="col-md-4">
                            <div class="row-field">
                                <label for="buyercode">Buyer Code:</label>
                                <input type="text" class="form-control" id="buyer_code">
                            </div>

                            <div class="row-field">
                                <label for="customerName">Customer:</label>
                                <input type="text" class="form-control" id="customer_name">
                            </div>

                            <div class="row-field"hidden>
                                <label for="coor">Coor:</label>
                                <input type="text" class="form-control" id="coor">
                            </div>
                            <div class="row-field">
                                <label for="coor">Coor:</label>
                                <input type="text" class="form-control" id="coor_name">
                            </div>
                            <div class="row-field">
                                <label for="reference">Reference:</label>
                                <input type="text" class="form-control" id="reference">
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped" id="rs_itemized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2">No</th>
                                    <th class="p-2">MCode</th>
                                    <th class="p-2">Model Name</th>
                                    <th class="p-2">Free Guide</th>
                                    <th class="p-2">Qty</th>
                                    <th class="p-2">SRP</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        id="close_btn">Close</button>
                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            const table = $('#rs_summary_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                pageLength: 15,
                lengthMenu: [15, 25, 50, 65, 80],
                order: [
                    [0, 'desc']
                ],
                ajax: {
                    url: "{{ route('display_rs_summary') }}",
                    type: 'GET',
                },
                columns: [{
                        data: 'rs_no' //0
                    },
                    {
                        data: 'source' //1
                    },

                    {
                        data: 'destination' //2
                    },
                    {
                        data: 'rs_type' //3
                    },
                    {
                        data: 'tdate' //4
                    },
                    {
                        data: 'discount' //5
                    },
                    {
                        data: 'terms' //6
                    },
                    {
                        data: 'address' //7
                    },
                    {
                        data: 'buyer_code' //8
                    },
                    {
                        data: 'customer_name' //9
                    }, {
                        data: 'coor' //10
                    }, {
                        data: 'rs_status' //11
                    },
                    {
                        data: 'details', //12
                        orderable: false,
                        searchable: false
                    },
                ],
                columnDefs: [{
                    targets: 11,
                    render: function(data, type) {
                        if (type === 'filter' || type === 'sort') {
                            return $('<div>').html(data).text().trim();
                        }
                        return data;
                    }
                }],
                drawCallback: function() {
                    $('[data-toggle="tooltip"]').tooltip({
                        delay: {
                            show: 0,
                            hide: 0
                        }
                    });
                }
            });

            // Global search box
            $('#filter_search').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Status column filter (index 12 = 'status')
            $('#filter_status').on('change', function() {
                table.column(11).search(this.value).draw();
            });

            // Date range filter (custom search function)
            $.fn.dataTable.ext.search.push(function(settings, data) {
                if (settings.nTable.id !== 'rs_summary_table') return true;
                const dateFrom = $('#filter_date_from').val();
                const dateTo = $('#filter_date_to').val();
                const rowDate = data[4];

                if (!dateFrom && !dateTo) return true;
                if (dateFrom && rowDate < dateFrom) return false;
                if (dateTo && rowDate > dateTo) return false;
                return true;
            });

            $('#filter_date_from, #filter_date_to').on('change', function() {
                table.draw();
            });
        });

        $(document).on('click', '.btn_itemized', function() {
            var rs_id = $(this).data("rs_id");
            var rs_no = $(this).data("rs_no");
            var tdate = $(this).data('tdate');
            var source = $(this).data('source');
            var destination = $(this).data('destination');
            var rs_type = $(this).data('rs_type');
            var discount = $(this).data('discount');
            var terms = $(this).data('terms');
            var address = $(this).data('address');
            var buyer_code = $(this).data('buyer_code');
            var customer_name = $(this).data('customer_name');
            var coor = $(this).data('coor');
            var coor_name = $(this).data('coor-name');
            var reference = $(this).data('reference');
            var status = $(this).data('status');

            // console.log(rs_id)
            // return;

            $.ajax({
                url: "{{ route('check_approver') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    request_id: rs_id
                },
                success: function(response) {
                    if (response.can_approve == 1) {
                        // console.log('You can approve this request');
                        $('#approve_reject_wrapper').show();

                    } else {
                        // console.log('You cannot approve this request yet');
                        $('#approve_reject_wrapper').hide();
                    }

                    $('#rs_id').text(rs_id);
                    $('#rs_no').text(rs_no);
                    $('#rs_itemized_modal_label').text("RS#" + rs_no + " Details");
                    $('#tdate').val(tdate);
                    $('#source').val(source);
                    $('#destination').val(destination);
                    $('#rs_type').val(rs_type);
                    $('#discount').val(discount);
                    $('#terms').val(terms);
                    $('#address').val(address);
                    $('#buyer_code').val(buyer_code);
                    $('#customer_name').val(customer_name);
                    $('#coor').val(coor);
                    $('#coor_name').val(coor_name);
                    $('#reference').val(reference);


                    if ($.fn.DataTable.isDataTable('#rs_itemized_table')) {
                        $('#rs_itemized_table').DataTable().destroy();
                    }

                    $('#rs_itemized_table').DataTable({
                        destroy: true,
                        serverSide: false,
                        processing: false,
                        responsive: true,
                        ajax: {
                            url: "/display_rs_items/" + rs_no,
                            type: 'GET',
                        },
                        columns: [{
                                data: 'id'
                            },
                            {
                                data: 'mcode'
                            },
                            {
                                data: 'model_name'
                            },
                            {
                                data: 'free_guide'
                            },
                            {
                                data: 'qty'
                            },
                            {
                                data: 'srp'
                            }
                        ],
                    });

                    $('#rs_itemized_modal').modal('show');
                },
                error: function(xhr) {
                    Swal.fire('Unable to check approval', xhr.responseJSON?.message || 'Please reload the page and try again.', 'error');
                }
            });





        });

        $(document).on('click', '#rs_approve_btn', function() {
            var rs_id = $('#rs_id').text();
            Swal.fire({
                title: "Are you sure?",
                text: "Press 'Yes' to proceed",
                icon: "info",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                width: '500px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-outline-dark btn-sm px-4',
                    cancelButton: 'btn btn-secondary btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    const approveButton = $('#rs_approve_btn').prop('disabled', true);
                    $.ajax({
                        url: "{{ route('approve_rs') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            rs_id: rs_id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Success!",
                                text: response.message || "Requisition slip approved",
                                icon: "success",
                                confirmButtonText: "OK",
                                width: '500px',
                                padding: '2rem',
                                customClass: {
                                    confirmButton: 'btn btn-outline-dark btn-sm px-4',
                                    title: 'fs-4',
                                    htmlContainer: 'fs-6'
                                },
                                buttonsStyling: false,
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // User clicked OK
                                    $('#rs_itemized_modal').modal('hide');
                                    $('#rs_summary_table').DataTable().ajax.reload();
                                }
                            });
                        },
                        error: function(xhr) {
                            Swal.fire('Approval failed', xhr.responseJSON?.message || 'This requisition could not be approved.', 'error');
                        },
                        complete: function() {
                            approveButton.prop('disabled', false);
                        }
                    })
                }
            });
        })

        $(document).on('click', '#rs_reject_btn', function() {
            const rsId = $('#rs_id').text().trim();
            Swal.fire({
                title: 'Reject requisition?',
                text: 'This will stop the remaining approval sequence.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Reject',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545'
            }).then(function(result) {
                if (!result.isConfirmed) return;

                const rejectButton = $('#rs_reject_btn').prop('disabled', true);
                $.ajax({
                    url: "{{ route('reject_rs') }}",
                    type: 'POST',
                    data: { _token: "{{ csrf_token() }}", rs_id: rsId },
                    success: function(response) {
                        $('#rs_itemized_modal').modal('hide');
                        $('#rs_summary_table').DataTable().ajax.reload();
                        Swal.fire('Rejected', response.message, 'success');
                    },
                    error: function(xhr) {
                        Swal.fire('Rejection failed', xhr.responseJSON?.message || 'This requisition could not be rejected.', 'error');
                    },
                    complete: function() {
                        rejectButton.prop('disabled', false);
                    }
                });
            });
        });
    </script>
@endsection
