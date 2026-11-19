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
                save_rs_btn right: 0 !important;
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
        <b class="mb-0">Requisition Slip Form</b>
    </div>

    <div class="mb-2">
        <button type="button" class="btn btn-dark btn-sm" id="save_rs_btn">Save Record</button>
        <button type="button" class="btn btn-dark btn-sm" id="clear_btn">Clear Fields</button>
    </div>

    <div class="row">
        <!-- Column 1 -->
        <div class="col-md-4">
            <div class="row-field">
                <label>RS No:</label>
                <span class="fw-bold text-danger" id="rs_no"></span>
            </div>
            <div class="row-field">
                <label for="tdate">Date:</label>
                <input type="date" class="form-control" id="tdate">
            </div>
            <div class="row-field">
                <label for="source">Ship from:</label>
                <select class="form-select" id="source">
                    <option value="" selected>Select Branch</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_name }}">[{{ $branch->branch_name }}] - {{ $branch->branch_desc }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row-field">
                <label for="destination">Ship to:</label>
                <select class="form-select" id="destination">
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
                <label for="rsType">RS Type:</label>
                <select class="form-select" id="rsType">
                    <option selected>Select RS Type</option>
                    <option value="SI">SI</option>
                    <option selected value="TS">TS</option>
                    <option value="SI&TS">TS&SI</option>
                    <option value="Pullout">Pull out</option>
                </select>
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

            <div class="row-field">
                <label for="coor">Coor:</label>
                <input type="text" class="form-control" id="coor" value="{{ Auth::user()->name }}" readonly>
            </div>
            <div class="row-field">
                <label for="reference">Reference:</label>
                <input type="text" class="form-control" id="reference">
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
                    <th class="p-2" style="width: 7%;">BoxNo</th>
                    <th style="width: 10%;">MCode</th>
                    <th>Model Name</th>
                    <th>Free Guide</th>
                    <th style="width: 80px; min-width: 80px;">Qty</th>
                    <th style="width: 100px; min-width: 100px;">Unit Price</th>
                    <th style="width: 100px; min-width: 100px;">SRP</th>
                    <th style="width: 100px; min-width: 100px;">LC</th>
                    <th style="width: 100px; min-width: 100px;">WA</th>
                    <th style="width: 100px; min-width: 100px;">SerialNo</th>
                </tr>
            </thead>
            <tbody id="itemTableBody">
                <tr>
                    <td class="row_no">1</td>
                    <td>
                        <input type="text" class="form-control form-control-sm border-0 d-box-no">
                    </td>
                    <td>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mcode_display text-truncate" style="max-width:150px;">-- -- -- --</span>
                            <select class="mcode_select"></select>
                        </div>
                    </td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>
                    <td><input type="number" class="form-control form-control-sm border-0 d-qty"></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-unit_price" value="0">
                    </td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-lc" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-wa" readonly></td>
                    <td><button class="btn btn-outline-dark btn-sm serialized_btn">Serialized</button></td>
                </tr>
            </tbody>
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

        function refreshRsNo() {
            $.get("{{ route('get_next_rs_no') }}", function(data) {
                $('#rs_no').text(data.rs_no);
            });
        }

        function clearFields() {
            refreshRsNo();
            $('#date, #discount, #terms, #address, #buyer_code, #customer_name, #coor, #reference').val('');

            // selects — reset to first option
            // $('#source, #destination, #rsType').prop('selectedIndex', 0); 
            $('#source, #destination').prop('selectedIndex', 0);


            var tbody = document.getElementById('itemTableBody');
            tbody.innerHTML =
                '<tr>' +
                '<td class="row_no">1</td>' +
                '<td>' +
                '<input type="text" class="form-control form-control-sm border-0 d-box-no">' +
                '</td>' +
                '<td>' +
                '<div class="d-flex justify-content-between align-items-center">' +
                '<span class="mcode_display text-truncate" style="max-width:150px;"></span>' +
                '<select class="mcode_select"></select>' +
                '</div>' +
                '</td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>' +
                '<td><input type="number" class="form-control form-control-sm d-qty"></td>' +
                '<td><input type="text" class="form-control form-control-sm d-unit_price" value="0"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-lc" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-wa" readonly></td>' +
                '<td><button class="btn btn-outline-dark btn-sm serialized_btn">Serialized</button></td>' +
                '</tr>';

            initMcodeSelect($('#itemTableBody .mcode_select'));
        }

        function getItemRows() {
            var rows = [];
            $('#itemTableBody tr').each(function() {
                var $row = $(this);
                rows.push({
                    box_no: $row.find('.d-box-no').val(),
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
            });
            return rows;
        }

        function getRSFormData() {
            return {
                rs_no: $('#rs_no').text().trim(),
                date: $('#tdate').val(),
                source: $('#source').val(),
                destination: $('#destination').val(),
                rs_type: $('#rsType').val(),
                discount: $('#discount').val(),
                terms: $('#terms').val(),
                address: $('#address').val(),
                buyer_code: $('#buyer_code').val(),
                customer_name: $('#customer_name').val(),
                coor: $('#coor').val(),
                reference: $('#reference').val(),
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

                $row.find('.mcode_display')
                    .text(data.prod_c)
                    .attr('title', data.prod_c);

                $row.find('.d-model-name').val(data.prod_n ?? '');
                $row.find('.d-free-guide').val(data.free ?? '');
                $row.find('.d-srp').val(data.pc_pa ?? '');
                $row.find('.d-lc').val(data.pc_lc ?? '');
                $row.find('.d-wa').val(data.pc_wa ?? '');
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
                '<td>' +
                '<input type="text" class="form-control form-control-sm border-0 d-box-no">' +
                '</td>' +
                '<td><div class="d-flex justify-content-between align-items-center">' +
                '<span class="mcode_display text-truncate mcode" style="max-width:150px;">-- -- -- --</span>' +
                '<select class="mcode_select"></select>' +
                '</div></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>' +
                '<td><input type="number" class="form-control form-control-sm border-0 d-qty"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-unit_price" value="0"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-lc" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-wa" readonly></td>' +
                '<td><button class="btn btn-outline-dark btn-sm serialized_btn">Serialized</button></td>' +
                '</tr>';

            var $tr = $(rowHtml);
            $('#itemTableBody').append($tr);

            $('#itemTableBody > tr').each(function(i) {
                $(this).find('.row_no').first().text(i + 1);
            });

            initMcodeSelect($tr.find('.mcode_select'));
        });
        // document.getElementById('addRowBtn').addEventListener('click', function() {
        //     var tbody = document.getElementById('itemTableBody');
        //     var rowNum = tbody.rows.length + 1;
        //     var tr = document.createElement('tr');
        //     tr.innerHTML =
        //         '<td class="row_no">' + rowNum + '</td>' +
        //         '<td>' +
        //         '<div class="d-flex justify-content-between align-items-center">' +
        //         '<span class="box_no">' + boxNoValue + '</span>' +
        //         '<button class="btn btn-sm btn-outline-dark p-0 add_box_btn" style="height: 25px; width: 25px; line-height: 1; font-size: 10px;"><i class="bi bi-bag-plus-fill"></i></button>' +
        //         '</div>' +
        //         '</td>' +
        //         '<td><div class="d-flex justify-content-between align-items-center">' +
        //         '<span class="mcode_display text-truncate mcode" style="max-width:150px;"></span>' +
        //         '<select class="mcode_select"></select>' +
        //         '</div></td>' +
        //         '<td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>' +
        //         '<td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>' +
        //         '<td><input type="text" class="form-control form-control-sm d-qty"></td>' +
        //         '<td><input type="text" class="form-control form-control-sm d-unit_price" value="0"></td>' +
        //         '<td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>' +
        //         '<td><input type="text" class="form-control form-control-sm border-0 d-lc" readonly></td>' +
        //         '<td><input type="text" class="form-control form-control-sm border-0 d-wa" readonly></td>' +
        //         '<td><button class="btn btn-outline-dark btn-sm serialized_btn">Serialized</button></td>';
        //     tbody.appendChild(tr);

        //     $(tbody).find('> tr').each(function(i) {
        //         $(this).find('.row_no').first().text(i + 1);
        //     });

        //     // initialize select2 only on the newly added select
        //     initMcodeSelect($(tr).find('.mcode_select'));
        // });

        $(document).on('change', '#destination', function() {
            var ship_to = $('#destination').val();
            $.ajax({
                url: "{{ route('get_address') }}",
                type: "POST",
                data: {
                    branch: ship_to,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    $('#address').val(response.address);
                }
            })
        })


        $(document).on('click', '.add_box_btn', function() {
            var tbody = document.getElementById('itemTableBody');
            var $clickedRow = $(this).closest('tr');
            var clickedRow = $clickedRow[0];

            // get the BoxNo value from the row that was clicked
            var boxNoValue = $clickedRow.find('.box_no').text();

            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="row_no"></td>' +
                '<td>' +
                '<div class="d-flex justify-content-between align-items-center">' +
                '<span class="box_no">' + boxNoValue + '</span>' +
                '<button class="btn btn-sm btn-outline-dark p-0 add_box_btn" style="height: 25px; width: 25px; line-height: 1; font-size: 10px;"><i class="bi bi-bag-plus-fill"></i></button>' +
                '</div>' +
                '</td>' +
                '<td>' +
                '<div class="d-flex justify-content-between align-items-center">' +
                '<span class="mcode_display text-truncate mcode" style="max-width:150px;"></span>' +
                '<select class="mcode_select"></select>' +
                '</div>' +
                '</td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-model-name" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-free-guide" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm d-qty"></td>' +
                '<td><input type="text" class="form-control form-control-sm d-unit_price" value="0"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-lc" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-wa" readonly></td>' +
                '<td><button class="btn btn-outline-dark btn-sm serialized_btn">Serialized</button></td>';

            // set the new row's BoxNo to match the row that was clicked
            $(tr).find('.box-no').text(boxNoValue);

            clickedRow.after(tr);

            // renumber the "No." column for every row, top to bottom
            $(tbody).find('> tr').each(function(i) {
                $(this).find('.row_no').first().text(i + 1);
            });

            initMcodeSelect($(tr).find('.mcode_select'));
        });

        $(document).ready(function() {
            $('#source').val("{{ Auth::user()->branch }}");
            $('#tdate').val(new Date().toISOString().split('T')[0]);
            refreshRsNo();

        });

        $(document).on('click', '#clear_btn', function() {
            clearFields();

            $.ajax({
                url: "{{ route('test') }}",
                type: "GET",
                success: function(response) {
                    console.log(response);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

        $(document).on('click', '#save_rs_btn', function() {

            refreshRsNo();
            var summary = getRSFormData();
            var itemized = getItemRows();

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
                    console.log(summary);
                    console.log(itemized);
                    $.ajax({
                        url: "{{ route('save_rs_data') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            summary: summary,
                            items: itemized
                        },
                        success: function(response) {
                            clearFields();
                            refreshRsNo();
                            Swal.fire({
                                title: "Success!",
                                text: "Requisition slip created",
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

                            // e.g. alert('Requisition saved successfully!');
                        },
                        error: function(xhr) {


                            console.error('Save failed:', xhr.responseText);

                            let response = xhr.responseJSON;

                            if (response && response.success === false) {

                                Swal.fire({
                                    title: "No Approver Found!",
                                    text: response.message,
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
                                });

                            } else {

                                Swal.fire({
                                    title: "Error!",
                                    text: response?.message ||
                                        "Something went wrong while saving the requisition slip.",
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

                        }
                    })
                }
            });
        });

        $(document).on('click', '.serialized_btn', function() {
            var mcode = $(this).closest('tr').find('.mcode_select').val();
            var qty = parseInt($(this).closest('tr').find('.d-qty').val()) || 0;
            var branch = $('#source').val();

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
                            const sku = component.sku;
                            const mname = component.mname;
                            const neededQty = component.needed_qty;
                            const isSerial = component.serial;
                            const serialNos = component.serial_no || [];

                            if (isSerial == "True") {
                                window.serialPool[sku] = serialNos; // <-- THIS was missing

                                for (let i = 1; i <= neededQty; i++) {
                                    serializedTable.row.add([
                                        `<span class="row_no">${rowNo}</span>`,
                                        `<span class="g-mcode">${sku}</span>`,
                                        `<span class="g-mcode">${mname}</span>`,
                                        `<select class="form-select form-select-sm g-serial_number" data-row="${rowNo}" data-sku="${sku}"></select>`
                                    ]);
                                    rowNo++;
                                }
                            } else {
                                for (let i = 1; i <= neededQty; i++) {
                                    serializedTable.row.add([
                                        `<span class="row_no">${rowNo}</span>`,
                                        `<span class="g-mcode">${sku}</span>`,
                                        `<span class="g-mcode">${mname}</span>`,
                                        `<input type="text" class="form-control form-control-sm g-serial_number" data-row="${rowNo}" disabled value="Not applicable">`
                                    ]);
                                    rowNo++;
                                }
                            }
                        });

                    }
                    serializedTable.draw();
                    refreshSerialOptions();
                    $('#rs_serialized_modal').modal('show');

                    setTimeout(function() {
                        $('#rs_serialized_table tbody .g-serial_number').first().focus();
                    }, 300);
                },
                error: function(response) {
                    Swal.fire({
                        title: "Warning",
                        text: "Please select MCode first",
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
                    });
                }

            });

        });

        function refreshSerialOptions() {
            window.serialPool = window.serialPool || {}; // safety net

            const selectedBySku = {};

            $('.g-serial_number').filter('select').each(function() {
                const sku = $(this).data('sku');
                const val = $(this).val();
                if (val) {
                    selectedBySku[sku] = selectedBySku[sku] || [];
                    selectedBySku[sku].push(val);
                }
            });

            $('.g-serial_number').filter('select').each(function() {
                const $select = $(this);
                const sku = $select.data('sku');
                const currentVal = $select.val();
                const allSerials = window.serialPool[sku] || []; // now safe even if sku missing
                const usedElsewhere = (selectedBySku[sku] || []).filter(v => v !== currentVal);
                const availableSerials = allSerials.filter(s => !usedElsewhere.includes(s));

                let options = `<option value="">Select serial</option>`;
                availableSerials.forEach(function(serial) {
                    const selectedAttr = serial === currentVal ? 'selected' : '';
                    options += `<option value="${serial}" ${selectedAttr}>${serial}</option>`;
                });

                $select.html(options);
                console.log(window.serialPool);
            });
        }

        // bind ONCE, outside the click handler above
        $(document).on('change', '.g-serial_number', function() {
            if ($(this).is('select')) {
                refreshSerialOptions();
            }
        });
    </script>

@endsection
