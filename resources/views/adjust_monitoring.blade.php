@extends('layout.app')
@section('title', 'RS Form')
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

        #adjust_table {
            width: 100% !important;
            table-layout: auto;
        }

        #adjust_table td,
        #adjust_table th {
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

        .table_btn {
            padding-top: 1px !important;
            padding-bottom: 1px !important;
        }
    </style>
@endsection
@section('content')


    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Adjust Monitoring</b>
    </div>
    <div class="row g-3 mb-4">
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
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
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

    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="mb-0">Adjust Monitoring Table</span>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="adjust_table">
            <thead class="table-light">
                <tr>
                    <th class="p-2" style="width: 3%">No</th>
                    <th class="p-2">Date</th>
                    <th class="p-2">DocNo</th>
                    <th class="p-2">Branch</th>
                    <th class="p-2">DocRef</th>
                    <th class="p-2">Remarks</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Prepared By</th>
                    <th class="p-2">Approved By</th>
                    <th class="p-2">Released By</th>
                    <th class="p-2" style="width: 1%;">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div class="modal fade" id="adjust_details_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <b id="adjust_details_title" class="text-danger"></b>
                    <div class="d-flex align-items-center gap-2 me-3 mb-2">
                        <span class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Serial
                            number tracking and itemized details for every item recorded under this document.</span>
                    </div>
                    <div class="table-responsive">
                        <span>Item Table</span>
                        <table class="table table-bordered" id="adjust_item_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2" style="width: 3%">No</th>
                                    <th class="p-2" style="width: 10%">MCode</th>
                                    <th class="p-2">Model Name</th>
                                    <th class="p-2">Free Guide</th>
                                    <th class="p-2">Qty</th>
                                    <th class="p-2">SRP</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        <br>
                        <span>Serialized Table</span>
                        <table class="table table-bordered" id="adjust_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2" style="width: 3%">No</th>
                                    <th class="p-2">MCode</th>
                                    <th class="p-2">SerialNo</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal">Close</button>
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
            const table = $('#adjust_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                pageLength: 15,
                lengthMenu: [15, 25, 50, 65, 80],

                order: [
                    [0, 'desc']
                ],
                ajax: {
                    url: "{{ route('display_adjust_data') }}",
                    type: 'GET',
                },

                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'transaction_date'
                    },
                    {
                        data: 'doc_no'
                    },
                    {
                        data: 'branch'
                    },
                    {
                        data: 'doc_ref'
                    },
                    {
                        data: 'remarks'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'prepared_by'
                    },
                    {
                        data: 'approved_by'
                    },
                    {
                        data: 'released_by'
                    },
                    {
                        data: 'action',
                    },
                ],
                drawCallback: function() {
                    $('[data-toggle="tooltip"]').tooltip({
                        delay: {
                            show: 0,
                            hide: 0
                        }
                    });
                },

            });

            // Global search box
            $('#filter_search').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Status column filter (index 12 = 'status')
            $('#filter_status').on('change', function() {
                table.column(6).search(this.value).draw();
            });

            // Date range filter (custom search function)
            $.fn.dataTable.ext.search.push(function(settings, data) {
                const dateFrom = $('#filter_date_from').val();
                const dateTo = $('#filter_date_to').val();
                const rowDate = data[1]; // index 1 = 'tdate' column

                if (!dateFrom && !dateTo) return true;
                if (dateFrom && rowDate < dateFrom) return false;
                if (dateTo && rowDate > dateTo) return false;
                return true;
            });

            $('#filter_date_from, #filter_date_to').on('change', function() {
                table.draw();
            });
        });

        $(document).on('click', '.approve_btn', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: "Are you sure?",
                text: "Press 'Yes' to proceed",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                width: '500px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-dark btn-sm px-4',
                    cancelButton: 'btn btn-outline-dark btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('approved_adjust') }}",
                        type: "POST",
                        data: {
                            _token: " {{ csrf_token() }}",
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Success",
                                text: "Adjust request approved.",
                                icon: "success",
                                confirmButtonText: "OK",
                                width: '400px',
                                padding: '2rem',
                                customClass: {
                                    confirmButton: 'btn btn-dark btn-sm px-4',
                                    title: 'fs-4',
                                    htmlContainer: 'fs-6'
                                },
                                buttonsStyling: false,
                            });
                            $('#adjust_table').DataTable().ajax.reload();
                        }
                    })
                }
            });
        });

        $(document).on('click', '.view_details_btn', function() {
            var doc_id = $(this).data('doc_id');
            const formatted_doc_id = String(doc_id).padStart(5, '0'); // "00001"
            $('#adjust_details_title').text("Doc#" + formatted_doc_id + " SerialNo and Item Details");

            if ($.fn.DataTable.isDataTable('#adjust_item_table')) {
                $('#adjust_item_table').DataTable().destroy();
            }

            $('#adjust_item_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                responsive: true,
                ajax: {
                    url: "/display_adjust_items/" + doc_id,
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

            if ($.fn.DataTable.isDataTable('#adjust_serialized_table')) {
                $('#adjust_serialized_table').DataTable().destroy();
            }

            $('#adjust_serialized_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                responsive: true,
                ajax: {
                    url: "/display_adjust_serials/" + doc_id,
                    type: 'GET',
                },
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'mcode'
                    },
                    {
                        data: 'serial_no'
                    }
                ],
            });

            $('#adjust_details_modal').modal('show');
        })
    </script>
@endsection
