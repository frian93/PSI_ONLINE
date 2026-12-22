@extends('layout.app')
@section('title', 'DSCRR')
@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
    <style>
        .serialized_btn {
            padding-top: 1px !important;
            padding-bottom: 1px !important;
        }

        #inventory_table {
            width: 100% !important;
            table-layout: auto;
        }

        #serialized_table {
            width: 100% !important;
            table-layout: auto;
        }

        #inventory_table td,
        #inventory_table th {
            white-space: nowrap;
            padding: 4px 10px;
            line-height: 1.2;
        }

        #serialized_table td,
        #serialized_table th {
            white-space: nowrap;
            padding: 4px 10px;
            line-height: 1.8;
        }
    </style>

@endsection
@section('content')


    <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
            <b class="mb-1">Inventory</b>
        </div>
    </div>

    <div class="d-flex align-items-end gap-2" id="upload-form-row">
        <div class="flex-grow-1" style="max-width: 50rem;">
            <label for="file" class="form-label text-sm">Select PSI Summary file</label>
            <input type="file" class="form-control form-control-sm" id="psi_summary_file" name="file"
                accept=".xlsx,.xls,.csv,.xlsm" required>
        </div>

        <div class="flex-shrink-0">
            <button type="submit" id="upload_btn" class="btn btn-dark btn-sm">
                Upload File
            </button>
        </div>
    </div>
    <div class="form-text mt-1 mb-4">
        <i class="bi bi-info-circle-fill"></i> Uploading a new file will refresh the table below with the latest records.
    </div>
    <b>Inventory Table</b>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="text-dark">
                <i class="bi bi-funnel-fill me-1"></i>Filters
            </div>
        </div>

        <button type="button" class="btn btn-light btn-sm border" id="clear_filters">
            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Clear Filters
        </button>
    </div>
    <div class="row g-3 mb-2">
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Branch</label>
                <select class="form-select form-select-sm" id="filter_branch">
                    <option value="">All Branches</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Brand</label>
                <select class="form-select form-select-sm" id="filter_positions">
                    <option value="">All Brands</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Status</label>
                <select class="form-select form-select-sm" id="filter_status">
                    <option value="">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Search</label>
                <input type="text" class="form-control form-control-sm" id="filter_search"
                    placeholder="Name, Email, Branch...">
            </div>
        </div>
    </div>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm" id="inventory_table" w-100>
            <thead class="table-light">
                <tr>
                    <th class="p-2" style="width: 3%">No</th>
                    <th class="p-2" style="width: 3%">Branch</th>
                    <th class="p-2" style="width: 3%">Code</th>
                    <th class="p-2" style="width: 3%">Brand</th>
                    <th class="p-2">Model Name</th>
                    <th class="p-2" style="width: 10%">SRP</th>
                    <th class="p-2" style="width: 7%">BOH</th>
                    <th class="p-2" style="width: 7%">Serialized</th>
                    <th class="p-2" style="width: 5%">Unserialized</th>
                    <th class="p-2" style="width: 1%">Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <br>
    <b>Serialized Table</b>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="text-dark">
                <i class="bi bi-funnel-fill me-1"></i>Filters
            </div>
        </div>
    </div>
    <div class="row g-3 mb-2">
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Branch</label>
                <select class="form-select form-select-sm" id="filter_branch">
                    <option value="">All Branches</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Brand</label>
                <select class="form-select form-select-sm" id="filter_positions">
                    <option value="">All Brands</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Status</label>
                <select class="form-select form-select-sm" id="filter_status">
                    <option value="">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Search</label>
                <input type="text" class="form-control form-control-sm" id="filter_search"
                    placeholder="Name, Email, Branch...">
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="serialized_table" w-100>
            <thead class="table-light">
                <tr>
                    <th class="p-2" style="width: 3%">No</th>
                    <th class="p-2" style="width: 3%">Branch</th>
                    <th class="p-2" style="width: 7%">Code</th>
                    <th class="p-2" style="width: 3%">Brand</th>
                    <th class="p-2">Model Name</th>
                    <th class="p-2">SerialNo</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="serialized_modal" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding-left: 30px !important;">
                    <h5 class="modal-title" id="rs_itemized_modal_label">Item Serialization</h5>
                    <div class="d-flex align-items-center gap-2 me-3 mt-2">

                        <span class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Scan
                            or insert the SN of each item one at a time. Before scanning, make sure the item you are
                            scanning
                            matches the <strong>MCode</strong> indicated in the table below.</span>
                    </div>
                    <br>
                    <div class="table-responsive">
                        <span>Serial No. Table</span>
                        <table class="table table-bordered" id="item_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2" style="width: 5%;">No</th>
                                    <th class="p-2" style="width: 3%">Branch</th>
                                    <th class="p-2" style="width: 7%">Code</th>
                                    <th class="p-2" style="width: 3%">Brand</th>
                                    <th class="p-2">Model Name</th>
                                    <th class="p-2">SerialNo</th>
                                </tr>
                            </thead>
                            <tbody id="rserialized_body"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal"
                        id="close_btn">Close</button>
                    <button type="button" class="btn btn-dark btn-sm" id="save_sn_btn">Save Items</button>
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
        var serializedTable;

        function formatNumber(value) {
            if (value === null || value === undefined || value === '') return '';
            return parseFloat(value).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function getSerializedRows() {
            var rows = [];

            serializedTable.rows().every(function() {
                var $row = $(this.node());
                var serial = $row.find('.g-serial_number').val()?.trim() || '';

                // skip rows where serial number is empty
                if (!serial) return;

                rows.push({
                    row_no: $row.find('.row_no').text().trim(),
                    branch: $row.find('.g-branch').text().trim(),
                    mcode: $row.find('.g-mcode').text().trim(),
                    brand: $row.find('.g-brand').text().trim(),
                    mname: $row.find('.g-mname').text().trim(),
                    serial_number: serial
                });
            });

            return rows;
        }


        $(function() {
            // Init DataTable ONCE, not on every RS change
            serializedTable = $('#item_serialized_table').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                pageLength: 10,
                autoWidth: false,
                columnDefs: [{
                        targets: 0,
                        width: '5%'
                    },
                    {
                        targets: 1,
                        width: '3%'
                    },
                    {
                        targets: 2,
                        width: '7%'
                    },
                    {
                        targets: 3,
                        width: '3%'
                    }
                ],
                language: {
                    emptyTable: "No serial numbers scanned yet."
                }
            });

            // initial row
        });


        $(document).ready(function() {
            $('#inventory_table').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                pageLength: 10,
                ajax: {
                    url: "{{ route('get_inventory_data') }}",
                    type: "GET",
                },
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'branch'
                    },
                    {
                        data: 'mcode',
                    },
                    {
                        data: 'brand'
                    },
                    {
                        data: 'mname'
                    },
                    {
                        data: 'srp',
                        render: (data) => formatNumber(data)
                    },
                    {
                        data: 'boh_qty'
                    },
                    {
                        data: 'srlzd_qty'
                    },
                    {
                        data: 'unsrlzd_qty'
                    },
                    {
                        data: 'action'
                    }
                ]
            });

            $('#serialized_table').DataTable({
                destroy: true,
                serverSide: true,
                processing: true,
                pageLength: 10,
                ajax: {
                    url: "{{ route('get_serialized_data') }}",
                    type: "GET",
                },
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'branch'
                    },
                    {
                        data: 'mcode',
                    },
                    {
                        data: 'brand'
                    },
                    {
                        data: 'mname'
                    },
                    {
                        data: 'serial_no'
                    }
                ]
            })

        });

        $(document).on('click', '#upload_btn', function() {
            var file = $('#psi_summary_file')[0].files[0];

            if (!file) {
                Swal.fire({
                    title: "No file selected",
                    text: 'Please choose a file first.',
                    icon: "warning",
                    confirmButtonText: "OK",
                    width: '500px',
                    padding: '2rem',
                    customClass: {
                        confirmButton: 'btn btn-dark btn-sm px-4',
                        title: 'fs-4',
                        htmlContainer: 'fs-6'
                    },
                    buttonsStyling: false,
                }).then(function() {
                    $('#rs_serialized_modal').modal('hide');
                    serializedTable.clear().draw();
                    $('#serialized_table').DataTable().ajax.reload(null, false);
                    $('#inventory_table').DataTable().ajax.reload(null, false);
                });;
                return;
            }

            var formData = new FormData();
            formData.append('psi_summary_file', file);
            formData.append('_token', '{{ csrf_token() }}');

            Swal.fire({
                title: 'Uploading...',
                text: "Please wait while your file is being uploaded.",
                allowOutsideClick: false,
                allowEscapeKey: false,
                width: '500px',
                padding: '2rem',
                customClass: {
                    title: 'fs-4',
                    htmlContainer: 'fs-6',
                },
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('upload_psi_summary_file') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    Swal.close();
                    Swal.fire({
                        title: "Success!",
                        text: 'Your file was uploaded successfully.',
                        icon: "success",
                        confirmButtonText: "OK",
                        width: '500px',
                        padding: '2rem',
                        customClass: {
                            confirmButton: 'btn btn-dark btn-sm px-4',
                            title: 'fs-4',
                            htmlContainer: 'fs-6'
                        },
                        buttonsStyling: false,
                    });
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        title: "Upload failed",
                        text: 'Something went wrong. Please try again.',
                        icon: "error",
                        confirmButtonText: "OK",
                        width: '500px',
                        padding: '2rem',
                        customClass: {
                            confirmButton: 'btn btn-dark btn-sm px-4',
                            title: 'fs-4',
                            htmlContainer: 'fs-6'
                        },
                        buttonsStyling: false,
                    });
                }
            });
        });

        $(document).on('click', '.serialized_btn', function() {
            var qty = $(this).data('qty');
            var branch = $(this).data('branch');
            var mcode = $(this).data('mcode');
            var brand = $(this).data('brand');
            var mname = $(this).data('mname');

            $.ajax({
                url: "{{ route('serialized_item') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    mcode: mcode,
                    qty: qty
                },
                success: function(response) {
                    serializedTable.clear();
                    if (response.status && response.components && response.components.length > 0) {
                        let rowNo = 1;

                        response.components.forEach(function(component) {
                            var sku = component.sku;
                            var mname = component.mname;
                            var neededQty = component.needed_qty;
                            var isSerial = component.serial;
                            var brand = component.brand;

                            if (isSerial == "True") {
                                for (let i = 1; i <= neededQty; i++) {
                                    serializedTable.row.add([
                                        `<span class="row_no">${rowNo}</span>`,
                                        `<span class="g-branch">${branch}</span>`,
                                        `<span class="g-mcode">${sku}</span>`,
                                        `<span class="g-brand">${brand}</span>`,
                                        `<span class="g-mname">${mname}</span>`,
                                        `<input type="text" class="form-control form-control-sm g-serial_number" data-row="${rowNo}">`
                                    ]);

                                    rowNo++;
                                }
                            } else {
                                for (let i = 1; i <= neededQty; i++) {
                                    serializedTable.row.add([
                                        `<span class="row_no">${rowNo}</span>`,
                                        `<span class="g-branch">${branch}</span>`,
                                        `<span class="g-mcode">${sku}</span>`,
                                        `<span class="g-brand">${brand}</span>`,
                                        `<span class="g-mname">${mname}</span>`,
                                        `<input type="text" class="form-control form-control-sm g-serial_number" data-row="${rowNo}" disabled value="Not applicable">`
                                    ]);
                                    rowNo++;
                                }
                            }

                        });

                    } else {
                        // fallback - shouldn't normally hit this since 'not bundled' still returns a components array
                        Swal.fire({ icon: 'error', title: 'Unable to process bundle', text: response.message || 'Unable to process bundle.' });
                    }

                    serializedTable.draw();
                    $('#serialized_modal').modal('show');

                    setTimeout(function() {
                        $('#serialized_table tbody .g-serial_number').first().focus();
                    }, 300);
                }
            })
        });

        $(document).on('click', '#save_sn_btn', function() {

            var data = getSerializedRows();
            $.ajax({
                url: "{{ route('add_serialized_items') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    serials: data
                },
                success: function(res) {
                    $('#serialized_modal').modal('hide');
                    Swal.fire({
                        title: "Success!",
                        text: res.message || "",
                        icon: "success",
                        confirmButtonText: "OK",
                        width: '400px',
                        padding: '2rem',
                        customClass: {
                            confirmButton: 'btn btn-outline-dark btn-sm px-4',
                            title: 'fs-4',
                            htmlContainer: 'fs-6'
                        },
                        buttonsStyling: false,
                    }).then(function() {
                        $('#serialized_table').DataTable().ajax.reload(null, false);
                        $('#inventory_table').DataTable().ajax.reload(null, false);
                    });
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                    Swal.fire({
                        title: "Error!",
                        text: msg,
                        icon: "error",
                        confirmButtonText: "OK",
                        width: '400px',
                        padding: '2rem',
                        customClass: {
                            confirmButton: 'btn btn-outline-dark btn-sm px-4',
                            title: 'fs-4',
                            htmlContainer: 'fs-6'
                        },
                        buttonsStyling: false,
                    });
                }
            });
        });
    </script>
@endsection
