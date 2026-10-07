@extends('layout.app')
@section('title', 'RS Summary')

@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
    </style>
    <style>
        .form-panel {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 1.5rem;
        }

        .form-panel h5 {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        .row-field {
            display: flex;
            align-items: center;
            margin-bottom: 0.3rem;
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

        table.item-table {
            font-size: 0.85rem;
        }

        table.item-table th {
            background: #f8f9fa;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        table.item-table td {
            height: 42px;
        }

        .select2-container--default .select2-selection--single {
            width: 32px;
            height: 32px;
            border: 1px solid #000000 !important;
            border-radius: .5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            padding: 0;
        }

        /* Hide the selected text — we only want the icon to show */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            display: none !important;
        }

        /* Center the chevron arrow inside the square */
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            position: static !important;
            height: auto;
            width: auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #000000 transparent transparent transparent !important;
            border-style: solid;
            border-width: 5px 4px 0 4px;
            width: 0;
            height: 0;
            margin: 0;
            font-size: 0;
            line-height: 0;
            color: transparent;
        }

        /* Make sure the native <select> underneath is never visible */
        .select2-container--default .select2-selection--single select {
            display: none !important;
        }

        /* Widen the dropdown panel so search + results are readable, even though trigger is tiny */
        .select2-container {
            width: 32px !important;
            position: relative;
        }

        .select2-dropdown {
            width: 260px !important;
            max-width: calc(100vw - 20px) !important;
        }

        /*
                                                                                                                    .select2-container .select2-dropdown {
                                                                                                                        left: auto !important;
                                                                                                                        right: 0 !important;
                                                                                                                    } */

        @media (min-width: 768px) {
            .select2-container .select2-dropdown {
                left: auto !important;
                right: 0 !important;
            }
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #ffffff;
            border-radius: .200rem;
            padding: 4px 8px;
            outline: none;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #020202;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
            outline: none;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Picking Process</b>
    </div>

    <div class="mb-2">
        <button type="button" class="btn btn-outline-dark btn-sm" id="save_rs_btn">Save Record</button>
        <button type="button" class="btn btn-outline-dark btn-sm" id="clear_btn">Clear Fields</button>
    </div>

    <div class="row">
        <!-- Column 1 -->
        <div class="col-md-4">
            <div class="row-field">
                <label>RS No:</label>
                <select class="form-select" id="rs_no">
                    <option selected>Select RS No</option>
                    @foreach ($rs_no as $rsno)
                        <option>{{ str_pad($rsno->rs_no, 2, '0', STR_PAD_LEFT) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row-field">
                <label for="tdate">Date:</label>
                <input type="text" class="form-control form-control-sm" id="tdate">
            </div>
            <div class="row-field">
                <label for="source">Ship from:</label>
                <input class="form-control" id="source">
                </input>
            </div>
            <div class="row-field">
                <label for="destination">Ship to:</label>
                <input class="form-control" id="destination">
                </input>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="col-md-4">
            <div class="row-field">
                <label for="rsType">RS Type:</label>
                <input type="text" class="form-control" id="rs_type" placeholder="Enter RS type" disabled>
            </div>
            <div class="row-field">
                <label for="discount">Discount:</label>
                <input type="text" class="form-control" id="discount" placeholder="Enter discount"disabled>
            </div>

            <div class="row-field">
                <label for="terms">Terms:</label>
                <input type="text" class="form-control" id="terms" placeholder="Enter terms"disabled>
            </div>
            <div class="row-field">
                <label for="address">Address:</label>
                <input type="text" class="form-control" id="address" placeholder="Enter address"disabled>
            </div>
        </div>

        <!-- Column 3 -->
        <div class="col-md-4">
            <div class="row-field">
                <label for="buyercode">Buyer Code:</label>
                <input type="text" class="form-control" id="buyer_code" placeholder="Enter buyer code"disabled>
            </div>

            <div class="row-field">
                <label for="customerName">Customer:</label>
                <input type="text" class="form-control" id="customer_name" placeholder="Enter customer name"disabled>
            </div>

            <div class="row-field">
                {{-- TODO: requestor dapat lalabas dito --}}
                <label for="coor">Coor:</label>
                <input type="text" class="form-control" id="coor" placeholder="Enter coor"disabled>
            </div>
            <div class="row-field">
                <label for="reference">Reference:</label>
                <input type="text" class="form-control" id="reference" placeholder="Enter reference"disabled>

            </div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 me-3 mt-2">
        <span class="me-1 text-muted" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i> Please enter
            the quantity and unit prices for each item in the space provided in the item table below.</span>
    </div>
    <div class="d-flex justify-content-between align-items-center  mb-2">
        <span class="mb-0">Item Table</span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered item-table mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th style="width: 10%;">MCode</th>
                    <th>Model Name</th>
                    <th>Free Guide</th>
                    <!-- <th style="width: 10%;">Box No</th> -->
                    <th style="width: 75px; min-width: 75px;">Qty</th>
                    <th style="width: 75px; min-width: 75px;">Final Qty</th>
                    <th style="width: 100px; min-width: 100px;">Unit Price</th>
                    <th style="width: 100px; min-width: 100px;">Serial No</th>
                </tr>
            </thead>
            <tbody id="itemTableBody">
                <!-- <tr>
                                                                                                                                <td class="row_no">1</td>
                                                                                                                                <td>
                                                                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                                                                        <span class="mcode_display text-truncate" style="max-width:150px;"></span>
                                                                                                                                        <select class="mcode_select"></select>
                                                                                                                                    </div>
                                                                                                                                </td>
                                                                                                                                <td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>
                                                                                                                                <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>
                                                                                                                                <td style="width: 100px; min-width: 100px;">
                                                                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                                                                        <input class="form-control form-control-sm " value="Box 1"></input>

                                                                                                                                        <button class="btn btn-outline-dark btn-sm ms-2">
                                                                                                                                            <i class="bi bi-plus"></i>
                                                                                                                                        </button>
                                                                                                                                    </div>
                                                                                                                                </td>
                                                                                                                                <td><input type="text" class="form-control form-control-sm d-qty"></td>
                                                                                                                                <td><input type="text" class="form-control form-control-sm border-0 d-unit_price" readonly></td>
                                                                                                                            </tr> -->
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="rs_serialized_modal" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rs_itemized_modal_label">Item Serialization</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding-left: 30px !important;">
                    <div class="d-flex align-items-center gap-2 me-3 mt-2">
                        <span class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Scan
                            or insert the SN of each item one at a time. Before scanning, make sure the item you are
                            scanning
                            matches the <strong>MCode</strong> indicated in the table below.</span>
                    </div>
                    <br>
                    <div class="table-responsive">
                        <span>Serial No. Table</span>
                        <table class="table table-bordered" id="rs_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2" style="width: 5%;">No</th>
                                    <th class="p-2" style="width: 10%;">MCode</th>
                                    <th class="p-2">Serial No</th>
                                </tr>
                            </thead>
                            <tbody id="rs_serialized_body"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"
                        id="close_btn">Close</button>
                    <button type="button" class="btn btn-outline-dark btn-sm" id="save_sn_btn">Save</button>
                </div>
            </div>
        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- <script>
        function refreshSNBtnColor(rs_no) {

            $.ajax({
                url: "{{ route('get_rs_data_for_picking') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rs_no: rs_no
                },
                success: function(response) {

                    $.each(response.rs_itemized, function(index, item) {

                        var $btn = $('.serial_btn[data-mcode="' + item.mcode + '"]');

                        if (parseInt(item.serialized_count) > 0) {

                            $btn
                                .removeClass('btn-outline-dark')
                                .addClass('btn-success');

                        } else {

                            $btn
                                .removeClass('btn-success')
                                .addClass('btn-outline-dark');

                        }

                    });

                },
                error: function(xhr) {
                    console.error(
                        'Failed to refresh serialized button colors:',
                        xhr.responseText
                    );
                }
            });
        }

        function getItemRows() {
            var rows = [];
            $('#itemTableBody tr').each(function() {
                    var $row = $(this);
                    rows.push({
                        mcode: $row.find('.mcode_display').text().trim(),
                        model_name: $row.find('.d-model-name').val(),
                        free_guide: $row.find('.d-free-guide').val(),
                        qty: $row.find('.d-qty').val(),
                        unit_price: $row.find('.d-unit_price').val(),
                        srp: $row.find('.d-srp').val(),
                        lc: $row.find('.d-lc').val(),
                        wa: $row.find('.d-wa').val(),
                        ap: $row.find('.d-ap').val(),

                    });

                },
                error: function(xhr) {
                    console.error(
                        'Failed to refresh serialized button colors:',
                        xhr.responseText
                    );
                }
            });
        }

        function getItemRows() {
            var rows = [];
            $('#itemTableBody tr').each(function() {
                        var $row = $(this);
                        rows.push({
                            mcode: $row.find('.mcode_display').text().trim(),
                            fqty: $row.find('.d-fqty').val(),

                        });
                        return rows;
                    }

                    function getSerializedRows() {

                        var rows = [];

                        serializedTable.rows().every(function() {

                            var $row = $(this.node());

                            rows.push({
                                mcode: $row.find('.g-mcode').text().trim(),
                                serial_number: $row.find('.g-serial_number').val()?.trim() || '',
                            });
                        });

                        return rows;
                    }

                    function initMcodeSelect($el) {
                        $el.select2({
                            minimumInputLength: 1,
                            dropdownParent: $el.closest('td'),
                            ajax: {
                                url: '/api/dlist/search',
                                dataType: 'json',
                                delay: 250,
                                data: params => ({
                                    q: params.term
                                }),
                                processResults: data => ({
                                    results: data.results
                                })
                            }
                        });

                        $el.on('select2:select', function(e) {
                            var data = e.params.data;
                            var $row = $(this).closest('tr');

                            $row.find('.mcode_display').text(data.text).attr('title', data.text);

                            $row.find('.d-model-name').val(data.model_name ?? '');
                            $row.find('.d-free-guide').val(data.free_guide ?? '');
                            $row.find('.d-srp').val(data.srp ?? '');
                            $row.find('.d-lc').val(data.lc ?? '');
                            $row.find('.d-wa').val(data.wa ?? '');
                            $row.find('.d-ap').val(data.ap ?? '');
                            // d-qty is user-entered, don't touch it here
                        });

                        $el.on('select2:clear', function() {
                            var $row = $(this).closest('tr');
                            $row.find('.mcode_display').text('').attr('title', '');
                            $row.find('.d-model-name, .d-free-guide, .d-srp, .d-lc, .d-wa, .d-ap').val('');
                            // leave d-qty as-is when cleared too, since it's the user's own input
                        });
                    }
                    // initial row
                    initMcodeSelect($('.mcode_select'));

                    $(document).on('change', '#rs_no', function() {
                            var rs_no = $('#rs_no').val();

                            $.ajax({
                                    url: "{{ route('get_rs_data_for_picking') }}",
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        rs_no: rs_no,
                                    },
                                    success: function(response) {
                                        $('#tdate').val(response.rs_data.tdate);
                                        $('#source').val(response.rs_data.source);
                                        $('#destination').val(response.rs_data.destination);
                                        $('#doc_ref').val('RS#' + rs_no);
                                        $('#rs_type').val(response.rs_data.rs_type);
                                        $.ajax({
                                            url: "{{ route('get_rs_data_for_picking') }}",
                                            type: "POST",
                                            data: {
                                                _token: "{{ csrf_token() }}",
                                                rs_no: rs_no,
                                            },
                                            success: function(response) {
                                                $('#tdate').val(response.rs_data.tdate);
                                                $('#source').val(response.rs_data.source);
                                                $('#destination').val(response.rs_data.destination);
                                                $('#doc_ref').val('RS#' + rs_no);
                                                $('#rs_type').val(response.rs_data.rs_type);
                                                $('#coor').val(response.rs_data.coor)

                                                // Clear existing rows first
                                                $('#itemTableBody').empty();


                                                // Loop through items and build rows
                                                $.each(response.rs_itemized, function(index, item) {
                                                    const serialBtnClass = parseInt(item
                                                            .serialized_count) > 0 ?
                                                        'btn-success' :
                                                        'btn-outline-dark';

                    const row = `
                    <tr>
                        <td class="row_no">${index + 1}</td>
                        <td>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="mcode_display text-truncate" style="max-width:150px;">${item.mcode}</span>
                            </div>
                        </td>
                        <td><input type="text" class="form-control form-control-sm border-0 d-model-name" value="${item.model_name ?? ''}" readonly></td>
                        <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" value="${item.free_guide ?? ''}" readonly></td>
                        
                        <td><input type="text" class="form-control form-control-sm border-0 d-qty" value="${item.qty ?? ''}"></td>
                        <td><input type="text" class="form-control form-control-sm border-0 d-fqty" value="${item.final_qty ?? 0}"></td>
                        <td><input type="text" class="form-control form-control-sm border-0 d-unit_price" value="${item.unit_price ?? ''}" readonly></td>
                        <td><button class="btn ${serialBtnClass} btn-sm serial_btn" data-id="${index + 1}" data-mcode="${item.mcode}">Serialized</button></td>
                    </tr>
                `;
                    $('#itemTableBody').append(row);
                });

                                            },
                                            error: function(xhr) {
                                                console.error('Save failed:', xhr.responseText);
                                            }
                                        })
                                    });


                                var serializedTable = $('#rs_serialized_table').DataTable({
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
                                            width: '10%'
                                        },
                                        {
                                            targets: 2,
                                            width: '85%'
                                        }
                                    ],

                                    language: {
                                        emptyTable: "No serial numbers scanned yet."
                                    }
                                });
                            });
                    }


                    $(document).on('click', '.serial_btn', function() {

                        // Get values
                        var mcode = $(this).data('mcode');
                        var fqty = parseInt(
                            $(this).closest('tr').find('.d-fqty').val()
                        ) || 0;

                        // Clear existing DataTable rows
                        serializedTable.clear();

                        // Add rows based on FQty
                        for (let i = 1; i <= fqty; i++) {

                            serializedTable.row.add([
                                `<span class="row_no">${i}</span>`,

                                `<span class="g-mcode">${mcode}</span>`,

                                `<input type="text"
                                        class="form-control form-control-sm g-serial_number"
                                        data-row="${i}">`
                            ]);
                        }

                        // Render table
                        serializedTable.draw();

                        // Show modal
                        $('#rs_serialized_modal').modal('show');

                        // Focus first Serial No input
                        setTimeout(function() {
                            $('#rs_serialized_table tbody .g-serial_number')
                                .first()
                                .focus();
                        }, 300);
                    });

                    $(document).on('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();

                            const focusable = $('input, select, textarea, button, a[href]')
                                .filter(':visible:not([disabled])');

                            const index = focusable.index(document.activeElement);

                            if (index >= 0 && index < focusable.length - 1) {
                                focusable.eq(index + 1).focus();
                            }
                        }
                    });

                    $(document).on('click', '#save_sn_btn', function() {
                        var rs_serialized = getSerializedRows();
                        var rs_no = $('#rs_no').val();
                        Swal.fire({
                            title: "Are you sure?",
                            text: "Press 'Yes' to proceed",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonText: "Yes",
                            cancelButtonText: "Cancel",
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            width: '400px',
                            padding: '2rem',
                            customClass: {
                                confirmButton: 'btn btn-outline-dark btn-sm px-4',
                                cancelButton: 'btn btn-danger btn-sm px-4',
                                actions: 'gap-2',
                                title: 'fs-4',
                                htmlContainer: 'fs-6'
                            },
                            buttonsStyling: false,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ route('save_rs_serialized_data') }}",
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        rs_no: rs_no,
                                        rs_serialized: rs_serialized
                                    },
                                    success: function(response) {
                                        refreshSNBtnColor(rs_no);
                                        $('#rs_serialized_modal').modal('hide');
                                        Swal.fire({
                                            title: "Success!",
                                            text: "Serialized Number saved!",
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
                                        });

                                        // e.g. alert('Requisition saved successfully!');
                                    },
                                    error: function(xhr) {
                                        console.error('Save failed:', xhr.responseText);
                                    }
                                })
                            }
                        });
                    });

                    $(document).on('click', '#save_rs_btn', function() {
                        var rs_no = $('#rs_no').val();
                        var rs_itemized = getItemRows();
                        console.log(rs_itemized);
                        Swal.fire({
                            title: "Are you sure?",
                            text: "Press 'Yes' to proceed",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonText: "Yes",
                            cancelButtonText: "Cancel",
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            width: '400px',
                            padding: '2rem',
                            customClass: {
                                confirmButton: 'btn btn-outline-dark btn-sm px-4',
                                cancelButton: 'btn btn-danger btn-sm px-4',
                                actions: 'gap-2',
                                title: 'fs-4',
                                htmlContainer: 'fs-6'
                            },
                            buttonsStyling: false,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "{{ route('save_final_qty') }}",
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        rs_no: rs_no,
                                        rs_itemized: rs_itemized
                                    },
                                    success: function(response) {
                                        Swal.fire({
                                            title: "Success!",
                                            text: "Serialized Number saved!",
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
                                        });

                                        // e.g. alert('Requisition saved successfully!');
                                    },
                                    error: function(xhr) {
                                        console.error('Save failed:', xhr.responseText);
                                    }
                                })
                            }
                        });
                    })

                    // $('#itemTableBody').on('click', '.btn-add-box', function() {
                    //     const $currentRow = $(this).closest('tr');
                    //     const $newRow = $currentRow.clone();

                    //     // Clear/reset fields that shouldn't just be duplicated verbatim
                    //     $newRow.find('.d-qty').val('');
                    //     $newRow.find('.d-fqty').val('');


                    $(document).on('click', '.serial_btn', function() {

                        // Get values
                        var mcode = $(this).data('mcode');
                        var fqty = parseInt(
                            $(this).closest('tr').find('.d-fqty').val()
                        ) || 0;

                        // Clear existing DataTable rows
                        serializedTable.clear();

                        // Add rows based on FQty
                        for (let i = 1; i <= fqty; i++) {

                            serializedTable.row.add([
                                `<span class="row_no">${i}</span>`,

                                `<span class="g-mcode">${mcode}</span>`,

                                `<input type="text"
                                        class="form-control form-control-sm g-serial_number"
                                        data-row="${i}">`
                            ]);
                        }

                        // Render table
                        serializedTable.draw();

                        // Show modal
                        $('#rs_serialized_modal').modal('show');

                        // Focus first Serial No input
                        setTimeout(function() {
                            $('#rs_serialized_table tbody .g-serial_number')
                                .first()
                                .focus();
                        }, 300);
                    });

                    $(document).on('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();

                            const focusable = $('input, select, textarea, button, a[href]')
                                .filter(':visible:not([disabled])');

                            const index = focusable.index(document.activeElement);

                            if (index >= 0 && index < focusable.length - 1) {
                                focusable.eq(index + 1).focus();
                            }
                        }
                    });

                    $(document).on('click', '#save_sn_btn', function() {
                        var rs_serialized = getSerializedRows();
                        var rs_itemized = getItemRows();
                        var rs_no = $('#rs_no').val();
                        Swal.fire({
                            title: "Are you sure?",
                            text: "Press 'Yes' to proceed",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonText: "Yes",
                            cancelButtonText: "Cancel",
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            width: '400px',
                            padding: '2rem',
                            customClass: {
                                confirmButton: 'btn btn-outline-dark btn-sm px-4',
                                cancelButton: 'btn btn-danger btn-sm px-4',
                                actions: 'gap-2',
                                title: 'fs-4',
                                htmlContainer: 'fs-6'
                            },
                            buttonsStyling: false,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Loading

                                // Swal.fire({
                                //     title: 'Loading',
                                //     text: "Submitting request, please wait..",
                                //     allowOutsideClick: false,
                                //     allowEscapeKey: false,
                                //     width: '400px',
                                //     padding: '2rem',
                                //     customClass: {
                                //         title: 'fs-4', // 👈
                                //     },
                                //     didOpen: () => {
                                //         Swal.showLoading();
                                //     }
                                // });

                                $.ajax({
                                    url: "{{ route('save_rs_serialized_data') }}",
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        rs_no: rs_no,
                                        rs_itemized: rs_itemized,
                                        rs_serialized: rs_serialized
                                    },
                                    success: function(response) {
                                        refreshSNBtnColor(rs_no);
                                        $('#rs_serialized_modal').modal('hide');
                                        Swal.fire({
                                            title: "Success!",
                                            text: "Serialized Number saved!",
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
                                        });

                                        // e.g. alert('Requisition saved successfully!');
                                    },
                                    error: function(xhr) {
                                        console.error('Save failed:', xhr.responseText);
                                    }
                                })
                            }
                        });
                    });

                    // $('#itemTableBody').on('click', '.btn-add-box', function() {
                    //     const $currentRow = $(this).closest('tr');
                    //     const $newRow = $currentRow.clone();

                    //     // Clear/reset fields that shouldn't just be duplicated verbatim
                    //     $newRow.find('.d-qty').val('');
                    //     $newRow.find('.d-fqty').val('');


                    //     // Show the remove (minus) button on the new row
                    //     $newRow.find('.btn-remove-box').removeClass('d-none');

                    //     $currentRow.after($newRow);
                    //     renumberRows();
                    // });

                    // $('#itemTableBody').on('click', '.btn-remove-box', function() {
                    //     $(this).closest('tr').remove();
                    //     renumberRows();
                    // });

                    // function renumberRows() {
                    //     // Renumber the leftmost "row_no" column sequentially
                    //     $('#itemTableBody tr').each(function(i) {
                    //         $(this).find('.row_no').text(i + 1);
                    //     });

                    //     // Group rows by mcode (same item) and renumber their "Box X" labels within that group
                    //     // const groups = {};
                    //     // $('#itemTableBody tr').each(function() {
                    //     //     const mcode = $(this).data('mcode');
                    //     //     if (!groups[mcode]) groups[mcode] = [];
                    //     //     groups[mcode].push(this);
                    //     // });

                    //     // Object.values(groups).forEach(rows => {
                    //     //     rows.forEach((row, i) => {
                    //     //         $(row).find('.d-box-input').val('Box ' + (i + 1));
                    //     //     });
                    //     // });
                    //     // <td>
                    //     //                     <div class="d-flex justify-content-between align-items-center">
                    //     //                         <input class="form-control form-control-sm d-box-input" value="Box ${index + 1}">
                    //     //                         <button class="btn btn-outline-dark btn-sm ms-2 btn-add-box" type="button">
                    //     //                             <i class="bi bi-plus"></i>
                    //     //                         </button>
                    //     //                         <button class="btn btn-outline-danger btn-sm ms-1 btn-remove-box d-none" type="button">
                    //     //                             <i class="bi bi-dash"></i>
                    //     //                         </button>
                    //     //                     </div>
                    //      //               </td>
                    // }
    </script> --}}

    {{-- ! FIX BY FRIAN --}}
    <script>
        var serializedTable;

        $(function() {
            // Init DataTable ONCE, not on every RS change
            serializedTable = $('#rs_serialized_table').DataTable({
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
                        width: '10%'
                    },
                    {
                        targets: 2,
                        width: '85%'
                    }
                ],
                language: {
                    emptyTable: "No serial numbers scanned yet."
                }
            });

            // initial row
            initMcodeSelect($('.mcode_select'));
        });

        function refreshSNBtnColor(rs_no) {
            $.ajax({
                url: "{{ route('get_rs_data_for_picking') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rs_no: rs_no
                },
                success: function(response) {
                    $.each(response.rs_itemized, function(index, item) {
                        var $btn = $('.serial_btn[data-mcode="' + item.mcode + '"]');
                        if (parseInt(item.serialized_count) > 0) {
                            $btn.removeClass('btn-outline-dark').addClass('btn-success');
                        } else {
                            $btn.removeClass('btn-success').addClass('btn-outline-dark');
                        }
                    });
                },
                error: function(xhr) {
                    console.error('Failed to refresh serialized button colors:', xhr.responseText);
                }
            });
        }

        function getItemRows() {
            var rows = [];
            $('#itemTableBody tr').each(function() {
                var $row = $(this);
                rows.push({
                    mcode: $row.find('.mcode_display').text().trim(),
                    model_name: $row.find('.d-model-name').val(),
                    free_guide: $row.find('.d-free-guide').val(),
                    qty: $row.find('.d-qty').val(),
                    fqty: $row.find('.d-fqty').val(),
                    unit_price: $row.find('.d-unit_price').val(),
                    srp: $row.find('.d-srp').val(),
                    lc: $row.find('.d-lc').val(),
                    wa: $row.find('.d-wa').val(),
                    ap: $row.find('.d-ap').val(),
                });
            });
            return rows;
        }

        function getSerializedRows() {
            var rows = [];
            serializedTable.rows().every(function() {
                var $row = $(this.node());
                rows.push({
                    mcode: $row.find('.g-mcode').text().trim(),
                    serial_number: $row.find('.g-serial_number').val()?.trim() || '',
                });
            });
            return rows;
        }

        function initMcodeSelect($el) {
            $el.select2({
                minimumInputLength: 1,
                dropdownParent: $el.closest('td'),
                ajax: {
                    url: '/api/dlist/search',
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term
                    }),
                    processResults: data => ({
                        results: data.results
                    })
                }
            });

            $el.on('select2:select', function(e) {
                var data = e.params.data;
                var $row = $(this).closest('tr');

                $row.find('.mcode_display').text(data.text).attr('title', data.text);
                $row.find('.d-model-name').val(data.model_name ?? '');
                $row.find('.d-free-guide').val(data.free_guide ?? '');
                $row.find('.d-srp').val(data.srp ?? '');
                $row.find('.d-lc').val(data.lc ?? '');
                $row.find('.d-wa').val(data.wa ?? '');
                $row.find('.d-ap').val(data.ap ?? '');
                // d-qty is user-entered, don't touch it here
            });

            $el.on('select2:clear', function() {
                var $row = $(this).closest('tr');
                $row.find('.mcode_display').text('').attr('title', '');
                $row.find('.d-model-name, .d-free-guide, .d-srp, .d-lc, .d-wa, .d-ap').val('');
                // leave d-qty as-is when cleared too
            });
        }

        $(document).on('change', '#rs_no', function() {
            var rs_no = $('#rs_no').val();

            $.ajax({
                url: "{{ route('get_rs_data_for_picking') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rs_no: rs_no,
                },
                success: function(response) {
                    $('#tdate').val(response.rs_data.tdate);
                    $('#source').val(response.rs_data.source);
                    $('#destination').val(response.rs_data.destination);
                    $('#doc_ref').val('RS#' + rs_no);
                    $('#rs_type').val(response.rs_data.rs_type);
                    $('#coor').val(response.rs_data.coor);

                    // Clear existing rows first
                    $('#itemTableBody').empty();

                    // Loop through items and build rows
                    $.each(response.rs_itemized, function(index, item) {
                        const serialBtnClass = parseInt(item.serialized_count) > 0 ?
                            'btn-success' : 'btn-outline-dark';

                        const row = `
                        <tr>
                            <td class="row_no">${index + 1}</td>
                            <td>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="mcode_display text-truncate" style="max-width:150px;">${item.mcode}</span>
                                </div>
                            </td>
                            <td><input type="text" class="form-control form-control-sm border-0 d-model-name" value="${item.model_name ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" value="${item.free_guide ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm border-0 d-qty" value="${item.qty ?? ''}"></td>
                            <td><input type="text" class="form-control form-control-sm border-0 d-fqty"></td>
                            <td><input type="text" class="form-control form-control-sm border-0 d-unit_price" value="${item.unit_price ?? ''}" readonly></td>
                            <td><button class="btn ${serialBtnClass} btn-sm serial_btn" data-id="${index + 1}" data-mcode="${item.mcode}">Serialized</button></td>
                        </tr>
                    `;
                        $('#itemTableBody').append(row);
                    });
                },
                error: function(xhr) {
                    console.error('Save failed:', xhr.responseText);
                }
            });
        });

        $(document).on('click', '.serial_btn', function() {
            var mcode = $(this).data('mcode');
            var fqty = parseInt($(this).closest('tr').find('.d-fqty').val()) || 0;

            serializedTable.clear();

            for (let i = 1; i <= fqty; i++) {
                serializedTable.row.add([
                    `<span class="row_no">${i}</span>`,
                    `<span class="g-mcode">${mcode}</span>`,
                    `<input type="text" class="form-control form-control-sm g-serial_number" data-row="${i}">`
                ]);
            }

            serializedTable.draw();
            $('#rs_serialized_modal').modal('show');

            setTimeout(function() {
                $('#rs_serialized_table tbody .g-serial_number').first().focus();
            }, 300);
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const focusable = $('input, select, textarea, button, a[href]')
                    .filter(':visible:not([disabled])');
                const index = focusable.index(document.activeElement);
                if (index >= 0 && index < focusable.length - 1) {
                    focusable.eq(index + 1).focus();
                }
            }
        });

        $(document).on('click', '#save_sn_btn', function() {
            // alert('wew')
            // return
            var rs_serialized = getSerializedRows();
            var rs_itemized = getItemRows();
            var rs_no = $('#rs_no').val();

            Swal.fire({
                title: "Are you sure?",
                text: "Press 'Yes' to proceed",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                width: '400px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-outline-dark btn-sm px-4',
                    cancelButton: 'btn btn-danger btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('save_rs_serialized_data') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            rs_no: rs_no,
                            rs_itemized: rs_itemized,
                            rs_serialized: rs_serialized
                        },
                        success: function(response) {
                            refreshSNBtnColor(rs_no);
                            $('#rs_serialized_modal').modal('hide');
                            Swal.fire({
                                title: "Success!",
                                text: "Serialized Number saved!",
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
                            });
                        },
                        error: function(xhr) {
                            console.error('Save failed:', xhr.responseText);
                        }
                    });
                }
            });
        });

        $(document).on('click', '#save_rs_btn', function() {
            var rs_no = $('#rs_no').val();
            var rs_itemized = getItemRows();

            Swal.fire({
                title: "Are you sure?",
                text: "Press 'Yes' to proceed",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                width: '400px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-outline-dark btn-sm px-4',
                    cancelButton: 'btn btn-danger btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('save_final_qty') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            rs_no: rs_no,
                            rs_itemized: rs_itemized,
                            picker: "{{ Auth::user()->name }}"
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Success!",
                                text: "Final Qty saved!",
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
                            });
                        },
                        error: function(xhr) {
                            console.error('Save failed:', xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
@endsection
