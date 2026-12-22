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



        .select2-container--default .select2-selection--single {
            width: 24px;
            height: 24px;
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

        .select2-container .select2-selection--single {
            height: 25px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #000000 transparent transparent transparent !important;
            border-style: solid;
            border-width: 4px 3px 0 3px;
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
            width: 24px !important;
            position: relative;
        }

        .select2-dropdown {
            width: 260px !important;
            max-width: calc(100vw - 20px) !important;
        }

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

        table thead tr th {
            border: 1px solid #c6c7c8 !important;
        }

        .table>:not(caption):not(thead)>*>* {
            padding: .3rem .5rem !important;
        }
    </style>
@endsection
@section('content')


    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Adjust Form</b>
    </div>

    <div class="mb-2">
        <button type="button" class="btn btn-dark btn-sm" id="save_adj_btn">Save Record</button>
        <button type="button" class="btn btn-dark btn-sm" id="clear_btn">Clear Fields</button>
    </div>
    <div class="row">
        <!-- Column 1 -->
        <div class="col-md-4">
            <div class="row-field">
                <label for="tdate">Date:</label>
                <input type="date" class="form-control" id="tdate">
            </div>
            <div class="row-field">
                <label for="source">Branch:</label>
                <select class="form-select" id="branch">
                    <option value="" selected>Select Branch</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_name }}">[{{ $branch->branch_name }}] - {{ $branch->branch_desc }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="col-md-4">
            <div class="row-field">
                <label for="rsType">Doc ID:</label>
                {{-- <input type="text" class="form-control border-0" id="doc_id"> --}}
                <input type="text" class="form-control " id="doc_id" readonly>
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
        <div class="col-md-4">
            <div class="row-field">
                <label for="buyercode">Prepared By</label>
                <input type="text" class="form-control" id="prepared_by" value="{{ Auth::user()->name }}" readonly>
                <input type="hidden" id="prepared_by_id" name="prepared_by_id" value="{{ Auth::id() }}">
            </div>
            <div class="row-field">
                <label for="coor">Approved By</label>
                <select class="form-select" id="approved_by" name="approved_by">
                    <option value="">Select Approver</option>

                    @foreach ($approver as $approvers)
                        <option value="{{ $approvers->id }}">
                            {{ $approvers->name }}
                        </option>
                    @endforeach
                </select>
                {{-- <input type="text" class="form-control" id="approved_by"> --}}
                {{-- <input type="text" class="form-control" id="approved_by_id"> --}}
            </div>
            <div class="row-field">
                <label for="customerName">Released By</label>
                {{-- <input type="text" class="form-control" id="released_by"> --}}
                <select class="form-select" id="released_by" name="released_by">
                    <option value="">Select Released by</option>

                    @foreach ($approver as $approvers)
                        <option value="{{ $approvers->id }}">
                            {{ $approvers->name }}
                        </option>
                    @endforeach
                </select>

            </div>

        </div>
    </div>
    <div class="d-flex align-items-center gap-2 me-3 mt-2">
        <span class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Please enter the
            quantity and unit prices for each item in the space provided in the item table below.</span>
    </div>
    <div class="d-flex justify-content-between align-items-center  mb-2">
        <span class="mb-0">Item Table</span>
        <button type="button" class="btn btn-dark btn-sm" id="addRowBtn"><i class="bi bi-plus"></i> Add Row &nbsp</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered item-table mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th style="width: 10%;">MCode</th>
                    <th>Model Name</th>
                    <th>Free Guide</th>
                    <th style="width: 80px; min-width: 80px;">Qty</th>
                    <th style="width: 100px; min-width: 100px;">SRP</th>
                    <th style="width: 100px; min-width: 100px;">SerialNo</th>
                </tr>
            </thead>
            <tbody id="itemTableBody">
                <tr>
                    <td class="row_no">1</td>
                    <td>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mcode_display text-truncate mcode_val" style="max-width:150px;">-- -- -- </span>
                            <select class="mcode_select"></select>
                        </div>
                    </td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>
                    <td><input type="number" class="form-control form-control-sm d-qty border-0"></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><button class="btn btn-outline-dark btn-sm serialized_btn" data-row_no="1">Serialized</button>
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="modal fade" id="rs_serialized_modal" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding-left: 30px !important;">
                    <div class="gap-2 me-3 mt-2">
                        <b class="modal-title" id="rs_itemized_modal_label">Item Serialization</b>
                        <div class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Scan
                            or insert the SN of each item one at a time. Before scanning, make sure the item you are
                            scanning
                            matches the <strong>MCode</strong> indicated in the table below.</div>
                    </div>
                    <br>
                    <div class="table-responsive">
                        <span>Serial No. Table</span>
                        <table class="table table-bordered" id="rs_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2" style="width: 5%;">No</th>
                                    <th class="p-2" style="width: 10%;">MCode</th>
                                    <th class="p-2">MName</th>
                                    <th class="p-2">SerialNo</th>
                                </tr>
                            </thead>
                            <tbody id="rs_serialized_body"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal"
                        id="close_btn">Close</button>
                    <button type="button" class="btn btn-dark btn-sm" id="save_sn_btn">Save</button>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function adjustFooterHeight() {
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


        function getAdjustSummary() {
            return {
                date: $('#tdate').val(),
                branch: $('#branch').val(),
                doc_id: $('#doc_id').val(),
                doc_ref: $('#doc_ref').val(),
                remarks: $('#remarks').val(),
                prepared_by: $('#prepared_by').val(),
                prepared_by_id: $('#prepared_by_id').val(),
                approved_by: $('#approved_by').val(),
                released_by: $('#released_by').val(),
            };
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
                    srp: $row.find('.d-srp').val(),
                });
            });
            return rows;
        }

        function getSerializedRows() {
            var rows = [];
            serializedTable.rows().every(function() {
                var $row = $(this.node());
                rows.push({
                    row: current_row_no,
                    mcode: $row.find('.g-mcode').text().trim(),
                    mname: $row.find('.g-mname').text().trim(),
                    serial_number: $row.find('.g-serial_number').val()?.trim() || '',
                });
            });
            return rows;
        }

        function clearFields() {

            $('#date, #doc_id, #doc_ref, #remarks, #prepared_by, #approved_by, #released_by').val('');

            // selects — reset to first option
            $('#branch').prop('selectedIndex', 0);

            var tbody = document.getElementById('itemTableBody');
            tbody.innerHTML =
                '<tr>' +
                '<td class="row_no">1</td>' +
                '<td>' +
                '<div class="d-flex justify-content-between align-items-center">' +
                '<span class="mcode_display text-truncate" style="max-width:150px;">-- -- --</span>' +
                '<select class="mcode_select"></select>' +
                '</div>' +
                '</td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>' +
                '<td><input type="number" class="form-control form-control-sm d-qty"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>' +
                '<td><button class="btn btn-outline-dark btn-sm serialized_btn">Serialized</button></td>' +
                '</tr>';

            initMcodeSelect($('#itemTableBody .mcode_select'));
        }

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
                    },
                    {
                        targets: 3,
                    }
                ],
                language: {
                    emptyTable: "No serial numbers scanned yet."
                }
            });

            // initial row
            initMcodeSelect($('.mcode_select'));
        });

        function refreshSerialOptions() {
            window.serialPool = window.serialPool || {}; // safety net

            const selectedBySku = {};

            $('.g-serial_number').filter('select').each(function() {
                const mcode = $(this).data('mcode');
                const val = $(this).val();
                if (val) {
                    selectedBySku[mcode] = selectedBySku[mcode] || [];
                    selectedBySku[mcode].push(val);
                }
            });

            $('.g-serial_number').filter('select').each(function() {
                const $select = $(this);
                const mcode = $select.data('mcode');
                const currentVal = $select.val();
                const allSerials = window.serialPool[mcode] || []; // now safe even if sku missing
                const usedElsewhere = (selectedBySku[mcode] || []).filter(v => v !== currentVal);
                const availableSerials = allSerials.filter(s => !usedElsewhere.includes(s));

                let options = `<option value="">Select serial</option>`;
                availableSerials.forEach(function(serial) {
                    const selectedAttr = serial === currentVal ? 'selected' : '';
                    options += `<option value="${serial}" ${selectedAttr}>${serial}</option>`;
                });

                $select.html(options);
            });
        }

        $(document).ready(function() {
            $('#branch').val("{{ Auth::user()->branch }}");
            $('#tdate').val(new Date().toISOString().split('T')[0]);
            refreshDocID();
            adjustFooterHeight();

        });

        function refreshDocID() {
            $.get("{{ route('get_next_doc_id') }}", function(data) {
                $('#doc_id').val(data.doc_id);
            });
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

                $row.find('.mcode_display')
                    .text(data.prod_c)
                    .attr('title', data.prod_c);

                $row.find('.d-model-name').val(data.prod_n ?? '');
                $row.find('.d-free-guide').val(data.free ?? '');
                $row.find('.d-srp').val(data.pc_pa ?? '');
                $row.find('.d-qty').val(1);
            });
        }
        // initial row
        initMcodeSelect($('.mcode_select'));
        $(document).on('click', '#addRowBtn', function() {
            var rowNum = $('#itemTableBody tr').length + 1;
            var boxNoValue = parseInt($('#itemTableBody tr').last().find('.box_no').text(), 10) || 0;
            var next_box_no = boxNoValue + 1;
            var rowHtml =
                '<tr>' +
                '<td class="row_no">' + rowNum + '</td>' +
                '<td><div class="d-flex justify-content-between align-items-center">' +
                '<span class="mcode_display text-truncate mcode" style="max-width:150px;">-- -- --</span>' +
                '<select class="mcode_select"></select>' +
                '</div></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>' +
                '<td><input type="number" class="form-control form-control-sm border-0 d-qty"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>' +
                '<td><button class="btn btn-outline-dark btn-sm serialized_btn" data-row_no="' + rowNum +
                '">Serialized</button></td>' +
                '</tr>';

            var $tr = $(rowHtml);
            $('#itemTableBody').append($tr);

            $('#itemTableBody > tr').each(function(i) {
                $(this).find('.row_no').first().text(i + 1);
            });

            initMcodeSelect($tr.find('.mcode_select'));
            adjustFooterHeight();
        });

        $(document).on('click', '.serialized_btn', function() {
            current_row_no = $(this).data('row_no');
            var mcode = $(this).closest('tr').find('.mcode_select').val();
            var qty = parseInt($(this).closest('tr').find('.d-qty').val()) || 0;
            var branch = $('#branch').val();

            $.ajax({
                url: "{{ route('check_bundle') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    mcode: mcode,
                    qty: qty,
                    branch: branch,
                },
                success: function(response) {
                    serializedTable.clear();
                    window.serialPool = {}; // reset pool for this table load

                    if (response.status && response.components && response.components.length > 0) {
                        let rowNo = 1;

                        response.components.forEach(function(component) {
                            const mcode = component.sku;
                            const mname = component.mname;
                            const neededQty = component.needed_qty;
                            const isSerial = component.serial;
                            const serialNos = component.serial_no || [];

                            if (isSerial == "True") {
                                window.serialPool[mcode] = serialNos; // <-- THIS was missing

                                for (let i = 1; i <= Math.abs(neededQty); i++) {
                                    serializedTable.row.add([
                                        `<span class="row_no">${rowNo}</span>`,
                                        `<span class="g-mcode">${mcode}</span>`,
                                        `<span class="g-mname">${mname}</span>`,
                                        `<select class="form-select form-select-sm g-serial_number" data-row="${rowNo}" data-mcode="${mcode}"></select>`
                                    ]);
                                    rowNo++;
                                }
                            } else {
                                for (let i = 1; i <= Math.abs(neededQty); i++) {
                                    serializedTable.row.add([
                                        `<span class="row_no">${rowNo}</span>`,
                                        `<span class="g-mcode">${mcode}</span>`,
                                        `<span class="g-mname">${mname}</span>`,
                                        `<input type="text" class="form-control form-control-sm g-serial_number" data-row="${rowNo}" disabled value="Not applicable">`
                                    ]);
                                    rowNo++;
                                }
                            }
                        });

                    } else {
                        Swal.fire({ icon: 'error', title: 'Unable to process bundle', text: response.message || 'Unable to process bundle.' });
                    }

                    serializedTable.draw();
                    refreshSerialOptions();

                    // Pre-fill existing serial numbers for this outer row, if any
                    const existingRows = serialized_table_data.filter(r => r.row === current_row_no);

                    existingRows.forEach(function(entry) {
                        $(`#rs_serialized_table tbody .g-serial_number[data-mcode="${entry.mcode}"]`)
                            .each(function() {
                                if (!$(this)
                                    .val()
                                ) { // only fill empty fields, skip already-filled ones
                                    $(this).val(entry.serial_number).trigger('change');
                                    return false; // break out of .each after filling one
                                }
                            });
                    });
                    $('#rs_serialized_modal').modal('show');

                    setTimeout(function() {
                        $('#rs_serialized_table tbody .g-serial_number').first().focus();
                    }, 300);
                }

            });
        });

        $(document).on('change', '.g-serial_number', function() {
            if ($(this).is('select')) {
                refreshSerialOptions();
            }
        });

        $(document).on('click', '#save_adj_btn', function() {
            var adjust_summary = getAdjustSummary();
            var allRows = getItemRows();
            var adjust_serialized = serialized_table_data;

            // ---- 1. Required summary fields ----
            const requiredFields = [{
                    id: '#tdate',
                    key: 'date',
                    label: 'Date'
                },
                {
                    id: '#branch',
                    key: 'branch',
                    label: 'Branch'
                },
                {
                    id: '#doc_id',
                    key: 'doc_id',
                    label: 'Doc ID'
                },
                {
                    id: '#doc_ref',
                    key: 'doc_ref',
                    label: 'Doc Ref'
                },
                {
                    id: '#prepared_by',
                    key: 'prepared_by',
                    label: 'Prepared By'
                },
                {
                    id: '#approved_by',
                    key: 'approved_by',
                    label: 'Approved By'
                },
                {
                    id: '#released_by',
                    key: 'released_by',
                    label: 'Released By'
                },
                // { id: '#doc_ref', key: 'doc_ref', label: 'Doc Ref' },   // uncomment to require
                // { id: '#remarks', key: 'remarks', label: 'Remarks' },   // uncomment to require
            ];

            let missing = [];
            requiredFields.forEach(function(f) {
                let val = $.trim(adjust_summary[f.key] || '');
                if (val === '') {
                    missing.push(f);
                    $(f.id).addClass('is-invalid');
                } else {
                    $(f.id).removeClass('is-invalid');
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

            // ---- 2. Item rows: ignore fully blank rows, block incomplete ones ----
            let adjust_itemized = [];
            let incompleteLines = [];

            allRows.forEach(function(r) {
                let isBlank = r.mcode === '' && r.qty === '';
                if (isBlank) {
                    return; // skip empty row
                }

                let qtyValid = r.qty !== '' && !isNaN(Number(r.qty)) && Number(r.qty) !== 0;
                if (r.mcode === '' || !qtyValid) {
                    incompleteLines.push(r.line);
                    return;
                }

                adjust_itemized.push({
                    mcode: r.mcode,
                    model_name: r.model_name,
                    free_guide: r.free_guide,
                    qty: r.qty,
                    srp: r.srp,
                });
            });

            if (incompleteLines.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete items',
                    html: 'Each item needs an MCode and a valid quantity (not blank or 0).<br><br>' +
                        'Check row(s): <b>' + incompleteLines.join(', ') + '</b>'
                });
                return;
            }

            if (adjust_itemized.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nothing to save',
                    text: 'Please add at least one item with a quantity.'
                });
                return;
            }

            // ---- 3. Confirm and save ----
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
                if (!result.isConfirmed) {
                    return;
                }

                $('#save_adj_btn').prop('disabled', true);

                $.ajax({
                    url: "{{ route('save_adjust_data') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        adjust_summary: adjust_summary,
                        adjust_itemized: adjust_itemized,
                        adjust_serialized: adjust_serialized,
                    },
                    success: function(response) {
                        Swal.fire({
                            title: "Success",
                            text: "Adjust request created",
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
                        clearFields();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Save failed',
                            text: (xhr.responseJSON && xhr.responseJSON.message) ?
                                xhr.responseJSON.message :
                                'Something went wrong. Please try again.'
                        });
                    },
                    complete: function() {
                        $('#save_adj_btn').prop('disabled', false);
                    }
                });
            });
        });

        $(document).on('input change', '#tdate, #branch, #doc_id, #prepared_by, #approved_by, #released_by', function() {
            if ($.trim($(this).val() || '') !== '') {
                $(this).removeClass('is-invalid');
            }
        });

        $(document).on('click', '#save_sn_btn', function() {
            serialized_table_data = serialized_table_data.filter(r => r.row !== current_row_no);
            // Push in the fresh batch of serials for this row
            serialized_table_data.push(...getSerializedRows());
            $('#rs_serialized_modal').modal('hide');

            Swal.fire({
                title: "Success",
                text: "Adjust request created",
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

        });
    </script>
@endsection
