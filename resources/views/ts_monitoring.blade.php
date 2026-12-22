@extends('layout.app')
@section('title', 'TS Monitoring')
@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">

    <style>
        /* para maliit ang labels and textboxes */
        .ts-info label {
            font-size: 10px;
            min-width: 65px;
            margin-bottom: 0;
        }

        .ts-info input {
            height: 25px;
            font-size: 10px;
            padding: 2px 6px;
        }
    </style>

@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Transfer Stock Monitoring</b>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered item-table mb-0" id="tblTransferStock">
            <thead>
                <tr>
                    <th style="width: 3px;">No.</th>
                    <th style="width: 50px;">Action</th>
                    <th style="width: 30px;">Status</th>
                    {{-- <th>Record ID</th> --}} <th style="width: 50px;">TS No</th>
                    <th style="width: 30px;">TDate</th>
                    <th style="width: 30px;">Source</th>
                    <th style="width: 30px;">Destination</th>
                    {{-- <th>MCode</th>
                    <th>MName</th>
                    <th>Qty</th> --}}
                    <th style="width: 100px;">Prepared by</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>


    {{-- modal view --}}
    <div class="modal fade" id="view_ts_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="max-width: 95%;">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Transfer Stock Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <h6>Transfer Stock Information</h6>

                    <div class=" justify-content-start gap-2 mt-3 mb-3 receiver_button" hidden>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_receive">
                            <i class="fas fa-undo"></i> Receive
                        </button>

                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_return_source">
                            <i class="fas fa-undo"></i> Return to Source
                        </button>

                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_save_received">
                            <i class="fas fa-save"></i> Save Received Qty
                        </button>

                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_cancel_ts">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>

                    <div hidden>
                        <label for="ts_id">ts_id</label>
                        <input type="text" name="ts_id" id="ts_id">
                        <label for="ts_no">ts_no</label>
                        <input type="text" name="ts_no" id="ts_no">
                        <label for="rs_id">rs_id</label>
                        <input type="text" name="rs_id" id="rs_id">
                        <label for="rs_no">rs_no</label>
                        <input type="text" name="rs_no" id="rs_no">
                    </div>

                    <div class="row g-2 mt-2 mb-3 ts-info">

                        <!-- GROUP 1: DATE & SOURCE -->
                        <div class="col-md-2">
                            <div class="d-flex align-items-center gap-1 mb-2">
                                <label for="ts_date">Date:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_date" readonly>
                            </div>

                            <div class="d-flex align-items-center gap-1  mb-2">
                                <label for="ts_source">Source:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_source" readonly>
                            </div>

                            <div class="d-flex align-items-center gap-1">
                                <label for="ts_destination">Destination:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_destination" readonly>
                            </div>
                        </div>

                        <!-- GROUP 2: DOC ID, DOC REF & REMARKS -->
                        <div class="col-md-2">
                            <div class="d-flex align-items-center gap-1 mb-2">
                                <label for="ts_doc_id">Doc ID:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_doc_id" readonly>
                            </div>

                            <div class="d-flex align-items-center gap-1 mb-2">
                                <label for="ts_doc_ref">Doc Ref:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_doc_ref" readonly>
                            </div>

                            <div class="d-flex align-items-center gap-1">
                                <label for="ts_remarks">Remarks:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_remarks" readonly>
                            </div>
                        </div>

                        <!-- GROUP 3: PERSONNEL -->
                        <div class="col-md-2">
                            <div class="d-flex align-items-center gap-1 mb-2">
                                <label for="ts_prepared_by">Prepared By:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_prepared_by" readonly>
                            </div>

                            <div class="d-flex align-items-center gap-1 mb-2">
                                <label for="ts_delivered_by">Delivered By:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_delivered_by" readonly>
                            </div>

                            <div class="d-flex align-items-center gap-1">
                                <label for="ts_received_by">Receiver:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_received_by" readonly>
                            </div>

                            <div class=" align-items-center gap-1" hidden>
                                <label for="ts_received_by_id">Receiver:</label>
                                <input type="text" class="form-control form-control-sm" id="ts_received_by_id"
                                    readonly>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered dt-responsive" id="ts_tbl_serialized">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>MCode</th>
                                    <th>Model Name</th>
                                    <th>Free Guide</th>
                                    <th>Quantity</th>
                                    <th>Received</th>
                                    <th>SRP</th>
                                    <th>Serial Number</th>
                                    {{-- serial number magkakasama per mcode saka quantity --}}
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


@endsection


@section('scripts')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}

    {{-- DataTables CSS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

    {{-- Responsive --}}
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // alert();

            //tblTransferStock
            $('#tblTransferStock').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                pageLength: 20, // Default entries displayed

                lengthMenu: [
                    [5, 10, 20, 25, 50, 100, -1],
                    [5, 10, 20, 25, 50, 100, "All"]
                ],

                ajax: {
                    url: "{{ route('display_ts_monitoring') }}",
                    type: "GET"
                },
                columns: [{
                        data: 'no'
                    },
                    {
                        data: 'action'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'ts_no'
                    },
                    {
                        data: 'date_process'
                    },
                    {
                        data: 'ship_from'
                    },
                    {
                        data: 'ship_to'
                    },
                    {
                        data: 'prepared_by'
                    },
                ]
            });


            $(document).on('click', '.btn_view_ts', function() {
                // alert()
                var ts_id = $(this).data('ts-id')
                var ts_no = $(this).data('ts-no')
                var rs_id = $(this).data('rs-id')
                var rs_no = $(this).data('rs-no')

                var user_id = "{{ Auth::id() }}";

                $('#ts_id').val(ts_id)
                $('#ts_no').val(ts_no)
                $('#rs_id').val(rs_id)
                $('#rs_no').val(rs_no)
                $('#view_ts_modal').modal('show');
                $.ajax({
                    url: "{{ route('get_ts_details') }}",
                    type: 'POST',
                    data: {
                        ts_id,
                        rs_id,
                        ts_no,
                        rs_no,
                        _token: '{{ csrf_token() }}'
                    },

                    success: function(rs) {
                        console.log(rs)
                        $('#ts_date').val(rs.date_process)
                        $('#ts_source').val(rs.source)
                        $('#ts_destination').val(rs.destination)
                        $('#ts_doc_id').val(rs.doc_id)
                        $('#ts_doc_ref').val(rs.doc_ref)
                        $('#ts_remarks').val(rs.remarks)
                        $('#ts_prepared_by').val(rs.prepared_by)
                        $('#ts_delivered_by').val(rs.delivered_by)
                        $('#ts_received_by').val(rs.received_by)
                        $('#ts_received_by_id').val(rs.received_by_id)

                
                        if (user_id == rs.received_by_id) {
                            // $('.receiver_button').addClass('d-none');
                            $('.receiver_button').prop('hidden', false)
                            // console.log('wew')
                        }


                        // console.log(user_id)
                        // console.log(rs.received_by_id + 'wew1')


                        if ($.fn.DataTable.isDataTable('#ts_tbl_serialized')) {
                            $('#ts_tbl_serialized').DataTable().destroy();
                        }

                        $('#ts_tbl_serialized').DataTable({
                            processing: true,
                            responsive: true,
                            data: rs.data,

                            columns: [{
                                    data: 'no'
                                },
                                {
                                    data: 'mcode'
                                },
                                {
                                    data: 'mname'
                                },
                                {
                                    data: 'free_guide'
                                },
                                {
                                    data: 'qty'
                                },
                                {
                                    data: 'received'
                                },
                                {
                                    data: 'srp'
                                },
                                {
                                    data: 'serial_number'
                                },



                            ]

                        })


                    }
                })



            })

            $(document).on('click', '.btn_print_ts', function() {
                // alert()
            })


            $(document).on('click', '#btn_save_received', function() {
                let items = [];

                // .$() searches all pages of the DataTable, not just the visible one
                $('#ts_tbl_serialized').DataTable().$('.received-input').each(function() {
                    let val = $(this).val();
                    if (val === '') return; // skip empty inputs

                    items.push({
                        id: $(this).data('id'),
                        ts_id: $(this).data('ts-id'),
                        ts_no: $(this).data('ts-no'),
                        mcode: $(this).data('mcode'),
                        received_qty: val
                    });
                });

                if (items.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'No quantities entered', text: 'Please enter at least one received quantity.' });
                    return;
                }

                $.ajax({
                    url: "{{ route('save_received_qty') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        items: items
                    },
                    success: function(res) {
                        Swal.fire({ icon: 'success', title: 'Saved', text: res.message });
                        loadTsDetails(); // reload the table with the saved values
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Unable to save', text: xhr.responseJSON?.message ?? 'Something went wrong.' });
                    }
                });
            });

            $(document).on('click', '#btn_receive', function() {

                let table = $('#ts_tbl_serialized').DataTable();
                let received_items = [];
                let hasBlank = false;

                table.rows().every(function() {
                    let input = $(this.node()).find('.received-input');
                    let qty = $.trim(input.val());

                    if (qty === '') {
                        hasBlank = true;
                        input.addClass('is-invalid');
                        return;
                    }

                    input.removeClass('is-invalid');

                    received_items.push({
                        id: input.data('id'), // transfer_stock_itemizeds.id
                        ts_id: input.data('ts-id'),
                        ts_no: input.data('ts-no'),
                        mcode: input.data('mcode'),
                        received_qty: qty
                    });
                });

                if (hasBlank) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Incomplete',
                        text: 'Please enter the received quantity for every item.'
                    });
                    return;
                }

                $.ajax({
                    url: "{{ route('received_ts') }}",
                    type: 'POST',
                    data: {
                        ts_id: $('#ts_id').val(),
                        ts_no: $('#ts_no').val(),
                        rs_id: $('#rs_id').val(),
                        rs_no: $('#rs_no').val(),
                        status: 'Received',
                        received_items: received_items,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Received',
                            text: res.message
                        });
                        $('#view_ts_modal').modal('hide');
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message ?? 'Something went wrong.'
                        });
                    }
                });
            });

            $(document).on('click', '#btn_return_source', function() {

                Swal.fire({
                    title: 'Return to Source?',
                    text: 'This transfer stock will be marked as Returned TS.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, return it',
                    cancelButtonText: 'Cancel'
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: "{{ route('return_ts') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ts_id: $('#ts_id').val(),
                            ts_no: $('#ts_no').val(),
                            rs_id: $('#rs_id').val(),
                            rs_no: $('#rs_no').val(),
                            status: 'Returned TS'
                        },
                        success: function(rs) {
                            console.log(rs);
                            Swal.fire({
                                icon: 'success',
                                title: 'Returned',
                                text: rs.message
                            });
                            $('#view_ts_modal').modal('hide');
                            $('#tblTransferStock').DataTable().ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message ??
                                    'Something went wrong.'
                            });
                        }
                    });
                });
            });



        });
    </script>


@endsection
