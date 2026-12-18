@extends('layout.app')
@section('title', 'Transfer Stock Form')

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
                <label for="ts_no">Doc ID:</label>
                <input type="text" class="form-control" id="ts_no">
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
                <select class="form-select" id="destination" required>
                    <option value="">Select destination branch</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="col-md-3">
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
                <input type="text" class="form-control" id="prepared_by" value="{{ Auth::user()->name }}" readonly>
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

    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
        <span class="mb-0">Item Table</span>
        <button type="button" class="btn btn-dark btn-sm" id="add_ts_item"><i class="bi bi-plus"></i> Add Item</button>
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
                    <th style="width: 100px; min-width: 100px;">Unit Price</th>
                    <th style="width: 100px; min-width: 100px;">SRP</th>
                    <th style="width: 100px; min-width: 100px;">LC</th>
                    <th style="width: 100px; min-width: 100px;">WA</th>
                    <th style="width: 110px; min-width: 110px;">SerialNo</th>
                    <th style="width: 55px;">Remove</th>
                </tr>
            </thead>
            <tbody id="itemTableBody">
            </tbody>
        </table>
    </div>


    <div class="modal fade" id="ts_serialized_modal" tabindex="-1" aria-labelledby="ts_serialized_title" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="ts_serialized_title">Item Serialization</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="padding-left: 30px !important;">
                    <div class="table-responsive">
                        <span class="mb-2">Enter a serial number for each unit when available. Serial numbers are optional.</span>

                        <table class="table table-bordered" id="ts_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2">No</th>
                                    <th class="p-2">MCode</th>
                                    <th class="p-2">Item</th>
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

                    <button type="button" class="btn btn-primary btn-sm" id="save_ts_serials_btn">
                        <i class="bi bi-save"></i> Save Serial Numbers
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="mcode_picker_modal" tabindex="-1" aria-labelledby="mcode_picker_title" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:96vw">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="mcode_picker_title">Select an Item</h5>
                        <div class="small text-muted">Search by MCode, item name, or new code. Select an item to add it to this transfer.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="search" class="form-control form-control-sm mb-3" id="mcode_search" placeholder="Search MCode, item name, or new code">
                    <div class="table-responsive" style="max-height:65vh">
                        <table class="table table-sm table-bordered table-hover align-middle mb-0" id="mcode_picker_table" style="min-width:2800px;font-size:.76rem">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th></th>
                                    @foreach (['CODE', 'NEWCODE', 'BRAND', 'MODEL NAME', 'FREE', 'RP', 'SRP', 'LC', 'WA', 'AP', 'PLFOB', 'PLFOBVAT', 'DP', 'PS', 'PO', 'LV', 'WH', 'PLY', 'SLY', 'BOH_LY', '', 'AFF_LY', 'PROD_D', 'BUNDLE', 'PURCH_FREE', 'SKU1', 'Q1', 'SKU2', 'Q2', 'SKU3', 'Q3', 'SKU4', 'Q4', 'SKU5', 'Q5', 'SKU6', 'Q6'] as $heading)
                                        <th class="text-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="small text-muted mt-2" id="mcode_search_status"></div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        let activeMcodeRow = null;
        let mcodeSearchTimer = null;
        let mcodeSearchRequest = null;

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

        function loadMcodeProducts(term = '') {
            if (mcodeSearchRequest) mcodeSearchRequest.abort();
            $('#mcode_search_status').text('Loading items...');
            mcodeSearchRequest = $.ajax({
                url: "{{ route('search_ts_products') }}",
                type: 'GET',
                data: { q: term },
                success: function(response) {
                    const $body = $('#mcode_picker_table tbody').empty();
                    (response.data || []).forEach(product => {
                        const values = [
                            product.prod_c, product.prod_cn, product.prodbrandn, product.prod_n, product.free,
                            product.pc_rp, product.pc_pa, product.pc_lc, product.pc_wa, product.pc_pd,
                            product.pc_fc, product.nwf, product.pc_pd, product.sprd, product.billptmp_status,
                            product.pi_imp_lv, product.act, product.ly_purc, product.sly_q, product.pi_byear,
                            product.pi_yqa, product.pi_uq, product.prod_d, product.bundled, product.free,
                            product.sku1, product.sku1q, product.sku2, product.sku2q, product.sku3, product.sku3q,
                            product.sku4, product.sku4q, product.sku5, product.sku5q, product.sku6, product.sku6q
                        ];
                        const $row = $('<tr>');
                        $('<td class="text-nowrap">').append(
                            $('<button type="button" class="btn btn-dark btn-sm choose-mcode">Select</button>').data('product', product)
                        ).appendTo($row);
                        values.forEach(value => $('<td class="text-nowrap">').text(value ?? '').appendTo($row));
                        $body.append($row);
                    });
                    $('#mcode_search_status').text(response.data?.length
                        ? response.data.length + ' item(s) shown. Refine the search for more specific results.'
                        : 'No items found.');
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    $('#mcode_search_status').text(xhr.responseJSON?.message || 'Could not load items. Try searching again.');
                }
            });
        }

        function assignMcodeProduct($row, product) {
            $row.find('.mcode_select').val(product.prod_c);
            $row.find('.d-mcode-display').val(product.prod_c);
            $row.find('.d-model-name').val(product.prod_n || '');
            $row.find('.d-free-guide').val(product.free || '');
            $row.find('.d-unit-price').val(product.pc_rp ?? 0);
            $row.find('.d-srp').val(product.pc_pa ?? '');
            $row.find('.d-lc').val(product.pc_lc ?? '');
            $row.find('.d-wa').val(product.pc_wa ?? '');
            $row.removeData('serialNumbers').removeData('serializedQty');
            $row.find('.ts-serialize').text('Serials');
            $row.data('serial', product.serial);
        }

        $(function() {
            $('#tdate').val(new Date().toISOString().slice(0, 10));
            $('#source').val("{{ Auth::user()->branch }}");
            $('#mcode_search').on('input', function() {
                const term = this.value.trim();
                clearTimeout(mcodeSearchTimer);
                mcodeSearchTimer = setTimeout(() => loadMcodeProducts(term), 250);
            });
            $('#mcode_picker_modal').on('shown.bs.modal', function() {
                $('#mcode_search').trigger('focus');
                loadMcodeProducts($('#mcode_search').val().trim());
            });
            $('#mcode_picker_table').on('click', '.choose-mcode', function() {
                if (activeMcodeRow) assignMcodeProduct(activeMcodeRow, $(this).data('product'));
                bootstrap.Modal.getOrCreateInstance(document.getElementById('mcode_picker_modal')).hide();
            });
        });
    </script>
    <script>

        function renumberTsRows() {
            $('#itemTableBody tr').each(function(index) {
                $(this).find('.row_no').text(index + 1);
            });
        }

        function makeTsItemRow() {
            const $row = $(`<tr>
                <td class="row_no"></td>
                <td><input type="text" class="form-control form-control-sm d-free-box"></td>
                <td>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control d-mcode-display" placeholder="Select MCode" readonly>
                        <button type="button" class="btn btn-outline-dark open-mcode-picker" aria-label="Select MCode"><i class="bi bi-search"></i></button>
                        <input type="hidden" class="mcode_select">
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-sm d-model-name" readonly></td>
                <td><input type="text" class="form-control form-control-sm d-free-guide" readonly></td>
                <td><input type="number" min="1" step="1" class="form-control form-control-sm d-qty" value="1"></td>
                <td><input type="number" min="0" step="any" class="form-control form-control-sm d-unit-price" value="0"></td>
                <td><input type="text" class="form-control form-control-sm d-srp" readonly></td>
                <td><input type="text" class="form-control form-control-sm d-lc" readonly></td>
                <td><input type="text" class="form-control form-control-sm d-wa" readonly></td>
                <td><button type="button" class="btn btn-outline-dark btn-sm ts-serialize">Serials</button></td>
                <td><button type="button" class="btn btn-outline-danger btn-sm remove-ts-item" aria-label="Remove item"><i class="bi bi-trash"></i></button></td>
            </tr>`);
            $('#itemTableBody').append($row);
            renumberTsRows();
            return $row;
        }

        function readTsItems() {
            const items = [];
            $('#itemTableBody tr').each(function() {
                const $row = $(this);
                const mcode = $row.find('.mcode_select').val();
                if (!mcode) return;
                items.push({
                    box_no: $row.find('.d-free-box').val(),
                    mcode: mcode,
                    model_name: $row.find('.d-model-name').val(),
                    free_guide: $row.find('.d-free-guide').val(),
                    qty: $row.find('.d-qty').val(),
                    final_qty: $row.find('.d-qty').val(),
                    unit_price: $row.find('.d-unit-price').val(),
                    srp: $row.find('.d-srp').val(),
                    lc: $row.find('.d-lc').val(),
                    wa: $row.find('.d-wa').val(),
                    ap: $row.find('.d-ap').val() || 0,
                    serial_numbers: $row.data('serialNumbers') || []
                });
            });
            return items;
        }

        function tsFormPayload(status) {
            return {
                _token: "{{ csrf_token() }}",
                ts_no: $('#ts_no').val().trim(),
                tdate: $('#tdate').val(),
                source: $('#source').val().trim(),
                destination: $('#destination').val().trim(),
                doc_ref: $('#doc_ref').val().trim(),
                remarks: $('#remarks').val().trim(),
                prepared_by: $('#prepared_by').val(),
                picked_by: $('#picked_by').val(),
                packed_by: $('#packed_by').val(),
                checked_by: $('#checked_by').val(),
                released_by: $('#released_by').val(),
                delivered_by: $('#delivered_by').val(),
                received_by: $('#received_by').val(),
                ts_status: status,
                items: readTsItems()
            };
        }

        function saveDirectTs(status) {
            const payload = tsFormPayload(status);
            if (!payload.ts_no || !payload.tdate || !payload.source || !payload.destination) {
                Swal.fire('Complete the transfer details', 'Doc ID, date, Ship From, and Ship To are required.', 'warning');
                return;
            }
            if ($('#itemTableBody tr').toArray().some(row => !$(row).find('.mcode_select').val())) {
                Swal.fire('Complete the item table', 'Select an MCode for every item row, or remove unused rows.', 'warning');
                return;
            }
            if (!payload.items.length || payload.items.some(item => !item.qty || Number(item.qty) <= 0)) {
                Swal.fire('Check the item table', 'Select an item and enter a valid Qty for every item row.', 'warning');
                return;
            }
            const serialKeys = payload.items.flatMap(item => item.serial_numbers)
                .map(serial => serial.mcode + '|' + serial.serial_number.toLowerCase());
            if (new Set(serialKeys).size !== serialKeys.length) {
                Swal.fire('Duplicate serial number', 'The same serial number is listed more than once for an item.', 'warning');
                return;
            }
            const requiredPeople = status === 'In Transit' ? ['picked_by', 'packed_by', 'checked_by', 'released_by', 'delivered_by', 'received_by'] : [];
            const labels = { picked_by: 'Picked By', packed_by: 'Packed By', checked_by: 'Checked By', released_by: 'Released By', delivered_by: 'Delivered By', received_by: 'Received By' };
            const missing = requiredPeople.filter(field => !payload[field]);
            if (missing.length) {
                Swal.fire('Incomplete details', 'Please complete: ' + missing.map(field => labels[field]).join(', '), 'warning');
                return;
            }

            $.ajax({
                url: "{{ route('save_intransit_ts') }}",
                type: 'POST',
                data: payload,
                beforeSend: function() {
                    $('#save_draft_btn, #save_intransit_btn').prop('disabled', true);
                    Swal.fire({ title: 'Saving...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                },
                success: function(response) {
                    Swal.fire({ icon: 'success', title: 'Saved', text: response.message });
                    if (status === 'In Transit') clearTsForm();
                },
                error: function(xhr) {
                    const errors = Object.values(xhr.responseJSON?.errors || {}).flat();
                    Swal.fire('Unable to save Transfer Stock', errors.join('\n') || xhr.responseJSON?.message || 'Please check the form and try again.', 'error');
                },
                complete: function() {
                    $('#save_draft_btn, #save_intransit_btn').prop('disabled', false);
                }
            });
        }

        function clearTsForm() {
            $('#ts_no, #doc_ref, #remarks, #destination').val('');
            $('#tdate').val(new Date().toISOString().slice(0, 10));
            $('#source').val("{{ Auth::user()->branch }}");
            $('#picked_by, #packed_by, #checked_by, #released_by, #delivered_by, #received_by').val('');
            $('#itemTableBody').empty();
            makeTsItemRow();
        }

        $('#itemTableBody').empty();
        $('#source').val("{{ Auth::user()->branch }}");
        makeTsItemRow();
        $('#add_ts_item').on('click', makeTsItemRow);
        $('#itemTableBody').on('click', '.open-mcode-picker, .d-mcode-display', function() {
            activeMcodeRow = $(this).closest('tr');
            $('#mcode_search').val('');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('mcode_picker_modal')).show();
        });
        $('#itemTableBody').on('click', '.remove-ts-item', function() {
            $(this).closest('tr').remove();
            renumberTsRows();
            if (!$('#itemTableBody tr').length) makeTsItemRow();
        });
        $('#itemTableBody').on('input', '.d-qty', function() {
            const $row = $(this).closest('tr');
            $row.removeData('serialNumbers').removeData('serializedQty').find('.ts-serialize').text('Serials');
        });
        $('#save_draft_btn').on('click', () => saveDirectTs('Draft'));
        $('#save_intransit_btn').on('click', () => saveDirectTs('In Transit'));
        $('#clear_btn').on('click', clearTsForm);

        let activeSerializationRow = null;
        $('#itemTableBody').on('click', '.ts-serialize', function() {
            const $row = $(this).closest('tr');
            const mcode = $row.find('.mcode_select').val();
            const qty = Number($row.find('.d-qty').val()) || 0;
            if (!mcode || qty < 1) {
                Swal.fire('Select an item and quantity', 'Choose an MCode and enter Qty before adding serial numbers.', 'warning');
                return;
            }
            activeSerializationRow = $row;
            $.ajax({
                url: "{{ route('check_bundle') }}",
                type: 'POST',
                data: { _token: "{{ csrf_token() }}", mcode, qty, branch: $('#source').val() },
                success: function(response) {
                    const $body = $('#ts_serialized_table tbody').empty();
                    let number = 0;
                    (response.components || []).forEach(component => {
                        const count = Math.max(0, Math.ceil(Number(component.needed_qty) || 0));
                        for (let index = 0; index < count; index++) {
                            number++;
                            const $line = $('<tr>');
                            $('<td>').text(number).appendTo($line);
                            $('<td>').text(component.sku).appendTo($line);
                            $('<td>').text(component.mname || '').appendTo($line);
                            const $cell = $('<td>');
                            const listId = 'ts-serial-options-' + number;
                            const $input = $('<input type="text" class="form-control form-control-sm ts-serial-value" autocomplete="off" placeholder="Scan or enter serial number">')
                                .attr('list', listId)
                                .data('mcode', component.sku);
                            const $options = $('<datalist>').attr('id', listId);
                            (component.serial_no || []).forEach(serial => $('<option>').val(serial).appendTo($options));
                            $cell.append($input, $options);
                            $line.append($cell).appendTo($body);
                        }
                    });
                    if (!number) {
                        $('<tr><td colspan="4" class="text-center text-muted">No item units were returned for this quantity.</td></tr>').appendTo($body);
                    }
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('ts_serialized_modal')).show();
                },
                error: function(xhr) {
                    Swal.fire('Unable to load serial numbers', xhr.responseJSON?.message || 'Check the Ship From branch and item quantity.', 'error');
                }
            });
        });

        $('#save_ts_serials_btn').on('click', function() {
            const serials = [];
            const serialKeys = new Set();
            let duplicateSerial = false;
            $('#ts_serialized_table .ts-serial-value').each(function() {
                const value = $(this).val()?.trim();
                if (value) {
                    const mcode = $(this).data('mcode');
                    const key = mcode + '|' + value.toLowerCase();
                    if (serialKeys.has(key)) {
                        duplicateSerial = true;
                        return;
                    }
                    serialKeys.add(key);
                    serials.push({ mcode, serial_number: value });
                }
            });
            if (duplicateSerial) {
                Swal.fire('Duplicate serial number', 'A serial number can only be entered once for each item code.', 'warning');
                return;
            }
            if (activeSerializationRow) {
                activeSerializationRow.data('serialNumbers', serials);
                activeSerializationRow.data('serializedQty', Number(activeSerializationRow.find('.d-qty').val()) || 0);
                activeSerializationRow.find('.ts-serialize').text('Serials (' + serials.length + ')');
            }
            bootstrap.Modal.getOrCreateInstance(document.getElementById('ts_serialized_modal')).hide();
        });

        $('#print_ts_btn').on('click', function() {
            const payload = tsFormPayload('Draft');
            $.ajax({
                url: "{{ route('print_ts') }}",
                type: 'POST',
                data: payload,
                success: response => response.success ? printPdf(response.url) : Swal.fire('Unable to print', response.message || 'Print generation failed.', 'error'),
                error: xhr => Swal.fire('Unable to print', xhr.responseJSON?.message || 'Save the transfer details and try again.', 'error')
            });
        });
    </script>

@endsection
