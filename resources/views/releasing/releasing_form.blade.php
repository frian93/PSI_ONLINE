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

    @media (max-width: 575.98px) {
        .box-actions {
            width: 100%;
            justify-content: flex-end;
        }

        .box-meta {
            flex-wrap: wrap;
            row-gap: .25rem;
        }
    }

    .container,
    .container-fluid,
    .container-sm,
    .container-md,
    .container-lg,
    .container-xl,
    .container-xxl {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 0;
        width: 100%;
        padding-right: 0;
        padding-left: 0;
        margin-right: auto;
        margin-left: auto;
    }

    .pagination .page-link.active,
    .pagination .active>.page-link {
        z-index: 3;
        color: #fff;
        background-color: #000;
        border-color: #000;
    }

    .select-checkbox:checked {
        background-color: #000;
        border-color: #000;
    }

    .page-link {
        color: #000 !important;
    }

    .page-item.active .page-link {
        color: #fff !important;
    }

    .page-item:last-child .page-link {
        border-top-right-radius: var(--bs-pagination-border-radius);
        border-bottom-right-radius: var(--bs-pagination-border-radius);
    }

    .page-item:not(:first-child) .page-link {
        margin-left: calc(var(--bs-border-width) * -1);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-2">
    <b class="mb-0">Releasing Process</b>
</div>

<div class="mb-2">
    <button type="button" class="btn btn-dark btn-sm" id="save_rs_btn">Save Record</button>
    <button type="button" class="btn btn-dark btn-sm" id="generate_pl_btn">Generate Package List</button>
    <button type="button" class="btn btn-dark btn-sm" id="clear_btn">Clear Fields</button>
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
            <input type="text" class="form-control" id="rs_type" placeholder="Enter RS type">
        </div>
        <div class="row-field">
            <label for="discount">Discount:</label>
            <input type="text" class="form-control" id="discount" placeholder="Enter discount">
        </div>

        <div class="row-field">
            <label for="terms">Terms:</label>
            <input type="text" class="form-control" id="terms" placeholder="Enter terms">
        </div>
        <div class="row-field">
            <label for="address">Address:</label>
            <input type="text" class="form-control" id="address" placeholder="Enter address">
        </div>
    </div>

    <!-- Column 3 -->
    <div class="col-md-4">
        <div class="row-field">
            <label for="buyercode">Buyer Code:</label>
            <input type="text" class="form-control" id="buyer_code" placeholder="Enter buyer code">
        </div>

        <div class="row-field">
            <label for="customerName">Customer:</label>
            <input type="text" class="form-control" id="customer_name" placeholder="Enter customer name">
        </div>

        <div class="row-field">
            <label for="coor">Coor:</label>
            <input type="text" class="form-control" id="coor" placeholder="Enter coor">
        </div>
        <div class="row-field">
            <label for="reference">Reference:</label>
            <input type="text" class="form-control" id="reference" placeholder="Enter reference">
        </div>
    </div>
</div>
<br>
<div class="d-flex justify-content-between align-items-center  mb-2">
    <b class="mb-0">Picked Items</b>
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
                <th style="width: 75px; min-width: 75px;">Final Qty</th>
                <th style="width: 100px; min-width: 100px;">Unit Price</th>
                <th style="width: 100px; min-width: 100px;">Serial No</th>
            </tr>
        </thead>
        <tbody id="itemTableBody">

        </tbody>
    </table>
</div>

<br>

<div class="container-fluid">
    <div class="d-flex align-items-center gap-2 me-3 mt-2">
        <span class="me-1 text-muted" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2 text-dark"></i> Ensure that all items are properly allocated before completing the release process.</span>
    </div>
    <div class="d-flex justify-content-between align-items-center  mb-2">
        <b class="mb-0">Box Allocation</b>
        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#add_box_modal"><i class="bi bi-plus"></i> Add Box &nbsp</button>
    </div>
</div>
<div class="container-fluid">
    <!-- Stats: 2 per row on phones, 4 per row from sm up -->
    <div class="row g-2 g-md-3">
        <div class="col-6 col-sm-3">
            <div class="card p-3 text-center text-sm-start">
                <b class="stat-value" id="total_items">0</b>
                <div class="text-muted small">Total Items</div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card p-3 text-center text-sm-start">
                <b class="stat-value" id="total_boxes">0</b>
                <div class="text-muted small">Total Boxes</div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card p-3 text-center text-sm-start">
                <b class="stat-value" id="total_items_allocated">0</b>
                <div class="text-muted small">Items Allocated</div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card p-3 text-center text-sm-start">
                <b class="stat-value" id="total_items_remaining">0</b>
                <div class="text-muted small">Items Remaining</div>
            </div>
        </div>
    </div>

    <br>

    <div id="box_section">
        <!-- <div class="card">

            <div class="card-header bg-white border-bottom p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

  
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-light bg-dark rounded-3 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                            style="width: 36px; height: 36px; border: 1px solid #000000;">
                            1
                        </div>
                        <div>
                            <div class="fw-semibold">
                                BOX-001
                                <span class="text-muted fw-normal small">— Standard Box</span>
                            </div>
                            <div class="text-muted small">Box ID: BOX-001</div>
                        </div>
                    </div>


                    <div class="d-flex flex-wrap align-items-center gap-3 box-actions">
                        <div class="d-flex flex-wrap gap-3 small text-muted box-meta">
                            <div>Total items <span class="fw-semibold text-dark">3</span></div>
                            <div>Net Weight <span class="fw-semibold text-dark">12.5 kg</span></div>
                            <div>Gross Weight <span class="fw-semibold text-dark">12.5 kg</span></div>
                            <div class="d-none d-md-block">Length <span class="fw-semibold text-dark">12.5 kg</span></div>
                            <div class="d-none d-md-block">Width <span class="fw-semibold text-dark">12.5 kg</span></div>
                            <div class="d-none d-md-block">Height <span class="fw-semibold text-dark">12.5 kg</span></div>
                        </div>

                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-dark" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-dark" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Model code</th>
                                <th>Model name</th>
                                <th>Serial number</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="fw-semibold">CAM-001</span></td>
                                <td>Canon EOS R50</td>
                                <td><span class="badge text-bg-light border font-monospace">SN123456789</span></td>
                                <td class="text-center">1</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-dark" title="Remove">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="fw-semibold">CAM-002</span></td>
                                <td>Sony Alpha A6400</td>
                                <td><span class="badge text-bg-light border font-monospace">SN987654321</span></td>
                                <td class="text-center">1</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-dark" title="Remove">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="fw-semibold">LENS-001</span></td>
                                <td>RF 50mm F1.8</td>
                                <td><span class="badge text-bg-light border font-monospace">SN456789123</span></td>
                                <td class="text-center">1</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-dark" title="Remove">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-sm btn-dark mt-3 w-sm-auto">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add item to box
                </button>
            </div>
        </div>
    </div> -->
    </div>

    <div class="modal fade" id="add_box_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <b>Box Information</b>
                    <div class="d-flex align-items-center gap-2 me-3 mt-2">
                        <span class="me-1 text-muted" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2 text-dark"></i>Enter the box's weight and dimensions below. This information is used to calculate shipping costs and allocate items correctly.</span>
                    </div>
                    <br>
                    <form id="add_box_form">
                        <div class="row g-3">
                            <div class="col-6">
                                <label for="net_weight" class="form-label small fw-semibold">Net Weight</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" min="0" class="form-control" id="net_weight" name="net_weight" placeholder="0.00">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>

                            <div class="col-6">
                                <label for="weight" class="form-label small fw-semibold">Gross Weight</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" min="0" class="form-control" id="weight" name="weight" placeholder="0.00">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>

                            <div class="col-4">
                                <label for="length" class="form-label small fw-semibold">Length</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" min="0" class="form-control" id="length" name="length" placeholder="0.00">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>

                            <div class="col-4">
                                <label for="width" class="form-label small fw-semibold">Width</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" min="0" class="form-control" id="width" name="width" placeholder="0.00">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>

                            <div class="col-4">
                                <label for="height" class="form-label small fw-semibold">Height</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" min="0" class="form-control" id="height" name="height" placeholder="0.00">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-dark btn-sm" id="add_box_btn">Add Box</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="add_item_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <b id="box_title"></b>
                    <div class="d-flex align-items-center gap-2 me-3 mt-2">
                        <span class="me-1 text-muted mb-2" style="font-size: 0.9rem;"> <i class="bi bi-info-circle-fill me-2 text-dark"></i>Select the serial number of the item below. Make sure to select the correct serial number corresponding to the item being allocated to the designated box.</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-end gap-1">
                        <button type="button" class="btn btn-dark btn-sm" id="save_rs_btn">Select All</button>
                        <button type="button" class="btn btn-outline-dark btn-sm" id="generate_pl_btn">Unselect All</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="rs_serialized_table">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-2">No</th>
                                    <th class="p-2">MCode</th>
                                    <th class="p-2">Serial No.</th>
                                    <th class="p-2"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-dark btn-sm" id="add_item_to_box">Add Item</button>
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
    <script>
        // let boxCount = 0;
        // let currentRsItems = [];
        // let unselected_items = [];
        // let current_box = null;

        // function renumberBoxes() {
        //     let newNumber = 0;

        //     $('#box_section .card').each(function() {
        //         newNumber++;
        //         const newBoxId = 'BOX-' + String(newNumber).padStart(3, '0');

        //         // Update the card's own id
        //         $(this).attr('id', 'box_' + newNumber);

        //         // Update the number badge
        //         $(this).find('.card-header .rounded-3').first().text(newNumber);

        //         // Update the box title and "Box ID" line
        //         $(this).find('.card-header .fw-semibold').first().contents().first().replaceWith(newBoxId + ' ');
        //         $(this).find('.card-header .text-muted.small').first().text('Box ID: ' + newBoxId);

        //         // Update the items tbody id
        //         $(this).find('tbody').attr('id', 'box_items_' + newNumber);

        //         // Update all data-box attributes on buttons inside this card
        //         $(this).find('[data-box]').attr('data-box', newNumber);
        //     });

        //     // Keep the counter in sync so the next "Add box" click continues correctly
        //     boxCount = newNumber;
        // }

        // // function populateItemSelect(items) {
        // //     console.log('populateItemSelect called with', items);
        // //     $('#select_items').empty().append('<option value="" selected>Select Item</option>');

        // //     $.each(items, function(index, item) {
        // //         const option = `<option value="${item.mcode}">[${item.mcode}] - ${item.model_name ?? ''}</option>`;
        // //         $('#select_items').append(option);
        // //     });
        // // }

        // $(document).on('click', 'table tbody tr', function(e) {
        //     // Don't double-toggle if the click was directly on the checkbox (or a link/button inside the row)
        //     if ($(e.target).is('input, a, button')) {
        //         return;
        //     }

        //     const checkbox = $(this).find('.select-checkbox');
        //     checkbox.prop('checked', !checkbox.prop('checked'));

        //     // If you're tracking row selection visually
        //     $(this).toggleClass('table-active', checkbox.prop('checked'));

        //     // if (checkbox.is(':checked')) {
        //     //     var temp = $(this).find('.select-checkbox').data('id');
        //     //     selected_items.push(temp);
        //     // }
        // });

        // $(document).on('change', '#rs_no', function() {
        //     var rs_no = $('#rs_no').val();

        //     $.ajax({
        //         url: "{{ route('get_rs_data_for_releasing') }}",
        //         type: "POST",
        //         data: {
        //             _token: "{{ csrf_token() }}",
        //             rs_no: rs_no,
        //         },
        //         success: function(response) {
        //             $('#tdate').val(response.rs_data.tdate);
        //             $('#source').val(response.rs_data.source);
        //             $('#destination').val(response.rs_data.destination);
        //             $('#doc_ref').val('RS#' + rs_no);
        //             $('#rs_type').val(response.rs_data.rs_type);
        //             $('#coor').val(response.rs_data.coor);

        //             // Clear existing rows first
        //             $('#itemTableBody').empty();

        //             // Loop through items and build rows
        //             $.each(response.rs_itemized, function(index, item) {
        //                 const serialBtnClass = parseInt(item.serialized_count) > 0 ?
        //                     'btn-dark' : 'btn-outline-dark';

        //                 const row = `
        //                 <tr>
        //                     <td class="row_no">${index + 1}</td>
        //                     <td>
        //                         <div class="d-flex justify-content-between align-items-center">
        //                             <span class="mcode_display text-truncate" style="max-width:150px;">${item.mcode}</span>
        //                         </div>
        //                     </td>
        //                     <td><input type="text" class="form-control form-control-sm border-0 d-model-name" value="${item.model_name ?? ''}" readonly></td>
        //                     <td><input type="text" class="form-control form-control-sm border-0 d-free-guide" value="${item.free_guide ?? ''}" readonly></td>
        //                     <td><input type="text" class="form-control form-control-sm border-0 d-fqty" value="${item.final_qty ?? ''}" readonly></td>
        //                     <td><input type="text" class="form-control form-control-sm border-0 d-unit_price" value="${item.unit_price ?? ''}" readonly></td>
        //                     <td><button class="btn ${serialBtnClass} btn-sm serial_btn" data-id="${index + 1}" data-mcode="${item.mcode}">Serialized</button></td>
        //                 </tr>
        //             `;
        //                 $('#itemTableBody').append(row);
        //             });

        //             currentRsItems = response.rs_itemized;
        //         },
        //         error: function(xhr) {
        //             console.error('Save failed:', xhr.responseText);
        //         }
        //     });
        // });


        // // tracks how many boxes have been added

        // $(document).on('click', '#add_box_btn', function() {
        //     $('#add_box_modal').modal('hide');

        //     boxCount++;

        //     const boxNumber = boxCount;
        //     const boxId = 'BOX-' + String(boxNumber).padStart(3, '0');

        //     const boxCardHtml = `
        //     <div class="card mb-3" id="box_${boxNumber}">
        //         <!-- Box Header -->
        //         <div class="card-header bg-white border-bottom p-3">
        //             <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

        //                 <!-- Left -->
        //                 <div class="d-flex align-items-center gap-3">
        //                     <div class="text-light bg-dark rounded-3 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
        //                         style="width: 36px; height: 36px; border: 1px solid #000000;">
        //                         ${boxNumber}
        //                     </div>
        //                     <div>
        //                         <div class="fw-semibold">
        //                             ${boxId}
        //                             <span class="text-muted fw-normal small">— Standard Box</span>
        //                         </div>
        //                         <div class="text-muted small">Box ID: ${boxId}</div>
        //                     </div>
        //                 </div>

        //                 <!-- Right: meta + actions -->
        //                 <div class="d-flex flex-wrap align-items-center gap-3 box-actions">
        //                     <div class="d-flex flex-wrap gap-3 small text-muted box-meta">
        //                         <div>Total items <span class="fw-semibold text-dark">0</span></div>
        //                         <div>Net Weight <span class="fw-semibold text-dark">0 kg</span></div>
        //                         <div>Gross Weight <span class="fw-semibold text-dark">0 kg</span></div>
        //                         <div class="d-none d-md-block">Length <span class="fw-semibold text-dark">0 cm</span></div>
        //                         <div class="d-none d-md-block">Width <span class="fw-semibold text-dark">0 cm</span></div>
        //                         <div class="d-none d-md-block">Height <span class="fw-semibold text-dark">0 cm</span></div>
        //                     </div>

        //                     <div class="d-flex gap-1">
        //                         <button type="button" class="btn btn-sm btn-dark edit_box_btn" title="Edit" data-box="${boxNumber}">
        //                             <i class="bi bi-pencil"></i>
        //                         </button>
        //                         <button type="button" class="btn btn-sm btn-dark delete_box_btn" title="Delete" data-box="${boxNumber}">
        //                             <i class="bi bi-trash"></i>
        //                         </button>
        //                     </div>
        //                 </div>
        //             </div>
        //         </div>

        //         <!-- Box Body -->
        //         <div class="card-body p-3">
        //             <div class="table-responsive">
        //                 <table class="table table-sm table-hover align-middle mb-0">
        //                     <thead class="table-light">
        //                         <tr>
        //                             <th>No</th>
        //                             <th>Model code</th>
        //                             <th>Serial number</th>
        //                             <th class="text-end"></th>
        //                         </tr>
        //                     </thead>
        //                     <tbody id="box_items_${boxNumber}">
        //                         <tr>
        //                             <td colspan="5" class="text-center text-muted small py-3">No items added yet.</td>
        //                         </tr>
        //                     </tbody>
        //                 </table>
        //             </div>

        //             <button type="button" class="btn btn-sm btn-dark mt-3 add_item_btn" data-box_no="${boxNumber}">
        //                 <i class="bi bi-plus-lg me-1"></i>
        //                 Add item to box
        //             </button>
        //         </div>
        //     </div>
        //     `;

        //     $('#box_section').append(boxCardHtml);
        // });

        // $(document).on('click', '.delete_box_btn', function() {
        //     const boxNumber = $(this).data('box');
        //     const boxId = 'BOX-' + String(boxNumber).padStart(3, '0');

        //     Swal.fire({
        //         title: "Are you sure?",
        //         text: "Press 'Yes' to proceed",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "Yes",
        //         cancelButtonText: "Cancel",
        //         confirmButtonColor: "#3085d6",
        //         cancelButtonColor: "#d33",
        //         width: '400px',
        //         padding: '2rem',
        //         customClass: {
        //             confirmButton: 'btn btn-dark btn-sm px-4',
        //             cancelButton: 'btn btn-outline-dark btn-sm px-4',
        //             actions: 'gap-2',
        //             title: 'fs-4',
        //             htmlContainer: 'fs-6'
        //         },
        //         buttonsStyling: false,
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             $('#box_' + boxNumber).fadeOut(200, function() {
        //                 $(this).remove();
        //                 renumberBoxes();
        //             });
        //         }
        //     });
        // });

        // $(document).on('click', '.add_item_btn', function() {
        //     var box_no = $(this).data('box_no');
        //     var rs_no = $('#rs_no').val();
        //     current_box = $(this).data('box_no');

        //     $('#box_title').text('BOX-' + String(box_no).padStart(3, '0') + ' items');

        //     if ($.fn.DataTable.isDataTable('#rs_serialized_table')) {
        //         $('#rs_serialized_table').DataTable().destroy();
        //     }

        //     $('#rs_serialized_table').DataTable({
        //         destroy: true,
        //         serverSide: false,
        //         processing: false,
        //         responsive: true,
        //         ajax: {
        //             url: "/get_serialized_items/" + rs_no,
        //             type: 'GET',
        //             data: {
        //                 unselected_items: unselected_items
        //             }
        //         },
        //         columns: [{
        //                 data: 'id'
        //             },
        //             {
        //                 data: 'mcode'
        //             },
        //             {
        //                 data: 'serial_number'
        //             },
        //             {
        //                 data: 'check'
        //             },
        //         ],
        //     });
        //     $('#add_item_modal').modal('show');
        // });

        // $(document).on('click', '#add_item_to_box', function() {
        //     // let selected_items = [];
        //     // unselected_items = [];

        //     // $('.select-checkbox').each(function() {

        //     //     let id = $(this).data('id');

        //     //     if ($(this).is(':checked')) {
        //     //         selected_items.push(id);
        //     //     } else {
        //     //         unselected_items.push(id);
        //     //     }

        //     // });
        //     let selected_items = [];

        //     let table = $('#rs_serialized_table').DataTable();

        //     table.rows().every(function() {

        //         let rowData = this.data();

        //         let checkbox = $(this.node()).find('.select-checkbox');

        //         if (checkbox.is(':checked')) {

        //             selected_items.push({
        //                 id: rowData.id,
        //                 mcode: rowData.mcode,
        //                 serial_number: rowData.serial_number
        //             });

        //         }

        //     });

        //     let tbody = $('#box_items_' + current_box);

        //     // Remove "No items added yet"
        //     tbody.empty();

        //     selected_items.forEach(function(item, index) {

        //         tbody.append(`
        //             <tr>
        //                 <td>${index + 1}</td>
        //                 <td>${item.mcode}</td>
        //                 <td>${item.serial_number}</td>
        //                 <td class="text-end">
        //                     <button type="button"
        //                             class="btn btn-sm btn-outline-danger remove-box-item"
        //                             data-id="${item.id}">
        //                         <i class="bi bi-trash"></i>
        //                     </button>
        //                 </td>
        //             </tr>
        //         `);

        //     });
        //     console.log(selected_items);
        // });

        let boxCount = 0;
        let currentRsItems = [];

        // IDs of items that are currently allocated to any box
        let allocated_items = [];

        // Currently opened box
        let current_box = null;
        let total_boxes = 0;
        let total_items_allocated = 0;
        let total_items_picked = 0;


        /* =========================================================
           BOX HELPERS
        ========================================================= */

        function getBoxItems(boxNumber) {
            const box = $('#box_' + boxNumber);
            if (!box.length) {
                return [];
            }

            const items = [];
            box.find('tbody tr').each(function() {
                const row = $(this);
                const itemId = row.data('id');

                if (itemId) {
                    items.push(itemId);
                }
            });
            return items;
        }


        function updateBoxMeta(boxNumber) {
            const box = $('#box_' + boxNumber);
            if (!box.length) {
                return;
            }
            const itemCount = box.find('tbody tr[data-id]').length;
            box.find('.box-meta div:first-child .fw-semibold')
                .text(itemCount);
        }


        function rebuildAllocatedItems() {
            allocated_items = [];
            $('#box_section .card').each(function() {
                $(this).find('tbody tr[data-id]').each(function() {
                    const row = $(this);
                    allocated_items.push({
                        id: row.data('id'),
                        mcode: row.data('mcode'),
                        serial_number: row.data('serial')
                    });
                });
            });
            console.log('Allocated Items:', allocated_items);
        }


        function getAllocatedIds() {
            return allocated_items.map(function(item) {
                return item.id;
            });
        }


        function renumberBoxes() {
            let newNumber = 0;
            $('#box_section .card').each(function() {
                newNumber++;
                const newBoxId =
                    'BOX-' + String(newNumber).padStart(3, '0');
                // Update card ID
                $(this).attr('id', 'box_' + newNumber);
                // Update number badge
                $(this).find('.card-header .rounded-3').first().text(newNumber);
                // Update box title
                $(this).find('.card-header .fw-semibold').first().contents().first().replaceWith(newBoxId + ' ');
                // Update Box ID text
                $(this).find('.card-header .text-muted.small').first().text('Box ID: ' + newBoxId);
                // Update tbody ID
                $(this).find('tbody').attr('id', 'box_items_' + newNumber);
                // Update buttons
                $(this).find('[data-box]').attr('data-box', newNumber);
                $(this).find('[data-box_no]').attr('data-box_no', newNumber);
            });
            boxCount = newNumber;
            // Rebuild allocated items after renumbering
            rebuildAllocatedItems();
        }


        /* =========================================================
           ROW CLICK / CHECKBOX
        ========================================================= */

        $(document).on('click', 'table tbody tr', function(e) {
            // Don't toggle when clicking checkbox/button/link directly
            if ($(e.target).is('input, a, button, i')) {
                return;
            }
            const checkbox = $(this).find('.select-checkbox');
            if (!checkbox.length) {
                return;
            }
            checkbox.prop(
                'checked',
                !checkbox.prop('checked')
            );
            $(this).toggleClass(
                'table-active',
                checkbox.prop('checked')
            );
        });


        /* =========================================================
           LOAD RS DATA
        ========================================================= */

        $(document).on('change', '#rs_no', function() {
            const rs_no = $('#rs_no').val();
            $.ajax({
                url: "{{ route('get_rs_data_for_releasing') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rs_no: rs_no
                },
                success: function(response) {
                    const rs_item_arr_size = response.rs_itemized.length;
                    let total_qty = 0;
                    for (let i = 0; i < rs_item_arr_size; i++) {
                        total_qty += Number(response.rs_itemized[i].final_qty) || 0;
                    }

                    total_items_picked = total_qty;
                    $('#total_items').text(total_qty);
                    $('#total_items_remaining').text(total_qty);

                    $('#tdate').val(response.rs_data.tdate);
                    $('#source').val(response.rs_data.source);
                    $('#destination').val(response.rs_data.destination);
                    $('#doc_ref').val('RS#' + rs_no);
                    $('#rs_type').val(response.rs_data.rs_type);
                    $('#coor').val(response.rs_data.coor);
                    /* Clear existing item rows */
                    $('#itemTableBody').empty();

                    /* Build item rows */
                    $.each(
                        response.rs_itemized,
                        function(index, item) {
                            const serialBtnClass = parseInt(item.serialized_count) > 0 ? 'btn-dark' : 'btn-outline-dark';
                            const row = `
                                <tr>
                                    <td class="row_no">
                                        ${index + 1}
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span
                                                class="mcode_display text-truncate"
                                                style="max-width:150px;">
                                                ${item.mcode}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm border-0 d-model-name"
                                            value="${item.model_name ?? ''}"
                                            readonly>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm border-0 d-free-guide"
                                            value="${item.free_guide ?? ''}"
                                            readonly>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm border-0 d-fqty"
                                            value="${item.final_qty ?? ''}"
                                            readonly>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm border-0 d-unit_price"
                                            value="${item.unit_price ?? ''}"
                                            readonly>
                                    </td>
                                    <td>
                                        <button
                                            class="btn ${serialBtnClass} btn-sm serial_btn"
                                            data-id="${index + 1}"
                                            data-mcode="${item.mcode}">
                                            Serialized
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $('#itemTableBody').append(row);
                        }
                    );
                    currentRsItems = response.rs_itemized;
                },
                error: function(xhr) {
                    console.error(
                        'Save failed:',
                        xhr.responseText
                    );
                }
            });
        });

        /* =========================================================
           ADD BOX
        ========================================================= */

        $(document).on('click', '#add_box_btn', function() {
            /* ---------------------------------------------------
               1. Grab values from the Add Box modal form
            --------------------------------------------------- */
            total_boxes++;
            const net_weight = parseFloat($('#net_weight').val()) || 0;
            const weight = parseFloat($('#weight').val()) || 0; // gross weight
            const length = parseFloat($('#length').val()) || 0;
            const width = parseFloat($('#width').val()) || 0;
            const height = parseFloat($('#height').val()) || 0;

            $('#add_box_modal').modal('hide');
            boxCount++;
            const boxNumber = boxCount;
            const boxId = 'BOX-' + String(boxNumber).padStart(3, '0');
            $('#total_boxes').text(total_boxes);
            const boxCardHtml = `
            <div class="card mb-3" id="box_${boxNumber}">

                <!-- BOX HEADER -->
                <div class="card-header bg-white border-bottom p-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <!-- LEFT -->
                        <div class="d-flex align-items-center gap-3">
                            <div class="text-light bg-dark rounded-3 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                style="width:36px; height:36px; border:1px solid #000000;">
                                ${boxNumber}
                            </div>
                            <div>
                                <div class="fw-semibold">
                                    ${boxId}
                                    <span class="text-muted fw-normal small">— Standard Box</span>
                                </div>
                                <div class="text-muted small">Box ID: ${boxId}</div>
                            </div>
                        </div>

                        <!-- RIGHT -->
                        <div class="d-flex flex-wrap align-items-center gap-3 box-actions">
                            <div class="d-flex flex-wrap gap-3 small text-muted box-meta">
                                <div>Total items <span class="fw-semibold text-dark">0</span></div>
                                <div>Net Weight <span class="fw-semibold text-dark">${net_weight}</span> kg</div>
                                <div>Gross Weight <span class="fw-semibold text-dark">${weight}</span> kg</div>
                                <div class="d-none d-md-block">Length <span class="fw-semibold text-dark">${length}</span> cm</div>
                                <div class="d-none d-md-block">Width <span class="fw-semibold text-dark">${width}</span> cm</div>
                                <div class="d-none d-md-block">Height <span class="fw-semibold text-dark">${height}</span> cm</div>
                            </div>

                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-dark edit_box_btn" title="Edit" data-box="${boxNumber}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-dark delete_box_btn" title="Delete" data-box="${boxNumber}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BOX BODY -->
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Model code</th>
                                    <th>Serial number</th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody id="box_items_${boxNumber}">
                                <tr>
                                    <td colspan="4" class="text-center text-muted small py-3">
                                        No items added yet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-sm btn-dark mt-3 add_item_btn" data-box_no="${boxNumber}">
                        <i class="bi bi-plus-lg me-1"></i>
                        Add item to box
                    </button>
                </div>
            </div>
            `;
            $('#box_section').append(boxCardHtml);
            /* ---------------------------------------------------
               2. Reset the modal form for the next box
            --------------------------------------------------- */
            $('#add_box_form')[0].reset();
        });

        /* =========================================================
           DELETE BOX
        ========================================================= */

        $(document).on('click', '.delete_box_btn', function() {
            const boxNumber = $(this).data('box');
            const boxId = 'BOX-' + String(boxNumber).padStart(3, '0');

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
                    confirmButton: 'btn btn-dark btn-sm px-4',
                    cancelButton: 'btn btn-outline-dark btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    total_boxes--;
                    $('#total_boxes').text(total_boxes);
                    $('#box_' + boxNumber)
                        .fadeOut(200, function() {
                            $(this).remove();
                            renumberBoxes();
                        });
                }
            });
        });


        /* =========================================================
           OPEN ADD ITEM MODAL
        ========================================================= */

        $(document).on('click', '.add_item_btn', function() {
            current_box = $(this).data('box_no');
            const rs_no = $('#rs_no').val();

            $('#box_title').text('BOX-' + String(current_box).padStart(3, '0') + ' items');

            /* Destroy existing DataTable */
            if ($.fn.DataTable.isDataTable('#rs_serialized_table')) {
                $('#rs_serialized_table').DataTable().destroy();
            }
            /* Load available serialized items */
            $('#rs_serialized_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                responsive: true,
                ajax: {
                    url: "/get_serialized_items/" + rs_no,
                    type: 'GET',
                    data: {
                        unselected_items: getAllocatedIds()
                    }
                },
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'mcode'
                    },
                    {
                        data: 'serial_number'
                    },
                    {
                        data: 'check'
                    }
                ]
            });
            $('#add_item_modal').modal('show');
        });


        /* =========================================================
           ADD SELECTED ITEMS TO BOX
        ========================================================= */
        $(document).on('click', '#add_item_to_box', function() {
            const selected_items = [];
            const table = $('#rs_serialized_table').DataTable();

            /* Get selected DataTable rows */
            table.rows().every(function() {
                const rowData = this.data();
                const checkbox = $(this.node()).find('.select-checkbox');
                if (checkbox.is(':checked')) {
                    selected_items.push({
                        id: rowData.id,
                        mcode: rowData.mcode,
                        serial_number: rowData.serial_number
                    });
                }
            });


            /* No selection */
            if (selected_items.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No items selected',
                    text: 'Please select at least one item.',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-dark btn-sm px-4'
                    },
                    buttonsStyling: false
                });
                return;
            }

            /* Add items to current box */
            const tbody = $('#box_items_' + current_box);

            /* Remove empty message */
            tbody.find('tr').filter(function() {
                return $(this)
                    .find('td')
                    .first()
                    .text()
                    .trim() ===
                    'No items added yet.';
            }).remove();

            /* Append selected items */
            selected_items.forEach(function(item) {
                const row = `
                <tr
                    data-id="${item.id}"
                    data-mcode="${item.mcode}"
                    data-serial="${item.serial_number}">
                    <td class="box-row-no"></td>
                    <td>
                        ${item.mcode}
                    </td>
                    <td>
                        ${item.serial_number}
                    </td>
                    <td class="text-end">
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-dark remove-box-item"
                            data-id="${item.id}">

                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
                tbody.append(row);
                /* Add to global allocation */
                if (!allocated_items.some(x => x.id == item.id)) {
                    allocated_items.push(item);
                }

            });


            /* Renumber rows */
            tbody.find('tr').each(function(index) {
                $(this).find('.box-row-no').text(index + 1);
            });

            /* Update box metadata */

            updateBoxMeta(current_box);
            console.log('Selected Items:', selected_items);

            console.log('Allocated Items:', allocated_items);
            $('#total_items_allocated').text(allocated_items.length);
            $('#total_items_remaining').text(total_items_picked - allocated_items.length);

            $('#add_item_modal').modal('hide');
        });


        /* =========================================================
           REMOVE ITEM FROM BOX
        ========================================================= */

        // $(document).on('click', '.remove-box-item', function() {
        //     const itemId = $(this).data('id');
        //     const row = $(this).closest('tr');
        //     row.remove();

        //     /* Remove from allocated_items */
        //     allocated_items = allocated_items.filter(function(item) {
        //         return item.id != itemId;
        //     });

        //     const box = $(this).closest('.card');

        //     const boxNumber = box.attr('id').replace('box_', '');


        //     /* If box becomes empty */
        //     const tbody = $('#box_items_' + boxNumber);

        //     if (tbody.find('tr[data-id]').length === 0) {
        //         tbody.html(`
        //         <tr>
        //             <td
        //                 colspan="4"
        //                 class="text-center text-muted small py-3">
        //                 No items added yet.
        //             </td>
        //         </tr>
        //     `);
        //     } else {
        //         /* Renumber */
        //         tbody.find('tr[data-id]').each(function(index) {
        //             $(this).find('.box-row-no').text(index + 1);
        //         });
        //     }

        //     updateBoxMeta(boxNumber);
        //     console.log('Removed item:', itemId);
        //     console.log('Allocated Items:', allocated_items);
        //     $('#total_items_allocated').text(allocated_items.length);
        // });

        $(document).on('click', '.remove-box-item', function() {

            const itemId = $(this).data('id');
            const row = $(this).closest('tr');

            /* Get box BEFORE removing the row */
            const box = $(this).closest('.card');
            const boxId = box.attr('id');

            if (!boxId) {
                console.error('Box ID is missing:', box[0]);
                return;
            }

            const boxNumber = boxId.replace('box_', '');

            /* Remove row */
            row.remove();

            /* Remove from allocated_items */
            allocated_items = allocated_items.filter(function(item) {
                return item.id != itemId;
            });
            /* If box becomes empty */
            const tbody = $('#box_items_' + boxNumber);
            if (tbody.find('tr[data-id]').length === 0) {
                tbody.html(`
                    <tr>
                        <td
                            colspan="4"
                            class="text-center text-muted small py-3">
                            No items added yet.
                        </td>
                    </tr>
                `);

            } else {
                /* Renumber */
                tbody.find('tr[data-id]').each(function(index) {
                    $(this).find('.box-row-no').text(index + 1);
                });
            }

            updateBoxMeta(boxNumber);
            console.log('Removed item:', itemId);
            console.log('Box:', boxNumber);
            console.log('Allocated Items:', allocated_items);

            $('#total_items_allocated').text(allocated_items.length);
            $('#total_items_remaining').text(total_items_picked - allocated_items.length);
        });


        /* =========================================================
           OPTIONAL: EDIT BOX
        ========================================================= */

        $(document).on('click', '.edit_box_btn', function() {
            const boxNumber = $(this).data('box');
            current_box = boxNumber;
            console.log('Editing box:', current_box);
        });


        $(document).on('click', '#generate_pl_btn', function() {
            /* ---------------------------------------------------
               1. Basic validation
            --------------------------------------------------- */
            const rs_no = $('#rs_no').val();
            if (!rs_no || rs_no === 'Select RS No') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No RS selected',
                    text: 'Please select an RS No before generating the packing list.',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-dark btn-sm px-4'
                    },
                    buttonsStyling: false
                });
                return;
            }

            if ($('#box_section .card').length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No boxes added',
                    text: 'Please add at least one box with items before generating the packing list.',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-dark btn-sm px-4'
                    },
                    buttonsStyling: false
                });
                return;
            }

            /* ---------------------------------------------------
               2. Header info (from the top form fields)
            --------------------------------------------------- */
            const header = {
                rs_no: rs_no,
                tdate: $('#tdate').val() || '',
                source: $('#source').val() || '',
                destination: $('#destination').val() || '',
                rs_type: $('#rs_type').val() || '',
                discount: $('#discount').val() || '',
                terms: $('#terms').val() || '',
                address: $('#address').val() || '',
                buyer_code: $('#buyer_code').val() || '',
                customer_name: $('#customer_name').val() || '',
                coor: $('#coor').val() || '',
                reference: $('#reference').val() || ''
            };

            /* ---------------------------------------------------
               3. Pull each box's info + items directly from the DOM
            --------------------------------------------------- */
            const boxes = [];
            let grandTotalWeight = 0;

            $('#box_section .card').each(function() {
                const card = $(this);
                const boxId = card.attr('id'); // box_1, box_2, ...
                const boxNumber = boxId.replace('box_', '');
                const boxLabel = 'BOX-' + String(boxNumber).padStart(3, '0');

                // Meta values are rendered in this order:
                // Total items, Net Weight, Gross Weight, Length, Width, Height
                const metaVals = [];
                card.find('.box-meta > div').each(function() {
                    metaVals.push($(this).find('.fw-semibold').text().trim());
                });

                const netWeight = parseFloat(metaVals[1]) || 0;
                const grossWeight = parseFloat(metaVals[2]) || 0;
                const length = parseFloat(metaVals[3]) || 0;
                const width = parseFloat(metaVals[4]) || 0;
                const height = parseFloat(metaVals[5]) || 0;

                grandTotalWeight += grossWeight;

                const items = [];
                card.find('tbody tr[data-id]').each(function() {
                    const row = $(this);
                    items.push({
                        mcode: row.data('mcode') || '',
                        serial_number: row.data('serial') || ''
                    });
                });

                boxes.push({
                    label: boxLabel,
                    netWeight,
                    grossWeight,
                    length,
                    width,
                    height,
                    items
                });
            });

            /* ---------------------------------------------------
               4. Build the printable packing list HTML
            --------------------------------------------------- */
            let boxRowsHtml = '';
            boxes.forEach(function(box) {
                boxRowsHtml += `
            <tr>
                <td>${box.label}</td>
                <td>${box.items.length} item(s)</td>
                <td>${box.grossWeight.toFixed(2)}</td>
                <td>${box.length}</td>
                <td>${box.width}</td>
                <td>${box.height}</td>
            </tr>`;
            });

            // let summaryRowsHtml = '';
            // boxes.forEach(function(box) {
            //     box.items.forEach(function(item, idx) {
            //         summaryRowsHtml += `
            //     <tr>
            //         <td>${idx === 0 ? box.label : ''}</td>
            //         <td>${item.mcode}</td>
            //         <td>${item.serial_number}</td>
            //         <td>${idx === 0 ? box.grossWeight.toFixed(2) : ''}</td>
            //         <td>${idx === 0 ? (box.length + 'x' + box.width + 'x' + box.height) : ''}</td>
            //     </tr>`;
            //     });
            // });

            let summaryRowsHtml = '';
            boxes.forEach(function(box) {

                // Group items in this box by mcode, counting quantity
                const mcodeGroups = {};
                box.items.forEach(function(item) {
                    if (!mcodeGroups[item.mcode]) {
                        mcodeGroups[item.mcode] = 0;
                    }
                    mcodeGroups[item.mcode]++;
                });

                const mcodeKeys = Object.keys(mcodeGroups);

                mcodeKeys.forEach(function(mcode, idx) {
                    summaryRowsHtml += `
                        <tr>
                            <td>${idx === 0 ? box.label : ''}</td>
                            <td>${mcode}</td>
                            <td>${mcodeGroups[mcode]}</td>
                            <td>${idx === 0 ? box.grossWeight.toFixed(2) : ''}</td>
                            <td>${idx === 0 ? (box.length + 'x' + box.width + 'x' + box.height) : ''}</td>
                        </tr>`;
                });
            });

            const packingListHtml = `
            <!DOCTYPE html>
            <html>
            <head>
            <meta charset="UTF-8">
            <title>Packing List - ${header.rs_no}</title>
            <style>
                * { box-sizing: border-box; }
                body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111;
                    max-width: 780px; margin: 20px auto; padding: 20px; }
                .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
                .header .logo { font-size: 20px; font-weight: bold; with:500px; height:auto;}
                .header .logo img{width:200px; height:auto;}
                .header .title { font-size: 26px; font-weight: bold; }
                .box { border: 1px solid #000; margin-bottom: 12px; }
                .box-title { background: #f0f0f0; font-weight: bold; padding: 4px 8px; border: 1px solid #000; }
                .box-content { padding: 6px 8px; border: 0px solid transparent;}
                .row { display: flex; gap: 20px; }
                .col { flex: 1; }
                .field { margin: 3px 0; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
                table, th, td { border: 1px solid #000; }
                th, td { padding: 5px 8px; text-align: left; font-size: 12px; }
                th { background: #f0f0f0; font-weight: bold; }
                .right { text-align: right; }
                .kv-table td:first-child { font-weight: bold; width: 40%; background: #fafafa; }
                .footer { text-align: center; margin-top: 15px; font-size: 12px; }
                .footer .thanks { font-style: italic; font-weight: bold; margin-top: 6px; }
                @page { size: letter portrait; margin: 12mm; }
                @media print {
                    body { margin: 0; padding: 0; }
                    .box, table, .row { page-break-inside: avoid; }
                    tr { page-break-inside: avoid; }
                }
            </style>
            </head>
            <body>

            <div class="header">
                <div class="logo"><img src="{{ asset('images/camerahaus logo rectangle.png') }}" alt="Description of the image"></div>
                <div class="title">PACKING LIST</div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="box-title">SHIP FROM</div>
                    <div class="box-content">Company Name</div>
                    <div class="box-content">Street Address</div>
                    <div class="box-content">City, ST ZIP</div>
                    <div class="box-content">Phone: 000-000-0000</div>
                    <div class="box-content">Fax: 000-000-0000</div>
                    <div class="box-content">Email: name@company.com</div>
                </div>
                <br>
                <div class="col">
                    <table class="kv-table">
                        <tr><td>RS NO:</td><td>${header.rs_no}</td></tr>
                        <tr><td>DATE:</td><td>${header.tdate}</td></tr>
                        <tr><td>RS TYPE:</td><td>${header.rs_type}</td></tr>
                        <tr><td>REFERENCE:</td><td>${header.reference}</td></tr>
                        <tr><td>COOR:</td><td>${header.coor}</td></tr>
                        <tr><td>&nbsp;</td><td>&nbsp;</td></tr>
                        <tr><td>&nbsp;</td><td>&nbsp;</td></tr>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="box-title">SHIP TO DESTINATION</div>
                    <div class="box-content">Name</div>
                    <div class="box-content">Company Name</div>
                    <div class="box-content">${header.destination}</div>
                    <div class="box-content">Address</div>
                    <div class="box-content">Fax: 000-000-0000</div>
                </div>
                <br>
                <div class="col">
                    <div class="box-title">BILL TO</div>
                    <div class="box-content">Name</div>
                    <div class="box-content">Company Name</div>
                    <div class="box-content">${header.destination}</div>
                    <div class="box-content">Address</div>
                    <div class="box-content">Fax: 000-000-0000</div>
                </div>
            </div>

            <br>
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">BOX #</th>
                        <th rowspan="2">CONTENTS</th>
                        <th rowspan="2">WEIGHT (KG)</th>
                        <th colspan="3"><center>SIZE (CM)</center></th>
                    </tr>
                    <tr><th>LENGTH</th><th>WIDTH</th><th>HEIGHT</th></tr>
                </thead>
                <tbody>
                    ${boxRowsHtml}
                    <tr>
                        <td colspan="2" class="right"><strong>TOTAL WEIGHT:</strong></td>
                        <td><strong>${grandTotalWeight.toFixed(2)}</strong></td>
                        <td colspan="3"></td>
                    </tr>
                </tbody>
            </table>

            <div class="box-title"">PACKING LIST SUMMARY</div>
            <table style="margin-top:0;" class="table table-borderless">
                <thead>
                    <tr><th>BOX</th><th>MCODE</th><th>QTY</th><th>WEIGHT (KG)</th><th>LxWxH (CM)</th></tr>
                </thead>
                <tbody>${summaryRowsHtml}</tbody>
            </table>

            </body>
            </html>
            `;

            /* ---------------------------------------------------
               5. Open in a new window and trigger print
            --------------------------------------------------- */
            const printWindow = window.open('', '_blank', 'width=900,height=1000');
            printWindow.document.open();
            printWindow.document.write(packingListHtml);
            printWindow.document.close();

            printWindow.onload = function() {
                printWindow.focus();
                printWindow.print();
            };
        });
    </script>



    @endsection