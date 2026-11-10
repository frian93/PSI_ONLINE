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

        .highlight_input {
            background-color: #ffffcc;
        }

        .table-responsive {
            max-height: 500px;
            overflow: auto;
        }

        .table-responsive {
            max-height: 500px;
            overflow: auto;
        }



        /* Freeze both header rows */
    </style>
@endsection
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">Arrival Form (Receiving POB)</b>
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
            <div class="row-field">
                <label for="source">PO Ref:</label>
                <select class="form-select" id="po_num">
                    <option value="" selected>Select PO#</option>
                    @foreach ($po_numbers as $po)
                        <option val="{{ $po }}">{{ $po }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="col-md-4">
            <div class="row-field">
                <label for="rsType">Doc ID:</label>
                <input type="text" class="form-control border-0" id="doc_id">
            </div>
            <div class="row-field">
                <label for="discount">Do Ref:</label>
                <input type="text" class="form-control" id="do_ref">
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
                <input type="text" class="form-control" id="prepared_by" value="{{ Auth::user()->name }}">
            </div>
            <div class="row-field">
                <label for="coor">Checked By</label>
                <input type="text" class="form-control" id="checked_by">
            </div>
            <div class="row-field">
                <label for="customerName">Received By</label>
                <input type="text" class="form-control" id="received_by">
            </div>

        </div>
    </div>
    <div class="d-flex align-items-center gap-2 me-3 mt-2">
        <span class="me-1" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2"></i>Please enter the
            quantity and unit prices for each item in the space provided in the item table below.</span>
    </div>
    <div class="d-flex justify-content-between align-items-center  mb-2">
        <span class="mb-0">Item Table</span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered item-table mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;" rowspan="2">No.</th>
                    <th style="width: 10%;" rowspan="2">MCode</th>
                    <th rowspan="2">Model Name</th>
                    <th rowspan="2">Free Guide</th>
                    <th rowspan="2" style="width: 150px; min-width: 150px;">PO No</th>
                    <th rowspan="2" style="width: 120px; min-width: 120px;">PO Date</th>
                    <th colspan="6">Quantities</th>
                    <th rowspan="2">Remarks</th>
                    <th style="width: 50px; min-width: 50px;" rowspan="2">SerialNo</th>
                    <th style="width: 20px; min-width: 20px;" rowspan="2">Add</th>
                </tr>
                <tr>
                    <th style="width: 50px; min-width: 50px;">PO</th>
                    <th style="width: 50px; min-width: 50px;">Cfrm</th>
                    <th style="width: 50px; min-width: 50px;">BB</th>
                    <th style="width: 70px; min-width: 70px;">Rcvg</th>
                    <th style="width: 50px; min-width: 50px;">EB</th>
                    <th style="width: 50px; min-width: 50px;">Back</th>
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
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-srp" readonly></td>
                    <td><input type="text" class="form-control form-control-sm border-0 d-remarks"></td>
                    <td><button class="btn btn-outline-dark btn-sm serialized_btn" data-row_no="1">SeriaNo</button></td>
                    <td><button class="btn btn-outline-dark btn-sm add_row_btn" data-row_no="1"><i
                                class="bi bi-plus-lg"></i></button></td>
                </tr>
            </tbody>
            <!-- <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tfoot> -->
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
                    <b>Item Serialization</b>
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
                                    <th class="p-2">MName</th>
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



        $(document).ready(function() {
            $('#branch').val('{{ Auth::user()->branch }}');
            $('#tdate').val(new Date().toISOString().split('T')[0]);
            initMcodeSelect($('.mcode_select'));
        });

        $(document).on('change', '#po_num', function() {
            var po_num = $('#po_num').val();

            $.ajax({
                url: "{{ route('get_po_data') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    po_num: po_num,
                },
                success: function(response) {
                    console.log(response.po_data);

                    //     $('#source').val(response.rs_data.source);
                    //     $('#destination').val(response.rs_data.destination);
                    //     $('#doc_ref').val('RS#' + rs_no);
                    //     $('#approved_by').val(response.rs_data.approved_by);
                    //     $('#picked_by').val(response.rs_data.picked_by);

                    //     // Clear existing rows first
                    $('#itemTableBody').empty();

                    // Loop through items and build rows
                    $.each(response.po_data, function(index, item) {
                        console.log(item.mcode);
                        const row = `
                        <tr>
                            <td class="row_no">${index + 1}</td> 
                            <td>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="mcode_display text-truncate mcode_val" style="max-width:150px;">${item.mcode ?? ''}</span>
                                    <select class="mcode_select"></select>
                                </div>
                            </td>
                            <td><input type="text" class="form-control form-control-sm d-model-name border-0" value="${item.mname ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm freebie_guide_input border-0" value="${item.freebie_guide ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm po_input border-0 po_num" value="${item['po#'] ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm po_date_input border-0 po_date" value="${item.po_date ? item.po_date.replace(/-/g, '/') : ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm poq_input" style="border: none;" value="${item.poq ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm cfrm_input" style="border: none;" value="${item.cfrm ?? ''}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm rcvg_bb_input" style="border: none;" value="${item.rcvg_bb ?? ''}" readonly></td>
                            <td style="background-color: #ffffcc;"><input type="number" class="form-control form-control-sm rcvg_qty_input highlight_input" style="border: none;" value="${item.rcvg_qty ?? 0}"></td>
                            <td><input type="text" class="form-control form-control-sm rcvg_eb_input" style="border: none;" value="${item.rcvg_eb ?? 0}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm back_input" style="border: none;" value="${item.back ?? 0}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm border-0 d-remarks"></td>
                            <td><button class="btn btn-outline-dark btn-sm serialized_btn" data-row_no="1">SerialNo</button></td>
                            <td><button class="btn btn-outline-dark btn-sm add_row_btn" data-row_no="1" data-mcode="${item.mcode ?? ''}" data-rcvg_bb="${item.rcvg_qty ?? 0}"}><i class="bi bi-plus-lg"></i></button></td>
                        </tr>
                    `;
                        $('#itemTableBody').append(row);

                    });
                    initMcodeSelect($('.mcode_select'));

                },
                error: function(xhr) {
                    console.error('Save failed:', xhr.responseText);
                }
            })
        });

        $(document).on('click', '.add_row_btn', function() {
            var tbody = document.getElementById('itemTableBody');
            var $clickedRow = $(this).closest('tr');
            var clickedRow = $clickedRow[0];

            // get the BoxNo value from the row that was clicked
            var row_no = $clickedRow.find('.row_no').text();
            var po_num = $clickedRow.find('.po_num').val();
            var po_date = $clickedRow.find('.po_date').val();
            var poq = $clickedRow.find('.poq_input').val();
            var cfrm = $clickedRow.find('.cfrm_input').val();
            var rcvg_bb = $clickedRow.find('.rcvg_bb_input').val();
            var rcvg_qty = $clickedRow.find('.rcvg_qty_input').val();
            var rcvg_eb = $clickedRow.find('.rcvg_eb_input').val();
            var back = $clickedRow.find('.back_input').val();


            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="row_no"></td>' +
                '<td>' +
                '<div class="d-flex justify-content-between align-items-center">' +
                '<span class="mcode_display text-truncate mcode_val" style="max-width:150px;"></span>' +
                '<select class="mcode_select"></select>' +
                '</div>' +
                '</td>' +
                '<td><input type="text" class="form-control form-control-sm d-model-name border-0" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm d-free-guide border-0" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 po_num" value="' + po_num +
                '" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 po_date" value="' + (po_date ?
                    po_date.replace(/-/g, "/") : "") + '" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 poq_input" value="' + poq +
                '" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 cfrm_input" value="' + cfrm +
                '" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 rcvg_bb_input" value="' +
                rcvg_bb + '" readonly></td>' +
                '<td style="background-color: #ffffcc;"><input type="text" class="form-control form-control-sm border-0 rcvg_qty_input highlight_input" value="' +
                rcvg_qty + '"></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 rcvg_eb_input" value="' +
                rcvg_eb + '" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 back_input" value="' + back +
                '" readonly></td>' +
                '<td><input type="text" class="form-control form-control-sm border-0 d-remarks"></td>' +
                '<td><button class="btn btn-outline-dark btn-sm serialized_btn" data-row_no="1">SerialNo</button></td>' +
                '<td><button class="btn btn-outline-dark btn-sm add_row_btn" data-row_no="1"><i class="bi bi-plus-lg"></i></button></td>'

            clickedRow.after(tr);

            // renumber the "No." column for every row, top to bottom
            $(tbody).find('> tr').each(function(i) {
                $(this).find('.row_no').first().text(i + 1);
            });

            initMcodeSelect($(tr).find('.mcode_select'));
        });

        $(document).on('change', '.rcvg_qty_input', function() {
            var tbody = document.getElementById('itemTableBody');
            var $clickedRow = $(this).closest('tr');
            var clickedRow = $clickedRow[0];

            // get the BoxNo value from the row that was clicked
            var rcvg_qty = $clickedRow.find('.rcvg_qty_input').val();
            var rcvg_bb = $clickedRow.find('.rcvg_bb_input').val();
            var eb = rcvg_bb - rcvg_qty;

            if (rcvg_qty > rcvg_bb) {
                Swal.fire({
                    title: "Warning",
                    text: "Receiving qty is higher than beginning balance.",
                    icon: "warning",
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
                return;
            } else {
                $clickedRow.find('.rcvg_eb_input').val(eb);
                $clickedRow.find('.back_input').val(eb);
            }
        });


        $(document).on('click', '.serialized_btn', function() {
            var tbody = document.getElementById('itemTableBody');
            var $clickedRow = $(this).closest('tr');
            var clickedRow = $clickedRow[0];
            var rcvg_qty = $clickedRow.find('.rcvg_qty_input').val();
            var mcode = $clickedRow.find('.mcode_val').text();
            var mname = $clickedRow.find('.d-model-name').val();



            serializedTable.clear();

            for (let i = 1; i <= rcvg_qty; i++) {
                serializedTable.row.add([
                    `<span class="row_no">${i}</span>`,
                    `<span class="g-mcode">${mcode}</span>`,
                    `<span class="g-mname">${mname}</span>`,
                    `<input type="text" class="form-control form-control-sm g-serial_number" data-row="${i}">`
                ]);
            }

            serializedTable.draw();
            $('#rs_serialized_modal').modal('show');

            setTimeout(function() {
                $('#rs_serialized_table tbody .g-serial_number').first().focus();
            }, 300);
        })
    </script>
@endsection
