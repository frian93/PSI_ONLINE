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
            border: 1px solid #ced4da;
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
            border-color: #888 transparent transparent transparent;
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

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #ced4da;
            border-radius: .200rem;
            padding: 4px 8px;
            outline: none;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #020202;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
            outline: none;
        }

        @page {
            size: legal;
            margin-top: 0.25in;
            margin-right: 0.5in;
            margin-bottom: 0.5in;
            margin-left: 0.5in;
        }

        table thead tr th {
            border: 1px solid #c6c7c8 !important;
        }

        .table>:not(caption):not(thead)>*>* {
            padding: .3rem .5rem !important;
        }
    </style>

    <style>
        /* for final qty in itemTableBody */
        .d-fqty {
            background-color: #fff8db !important;
            border: 1px solid #e0a800 !important;
            font-weight: 600;
            cursor: text;
            transition: all 0.2s ease;
        }

        .d-fqty:focus {
            background-color: #fff !important;
            border: 2px solid #0d6efd !important;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.3);
            outline: none;
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Stock Transfer Form</b>
    </div>

    <div class="mb-4">
        <button type="button" class="btn btn-dark btn-sm" id="save_ts_btn" hidden>Save Record</button>
        <button type="button" class="btn btn-dark btn-sm" id="save_draft_btn">Save As Draft</button>
        <button type="button" class="btn btn-dark btn-sm" id="save_intransit_btn">In Transit</button>

        <button type="button" class="btn btn-dark btn-sm" id="print_ts_btn">Print Record</button>
        <button type="button" class="btn btn-dark btn-sm" id="clear_btn">Clear Fields</button>
    </div>

    <div class="row mb-2">
        <!-- Column 1 -->
        <div class="col-md-3">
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
                <input type="date" class="form-control" id="tdate">
            </div>
            <div class="row-field">
                <label for="source">Ship From:</label>
                <input class="form-control" id="source">
                </input>
            </div>
            <div class="row-field">
                <label for="destination">Ship To:</label>
                <input class="form-control" id="destination">
                </input>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="col-md-3">
            <div class="row-field" hidden>
                <label for="rs_id">RS ID:</label>
                <input type="text" class="form-control" id="rs_id">
            </div>

            <div class="row-field">
                <label for="ts_no">Doc ID:</label>
                {{-- <b id="ts_no">63845</b> --}}
                <input type="text" class="form-control" id="ts_no">

            </div>
            <div class="row-field">
                <label for="discount">Doc Ref:</label>
                <input type="text" class="form-control" id="doc_ref">
            </div>

            <div class="row-field">
                <label for="terms">Remarks:</label>
                <input type="text" class="form-control" id="remarks">
            </div>
            <!-- <div class="row-field">
                                                                                                                                                                                                                                                                                                                                                                                                                                                <label for="address">Address:</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                                <input type="text" class="form-control" id="address">
                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
        </div>

        <!-- Column 3 -->
        <div class="col-md-3">
            <div class="row-field">
                <label for="buyercode">Prepared By:</label>
                <input type="text" class="form-control" id="prepared_by" readonly>
                <input type="text" class="form-control" id="prepared_by_id" hidden>
            </div>

            <div class="row-field">
                <label for="coor">Approved By:</label>
                <input type="text" class="form-control" id="approved_by" readonly>
                <input type="text" class="form-control" id="approved_by_id" hidden>
            </div>
            {{-- dropdown --}}
            {{-- <div class="row-field">
                <label for="customerName">Picked By</label>
                <input type="text" class="form-control" id="picked_by">
            </div>

            <div class="row-field">
                <label for="reference">Packed By</label>
                <input type="text" class="form-control" id="packed_by">
            </div> --}}

            <div class="row-field">
                <label for="picked_by">Picked By:</label>
                <select class="form-control" id="picked_by" name="picked_by">
                    <option value="">Select Picked By</option>
                    @foreach ($warehouse_emp as $warehouse_emps)
                        <option value="{{ $warehouse_emps->id }}">
                            {{ $warehouse_emps->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row-field"> <label for="packed_by">Packed By:</label>
                <select class="form-control" id="packed_by" name="packed_by">
                    <option value="">Select Packed By</option>
                    @foreach ($warehouse_emp as $warehouse_emps)
                        <option value="{{ $warehouse_emps->id }}">
                            {{ $warehouse_emps->name }}
                        </option>
                    @endforeach
                </select>
            </div>



        </div>

        {{-- <div class="col-md-3">
            <div class="row-field">
                <label for="buyercode">Checked By</label>
                <input type="text" class="form-control" id="checked_by">
            </div>

            <div class="row-field">
                <label for="customerName">Released By</label>
                <input type="text" class="form-control" id="released_by">
            </div>

            <div class="row-field">
                <label for="coor">Delivered By</label>
                <input type="text" class="form-control" id="delivered_by">
            </div>
            <div class="row-field">
                <label for="reference">Received By</label>
                <input type="text" class="form-control" id="received_by">
            </div>
        </div> --}}


        <div class="col-md-3">
            <div class="row-field">
                <label for="checked_by">Checked By:</label>
                <select class="form-control" id="checked_by" name="checked_by">
                    <option value="">Select Checked By</option>
                    @foreach ($warehouse_emp as $warehouse_emps)
                        <option value="{{ $warehouse_emps->id }}">
                            {{ $warehouse_emps->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row-field">
                <label for="released_by">Released By:</label>
                <select class="form-control" id="released_by" name="released_by">
                    <option value="">Select Released By</option>
                    @foreach ($warehouse_emp as $warehouse_emps)
                        <option value="{{ $warehouse_emps->id }}">
                            {{ $warehouse_emps->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row-field">
                <label for="delivered_by">Delivered By:</label>
                <select class="form-control" id="delivered_by" name="delivered_by">
                    <option value="">Select Delivered By</option>
                    @foreach ($warehouse_emp as $warehouse_emps)
                        <option value="{{ $warehouse_emps->id }}">
                            {{ $warehouse_emps->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row-field">
                <label for="received_by">Received By:</label>
                <select class="form-control" id="received_by" name="received_by">
                    <option value="">Select Received By</option>
                    @foreach ($emp as $emps)
                        <option value="{{ $emps->id }}">
                            {{ $emps->name . ' - ' . $emps->branch }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered item-table mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th style="width: 75px;">BoxNo</th>
                    <th style="width: 15%;">MCode</th>
                    <th>Model Name</th>
                    <th>Free Guide</th>
                    <th style="width: 100px; min-width: 100px;">Qty</th>
                    <th style="width: 100px; min-width: 100px;">Final Qty</th>
                    <th style="width: 100px; min-width: 100px;">Unit Price</th>
                    <th style="width: 100px; min-width: 100px;">SerialNo</th>
                </tr>
            </thead>
            <tbody id="itemTableBody">
            </tbody>
        </table>
    </div>


    <div class="modal fade" id="rs_serialized_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="rs_itemized_modal_label"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="padding-left: 30px !important;">
                    <div class="table-responsive">
                        <span class="mb-2">Serial No. Table</span>

                        <table class="table table-bordered" id="rs_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2">No</th>
                                    <th class="p-2">RS ID</th>
                                    <th class="p-2">RS No</th>
                                    <th class="p-2">MCode</th>
                                    <th class="p-2">SerialNo</th>

                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="button" class="btn btn-primary btn-sm" id="save_serialized_btn">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

    <script>
        function FooterHeight() {
            const targetHeight = 500; // total desired height for tbody + tfoot combined
            const $tbody = $('#itemTableBody');
            const $footerRow = $('table.item-table tfoot tr');

            const tbodyHeight = $tbody.outerHeight();
            const remaining = Math.max(targetHeight - tbodyHeight, 0);

            $footerRow.css('height', remaining + 'px');
        }
        var serializedTable;
        let serialized_table_data = [];
        let current_row_no = 0;

        let rs_itemized_data = []; //para makuha data sa table

        function printPdf(url) {
            let iframe = document.getElementById('print-pdf-iframe');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'print-pdf-iframe';
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
            }

            iframe.src = url;
            iframe.onload = function() {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            };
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

        $(document).ready(function() {
            $('#tdate').val(new Date().toISOString().split('T')[0]);
            FooterHeight();
        });

        $(document).on('change', '#rs_no', function() {
            var rs_no = $('#rs_no').val();
            if (!rs_no || rs_no === 'Select RS No') {
                $('#itemTableBody').empty();
                $('#rs_id, #source, #destination, #doc_ref, #prepared_by, #prepared_by_id, #approved_by, #approved_by_id').val('');
                return;
            }

            $.ajax({
                url: "{{ route('get_rs_data') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rs_no: rs_no,
                },
                success: function(response) {
                    $('#source').val(response.rs_data.source);
                    $('#destination').val(response.rs_data.destination);
                    $('#doc_ref').val('RS#' + rs_no);
                    // $('#approved_by').val(response.approved_by.name);
                    // $('#picked_by').val(response.rs_data.picked_by);
                    // $('#prepared_by').val(response.prep_by.name);
                    // console.log(response);
                    // return;
                    $('#rs_id').val(response.rs_data.id);
                    $('#prepared_by').val(response.prepared_by_details?.name || '');
                    $('#prepared_by_id').val(response.prepared_by_details?.id || '');
                    $('#approved_by').val(response.approver_details?.name || '');
                    $('#approved_by_id').val(response.approver_details?.id || '');


                    // Clear existing rows first
                    $('#itemTableBody').empty();



                    // Loop through items and build rows
                    $.each(response.rs_itemized, function(index, item) {
                        const row = `
                            <tr>
                                <td class="row_no">${index + 1}</td>
                                <td><input type="number" class="form-control form-control-sm border-0 d-free-box" value="${item.box_no ?? ''}" ></td>
                                <td>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="mcode_display text-truncate" style="max-width:150px;">${item.mcode}</span>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control form-control-sm border-0 d-model-name" value="${item.model_name ?? ''}" readonly></td>
                                <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" value="${item.free_guide ?? ''}" readonly></td>
                                <td><input type="text" class="form-control form-control-sm border-0 d-qty" value="${item.qty ?? ''}"></td>
                               <td><input type="text" class="form-control form-control-sm d-fqty text-center" value="${item.final_qty ?? ''}" placeholder="Enter Qty"
                                    style="
                                        background-color: #fff8db;
                                        border: 1px solid #e0a800 !important;
                                        border-radius: 5px;
                                        font-weight: 600;
                                        cursor: text; ">
                                </td>
                                <td><input type="text" class="form-control form-control-sm border-0 d-srp" value="${item.unit_price ?? ''}" readonly></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-dark btn-view-sn" data-mcode="${item.mcode}" data-rs-id="${item.rs_id}" data-rs-no="${item.rs_no}">SerialNo</button>
                                </td>
                            </tr>
                        `;

                        //  <td><input type="text" class="form-control form-control-sm border-0 d-fqty" value="${item.final_qty ?? ''}"></td>
                        //  <td><input type="number" class="form-control form-control-sm border-0 d-fqty" value="${item.final_qty ?? ''}"  min="0" max="${item.qty ?? 0}"> </td>

                        $('#itemTableBody').append(row);
                        FooterHeight();
                    });

                    rs_itemized_data = response.rs_itemized;

                },
                error: function(xhr) {
                    $('#itemTableBody').empty();
                    Swal.fire('Unable to load RS', xhr.responseJSON?.message || 'This RS could not be loaded for TS processing.', 'error');
                }
            })
        });

        $(document).on('click', '#print_ts_btn', function() {
            var ts_no = $('#ts_no').text();
            var rs_no = $('#rs_no').val();
            var tdate = $('#tdate').val();
            var prepared_by = $('#prepared_by').val();
            var approved_by = $('#approved_by').val();
            var picked_by = $('#picked_by').val();
            var released_by = $('#released_by').val();
            var checked_by = $('#checked_by').val();
            var delivered_by = $('#delivered_by').val()
            var received_by = $('#received_by').val();

            $.ajax({
                url: "{{ route('print_ts') }}",
                type: "POST",
                data: {
                    ts_no: ts_no,
                    rs_no: rs_no,
                    tdate: tdate,
                    prepared_by: prepared_by,
                    approved_by: approved_by,
                    picked_by: picked_by,
                    released_by: released_by,
                    checked_by: checked_by,
                    delivered_by: delivered_by,
                    received_by: received_by,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {

                    if (response.success) {
                        printPdf(response.url);
                    } else {
                        alert('Failed to generate PDF.');
                    }
                    // e.g. alert('Requisition saved successfully!');
                },
                error: function(xhr) {
                    console.log("asd");
                }
            });
        });

        $(document).on('click', '.btn-view-sn', function() {

            var mcode = $(this).data('mcode');
            var rs_no1 = $(this).data('rs-no');
            var rs_id1 = $(this).data('rs-id');

            var rs_no = $('#rs_no').val();

            // Get Final Qty from the same table row
            var final_qty = parseInt($(this).closest('tr').find('.d-fqty').val()) || 0;

            if (final_qty < 0) {
                alert('Invalid Final Qty.');
                return;
            }

            if (final_qty === 0) {
                alert('Please enter Final Qty first.');
                return;
            }

            if ($.fn.DataTable.isDataTable('#rs_serialized_table')) {
                $('#rs_serialized_table').DataTable().destroy();
            }

            $('#rs_serialized_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                responsive: true,

                ajax: {
                    url: "/display_serialized_items",
                    type: "GET",
                    data: {
                        rs_no: rs_no,
                        mcode: mcode,
                        rs_no1: rs_no1,
                        rs_id1: rs_id1,
                        final_qty: final_qty
                    },

                    // Make sure the number of displayed rows
                    // matches the Final Qty.
                    dataSrc: function(response) {

                        let existing = response.data ?? response;

                        let rows = [];

                        for (let i = 0; i < final_qty; i++) {

                            rows.push(existing[i] ?? {
                                id: '',
                                rs_id: rs_id1,
                                rs_no: rs_no1,
                                mcode: mcode,
                                serial_number: ''
                            });

                        }

                        return rows;
                    }
                },

                columns: [{
                        data: 'id',
                        defaultContent: ''
                    },
                    {
                        data: 'rs_id'
                    },
                    {
                        data: 'rs_no'
                    },
                    {
                        data: 'mcode'
                    },
                    {
                        data: 'serial_number',
                        render: function(data, type, row) {

                            return `
                        <input type="text"
                            class="form-control form-control-sm serial_number_input"
                            data-id="${row.id ?? ''}"
                            data-rs_id="${row.rs_id}"
                            data-rs_no="${row.rs_no}"
                            data-mcode="${row.mcode}"
                            value="${data ?? ''}"
                            placeholder="Enter Serial Number">
                    `;
                        }
                    }
                ]
            });

            $('#rs_serialized_modal').modal('show');
        });

        //
        // $(document).on('click', '#save_intransit_btn', function() {
        //     // alert();
        //     // console.log(rs_itemized_data);
        //     var rs_no = $('#rs_no').val();
        //     var tdate = $('#tdate').val();
        //     var source = $('#source').val();
        //     var destination = $('#destination').val();
        //     var ts_no = $('#ts_no').val();
        //     var rs_id = $('#rs_id').val();
        //     var doc_ref = $('#doc_ref').val();
        //     var remarks = $('#remarks').val();
        //     var prepared_by_id = $('#prepared_by_id').val();
        //     var approved_by_id = $('#approved_by_id').val();
        //     var picked_by = $('#picked_by').val();
        //     var packed_by = $('#packed_by').val();
        //     var checked_by = $('#checked_by').val();
        //     var released_by = $('#released_by').val();
        //     var delivered_by = $('#delivered_by').val();
        //     var received_by = $('#received_by').val();

        //     // $.each(rs_itemized_data, function(index, item) {
        //     //     console.log('RS No:', item.rs_no);
        //     //     console.log('MCode:', item.mcode);
        //     //     console.log('Model:', item.model_name);
        //     //     console.log('Quantity:', item.qty);
        //     //     console.log('Final Quantity:', item.final_qty);
        //     //     console.log('Unit Price:', item.unit_price);
        //     // });

        //     console.log({
        //         rs_id,
        //         rs_no,
        //         tdate,
        //         source,
        //         destination,
        //         ts_no,
        //         doc_ref,
        //         remarks,
        //         prepared_by_id,
        //         approved_by_id,
        //         picked_by,
        //         packed_by,
        //         checked_by,
        //         released_by,
        //         delivered_by,
        //         received_by
        //     });

        //     let items = [];
        //     $('#itemTableBody tr').each(function() {
        //         let row = $(this);
        //         items.push({
        //             box_no: row.find('td:eq(1) input').val(),
        //             mcode: row.find('.mcode_display').text().trim(),
        //             model_name: row.find('.d-model-name').val(),
        //             free_guide: row.find('td:eq(4) input').val(),
        //             qty: row.find('.d-qty').val(),
        //             final_qty: row.find('.d-fqty').val(),
        //             unit_price: row.find('.d-srp').val(),

        //         });
        //     });


        //     $.ajax({
        //         url: "{{ route('save_intransit_ts') }}",
        //         type: "POST",
        //         data: {
        //             _token: "{{ csrf_token() }}",
        //             rs_itemized: items,
        //             rs_itemized_data,
        //             rs_id,
        //             rs_no,
        //             tdate,
        //             source,
        //             destination,
        //             ts_no,
        //             doc_ref,
        //             remarks,
        //             prepared_by_id,
        //             approved_by_id,
        //             picked_by,
        //             packed_by,
        //             checked_by,
        //             released_by,
        //             delivered_by,
        //             received_by
        //         },
        //         success: function(response) {
        //             console.log('Saved successfully:', response);
        //             alert('Saved successfully!');
        //         },
        //         error: function(xhr) {
        //             console.error('Save failed:', xhr.responseText);
        //         }


        //     })
        // })

        $(document).on('click', '#save_intransit_btn', function() {
            var rs_no = $('#rs_no').val();
            var tdate = $('#tdate').val();
            var source = $('#source').val();
            var destination = $('#destination').val();
            var ts_no = $('#ts_no').val();
            var rs_id = $('#rs_id').val();
            var doc_ref = $('#doc_ref').val();
            var remarks = $('#remarks').val();
            var prepared_by_id = $('#prepared_by_id').val();
            var approved_by_id = $('#approved_by_id').val();
            var picked_by = $('#picked_by').val();
            var packed_by = $('#packed_by').val();
            var checked_by = $('#checked_by').val();
            var released_by = $('#released_by').val();
            var delivered_by = $('#delivered_by').val();
            var received_by = $('#received_by').val();

            // Required fields
            const requiredFields = [{
                    id: '#ts_no',
                    label: 'TS No.'
                },
                {
                    id: '#picked_by',
                    label: 'Picked By'
                },
                {
                    id: '#packed_by',
                    label: 'Packed By'
                },
                {
                    id: '#checked_by',
                    label: 'Checked By'
                },
                {
                    id: '#released_by',
                    label: 'Released By'
                },
                {
                    id: '#delivered_by',
                    label: 'Delivered By'
                },
                {
                    id: '#received_by',
                    label: 'Received By'
                }
            ];

            let missing = [];
            requiredFields.forEach(function(field) {
                let val = $.trim($(field.id).val() || '');
                if (val === '') {
                    missing.push(field);
                    $(field.id).addClass('is-invalid');
                } else {
                    $(field.id).removeClass('is-invalid');
                }
            });

            if (missing.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete details',
                    html: 'Please complete the following before saving:<br><br><b>' +
                        missing.map(f => f.label).join('<br>') + '</b>'
                }).then(function() {
                    $(missing[0].id).focus();
                });
                return;
            }

            // Collect only rows with a Final Qty
            let items = [];
            $('#itemTableBody tr').each(function() {
                let row = $(this);
                let finalQty = $.trim(row.find('.d-fqty').val());

                if (finalQty === '') {
                    return true; // skip blank final qty
                }

                items.push({
                    box_no: row.find('.d-free-box').val(),
                    mcode: row.find('.mcode_display').text().trim(),
                    model_name: row.find('.d-model-name').val(),
                    free_guide: row.find('.d-free-guide').val(),
                    qty: row.find('.d-qty').val(),
                    final_qty: finalQty,
                    unit_price: row.find('.d-srp').val(),
                });
            });

            if (items.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nothing to save',
                    text: 'Please enter a Final Qty for at least one item.'
                });
                return;
            }

            Swal.fire({
                title: 'Save In-Transit?',
                text: items.length + ' item(s) with Final Qty will be saved.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, save it',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (!result.isConfirmed) {
                    return;
                }

                Swal.fire({
                    title: 'Saving...',
                    text: 'Please wait.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('save_intransit_ts') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        rs_itemized: items,
                        rs_itemized_data: rs_itemized_data,
                        rs_id,
                        rs_no,
                        tdate,
                        source,
                        destination,
                        ts_no,
                        doc_ref,
                        remarks,
                        prepared_by_id,
                        approved_by_id,
                        picked_by,
                        packed_by,
                        checked_by,
                        released_by,
                        delivered_by,
                        received_by
                    },
                    success: function(response) {
                        console.log('Saved successfully:', response);
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved!',
                            text: response.message ||
                                'In-transit record saved successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        console.error('Save failed:', xhr.responseText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Save failed',
                            text: (xhr.responseJSON && xhr.responseJSON.message) ?
                                xhr.responseJSON.message :
                                'Something went wrong. Please try again.'
                        });
                    }
                });
            });
        });

        $(document).on('input', '.d-fqty', function() {

            let row = $(this).closest('tr');

            let qty = parseFloat(row.find('.d-qty').val()) || 0;
            let final_qty = parseFloat($(this).val()) || 0;

            if (final_qty > qty) {
                $(this).val(qty);
            }

            if (final_qty < 0) {
                $(this).val(0);
            }
        });

        // $('#save_serialized_btn').on('click', function() {
        //     // alert();
        //     // return

        //     let table = $('#rs_serialized_table').DataTable();

        //     let serializedData = [];

        //     table.rows().every(function() {

        //         let row = this.data();
        //         let input = $(this.node()).find('.serial_number_input');

        //         let serial_number = input.length ?
        //             input.val() :
        //             row.serial_number;

        //         serializedData.push({
        //             id: row.id || null,
        //             rs_id: row.rs_id,
        //             rs_no: row.rs_no,
        //             mcode: row.mcode,
        //             serial_number: serial_number,
        //             final_qty: $('#itemTableBody tr').filter(function() {
        //                 let button = $(this).find('.btn-view-sn');

        //                 return button.data('rs-id') == row.rs_id &&
        //                     button.data('rs-no') == row.rs_no &&
        //                     button.data('mcode') == row.mcode;
        //             }).find('.d-fqty').val(),
        //             final_qty: $('#itemTableBody tr').filter(function() {
        //                 let button = $(this).find('.btn-view-sn');

        //                 return button.data('rs-id') == row.rs_id &&
        //                     button.data('rs-no') == row.rs_no &&
        //                     button.data('mcode') == row.mcode;
        //             }).find('.d-free-box').val(),
        //         });

        //     });

        //     console.log('Total records:', serializedData.length);
        //     console.log(serializedData);

        //     $.ajax({
        //         url: "{{ route('save_serialized') }}",
        //         type: "POST",
        //         data: {
        //             _token: "{{ csrf_token() }}",
        //             serialized_items: serializedData
        //         },

        //         beforeSend: function() {
        //             $('#save_serialized_btn').prop('disabled', true)
        //                 .html('<i class="spinner-border spinner-border-sm"></i> Saving...');
        //         },

        //         success: function(response) {
        //             console.log('Inserted:', response.inserted);
        //             console.log('Updated:', response.updated);
        //             Swal.fire({
        //                 icon: 'success',
        //                 title: 'Success!',
        //                 text: response.message
        //             });

        //             $('#rs_serialized_modal').modal('hide');
        //         },

        //         error: function(xhr) {

        //             console.log(xhr.responseJSON);

        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Error!',
        //                 text: xhr.responseJSON?.message ?? 'Something went wrong.'
        //             });
        //         },

        //         complete: function() {
        //             $('#save_serialized_btn').prop('disabled', false)
        //                 .html('<i class="bi bi-save"></i> Save');
        //         }
        //     });

        // });

        $('#save_serialized_btn').on('click', function() {

            let table = $('#rs_serialized_table').DataTable();

            let serializedData = [];

            table.rows().every(function() {

                let row = this.data();
                let input = $(this.node()).find('.serial_number_input');

                let serial_number = input.length ?
                    input.val() :
                    row.serial_number;

                // Find the matching row in the item table once
                let itemRow = $('#itemTableBody tr').filter(function() {
                    let button = $(this).find('.btn-view-sn');

                    return button.data('rs-id') == row.rs_id &&
                        button.data('rs-no') == row.rs_no &&
                        button.data('mcode') == row.mcode;
                });

                serializedData.push({
                    id: row.id || null,
                    rs_id: row.rs_id,
                    rs_no: row.rs_no,
                    mcode: row.mcode,
                    serial_number: serial_number,
                    final_qty: itemRow.find('.d-fqty').val(),
                    box_no: itemRow.find('.d-free-box').val(),
                });

            });

            console.log('Total records:', serializedData.length);
            console.log(serializedData);

            $.ajax({
                url: "{{ route('save_serialized') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    serialized_items: serializedData
                },

                beforeSend: function() {
                    $('#save_serialized_btn').prop('disabled', true)
                        .html('<i class="spinner-border spinner-border-sm"></i> Saving...');
                },

                success: function(response) {
                    console.log('Inserted:', response.inserted);
                    console.log('Updated:', response.updated);
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message
                    });

                    $('#rs_serialized_modal').modal('hide');
                },

                error: function(xhr) {
                    console.log(xhr.responseJSON);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message ?? 'Something went wrong.'
                    });
                },

                complete: function() {
                    $('#save_serialized_btn').prop('disabled', false)
                        .html('<i class="bi bi-save"></i> Save');
                }
            });

        });
    </script>
@endsection
