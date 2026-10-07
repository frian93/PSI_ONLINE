@extends('layout.app')
@section('title', 'Branches')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<style>
    #branch_table {
        width: auto !important;
        table-layout: auto;
    }

    #branch_table td,
    #branch_table th {
        white-space: nowrap;
        padding: 4px 10px;
        line-height: 1.2;
    }

    #branch_table {
        width: 100% !important;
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


    .form-label {
        font-size: 0.875rem;
        /* 14px */
    }
</style>
<div class="d-flex justify-content-between align-items-center mb-3">
    <b class="mb-0">Branches</b>
</div>
<div class="d-flex justify-content-end mb-2">
    <button class="btn btn-dark btn-sm"
        type="button"
        data-bs-toggle="modal"
        data-bs-target="#branchModal">
        + Add Branches
    </button>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-sm" id="branch_table">
        <thead class="table-light">
            <tr>
                <th class="p-2">No</th>
                <th class="p-2">Branch Code</th>
                <th class="p-2">Branch Name</th>
                <th class="p-2">Description</th>
                <th class="p-2">Address</th>
                <th class="p-2">Company Code</th>
                <th class="p-2">View Order</th>
                <th class="p-2">LV</th>
                <th class="p-2">Status</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<!-- Bootstrap 5 Modal -->
<div class="modal fade" id="branchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <!-- Header -->
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-building-fill me-2"></i>
                        Branch Maintenance
                    </h5>
                    <small class="text-muted">
                        Add branch information
                    </small>
                </div>

                <button type="button"
                    class="btn-close btn-close-sm"
                    data-bs-dismiss="modal">
                </button>
            </div>
            <!-- Body -->
            <div class="modal-body bg-light">
                <form id="branchForm">
                    <!-- GENERAL -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <strong>General Information</strong>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">
                                        Branch Code <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        placeholder="Enter branch code"
                                        name="branch_code"
                                        id="branch_code"
                                        required>
                                </div>

                                <div class="col-md-9">
                                    <label class="form-label">
                                        Branch Name <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        placeholder="Enter branch name"
                                        name="branch_name"
                                        id="branch_name" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Company <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="company"
                                        id="company_code" required>
                                        <option value="">Select Company</option>
                                        <option value="SE">SE</option>
                                        <option value="CH">CH</option>
                                        <option value="AFF">AFF</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Region
                                    </label>
                                    <select class="form-select form-select-sm" name="region" id="region">
                                        <option>Select Region</option>

                                        <option value="NCR">[NCR] - National Capital Region</option>
                                        <option value="CAR">[CAR] - Cordillera Administrative Region</option>
                                        <option value="Region I">[Region I] - Ilocos Region</option>
                                        <option value="Region II">[Region II] - Cagayan Valley</option>
                                        <option value="Region III">[Region III] - Central Luzon</option>
                                        <option value="Region IV-A">[Region IV-A] - CALABARZON</option>
                                        <option value="MIMAROPA">[Region IV-B] - MIMAROPA</option>
                                        <option value="Region V">[Region V] - Bicol Region</option>
                                        <option value="Region VI">[Region VI] - Western Visayas</option>
                                        <option value="Region VII">[Region VII] - Central Visayas</option>
                                        <option value="Region VIII">[Region VIII] - Eastern Visayas</option>
                                        <option value="Region IX">[Region IX] - Zamboanga Peninsula</option>
                                        <option value="Region X">[Region X] - Northern Mindanao</option>
                                        <option value="Region XI">[Region XI] - Davao Region</option>
                                        <option value="Region XII">[Region XII] - SOCCSKSARGEN</option>
                                        <option value="Region XIII">[Region XIII] - Caraga</option>
                                        <option value="BARMM">[BARMM] - Bangsamoro Autonomous Region in Muslim Mindanao</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="status"
                                        id="status" required>
                                        <option selected>Select Status</option>
                                        <option value="Open">
                                            Open
                                        </option>

                                        <option value="Closed">
                                            Closed
                                        </option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        placeholder="Enter branch description"
                                        class="form-control form-select-sm"
                                        rows="2"
                                        name="branch_desc"
                                        id="branch_desc" required></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        Address
                                    </label>
                                    <textarea
                                        class="form-control form-control-sm"
                                        rows="2"
                                        placeholder="Enter branch address"
                                        name="branch_address"
                                        id="address"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WAREHOUSE -->
                    <div class="card border-0 shadow-sm mb-3">

                        <div class="card-header bg-white">
                            <strong>Warehouse</strong>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Warehouse Code
                                    </label>
                                    <input
                                        type="text"
                                        placeholder="Enter warehouse code"
                                        class="form-control form-select-sm"
                                        name="warehouse_code"
                                        id="warehouse_code">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        Warehouse Name
                                    </label>
                                    <input
                                        type="text"
                                        placeholder="Enter warehouse name"
                                        class="form-control form-select-sm"
                                        name="warehouse_name"
                                        id="warehouse_name">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PURCHASE -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <strong>Purchase Information</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Purchase Branch
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="purchase_branch"
                                        id="purchase_branch">

                                        <option value="">
                                            Select Branch
                                        </option>
                                        <option value="Y">Y</option>
                                        <option value="N">N</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Purchase Bill To
                                    </label>
                                    <input
                                        class="form-select form-select-sm"
                                        name="purchase_bill_to"
                                        id="purchase_bill_to">
                                    </input>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Prefix
                                    </label>
                                    <input
                                        type="text"
                                        placeholder="Enter purchase prefix"
                                        class="form-control form-select-sm"
                                        name="purchase_prefix"
                                        id="purchase_prefix">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Suffix
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        placeholder="Enter purchase suffix"
                                        name="purchase_suffix"
                                        id="purchase_suffix">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        LV
                                    </label>
                                    <input
                                        type="number"
                                        placeholder="Enter LV"
                                        class="form-control form-control-sm"
                                        name="LV"
                                        id="LV">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        PSI View Order
                                    </label>
                                    <input
                                        type="number"
                                        placeholder="Enter PSI psi order"
                                        class="form-control form-control-sm"
                                        name="psi_vieworder"
                                        id="psi_vieworder">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BRANCH RELATION -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Branch Relationship</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Sub Branch <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="sub_branch"
                                        id="sub_branch" required>
                                        <option value="N" selected>N</option>
                                        <option value="Y">Y</option>

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Main Branch <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="main_branch"
                                        id="main_branch"
                                        disabled>

                                        <option value="">
                                            Select Main Branch
                                        </option>
                                        @foreach($branches as $branch)
                                        <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <button
                    type="button"
                    form="branchForm"
                    class="btn btn-dark btn-sm"
                    id="save_add_branch_btn">
                    Save Branch
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit_branchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <!-- Header -->
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-building-fill me-2"></i>
                        Branch Maintenance
                    </h5>
                    <small class="text-muted">
                        Add branch information
                    </small>
                </div>

                <button type="button"
                    class="btn-close btn-close-sm"
                    data-bs-dismiss="modal">
                </button>
            </div>
            <!-- Body -->
            <div class="modal-body bg-light">
                <form id="branchForm">
                    <!-- GENERAL -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <strong>General Information</strong>
                        </div>
                        <input type="text" id="edit_id" hidden>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">
                                        Branch Code <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        placeholder="Enter branch code"
                                        name="branch_code"
                                        id="edit_branch_code"
                                        required>
                                </div>

                                <div class="col-md-9">
                                    <label class="form-label">
                                        Branch Name <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        placeholder="Enter branch name"
                                        name="branch_name"
                                        id="edit_branch_name" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Company <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="company"
                                        id="edit_company_code" required>
                                        <option value="">Select Company</option>
                                        <option value="SE">SE</option>
                                        <option value="CH">CH</option>
                                        <option value="AFF">AFF</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Region
                                    </label>
                                    <select class="form-select form-select-sm" name="region" id="edit_region">
                                        <option>Select Region</option>

                                        <option value="NCR">[NCR] - National Capital Region</option>
                                        <option value="CAR">[CAR] - Cordillera Administrative Region</option>
                                        <option value="Region I">[Region I] - Ilocos Region</option>
                                        <option value="Region II">[Region II] - Cagayan Valley</option>
                                        <option value="Region III">[Region III] - Central Luzon</option>
                                        <option value="Region IV-A">[Region IV-A] - CALABARZON</option>
                                        <option value="MIMAROPA">[Region IV-B] - MIMAROPA</option>
                                        <option value="Region V">[Region V] - Bicol Region</option>
                                        <option value="Region VI">[Region VI] - Western Visayas</option>
                                        <option value="Region VII">[Region VII] - Central Visayas</option>
                                        <option value="Region VIII">[Region VIII] - Eastern Visayas</option>
                                        <option value="Region IX">[Region IX] - Zamboanga Peninsula</option>
                                        <option value="Region X">[Region X] - Northern Mindanao</option>
                                        <option value="Region XI">[Region XI] - Davao Region</option>
                                        <option value="Region XII">[Region XII] - SOCCSKSARGEN</option>
                                        <option value="Region XIII">[Region XIII] - Caraga</option>
                                        <option value="BARMM">[BARMM] - Bangsamoro Autonomous Region in Muslim Mindanao</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="status"
                                        id="edit_status" required>
                                        <option selected>Select Status</option>
                                        <option value="Open">
                                            Open
                                        </option>

                                        <option value="Closed">
                                            Closed
                                        </option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        placeholder="Enter branch description"
                                        class="form-control form-select-sm"
                                        rows="2"
                                        name="branch_desc"
                                        id="edit_branch_desc" required></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        Address
                                    </label>
                                    <textarea
                                        class="form-control form-control-sm"
                                        rows="2"
                                        placeholder="Enter branch address"
                                        name="branch_address"
                                        id="edit_branch_address"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WAREHOUSE -->
                    <div class="card border-0 shadow-sm mb-3">

                        <div class="card-header bg-white">
                            <strong>Warehouse</strong>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        Warehouse Code
                                    </label>
                                    <input
                                        type="text"
                                        placeholder="Enter warehouse code"
                                        class="form-control form-select-sm"
                                        name="warehouse_code"
                                        id="edit_warehouse_code">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        Warehouse Name
                                    </label>
                                    <input
                                        type="text"
                                        placeholder="Enter warehouse name"
                                        class="form-control form-select-sm"
                                        name="warehouse_name"
                                        id="edit_warehouse_name">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PURCHASE -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <strong>Purchase Information</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Purchase Branch
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="purchase_branch"
                                        id="edit_purchase_branch">

                                        <option value="">
                                            Select Branch
                                        </option>
                                        <option value="Y">Y</option>
                                        <option value="N">N</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Purchase Bill To
                                    </label>
                                    <input
                                        class="form-select form-select-sm"
                                        name="purchase_bill_to"
                                        id="edit_purchase_bill_to">
                                    </input>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Prefix
                                    </label>
                                    <input
                                        type="text"
                                        placeholder="Enter purchase prefix"
                                        class="form-control form-select-sm"
                                        name="purchase_prefix"
                                        id="edit_purchase_prefix">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Suffix
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        placeholder="Enter purchase suffix"
                                        name="purchase_suffix"
                                        id="edit_purchase_suffix">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        LV
                                    </label>
                                    <input
                                        type="number"
                                        placeholder="Enter LV"
                                        class="form-control form-control-sm"
                                        name="LV"
                                        id="edit_LV">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        PSI View Order
                                    </label>
                                    <input
                                        type="number"
                                        placeholder="Enter PSI psi order"
                                        class="form-control form-control-sm"
                                        name="psi_vieworder"
                                        id="edit_psi_vieworder">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BRANCH RELATION -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <strong>Branch Relationship</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Sub Branch <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="sub_branch"
                                        id="edit_sub_branch" required>
                                        <option value="N">N</option>
                                        <option value="Y">Y</option>

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Main Branch <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        class="form-select form-select-sm"
                                        name="main_branch"
                                        id="edit_main_branch"
                                        disabled>

                                        <option value="">
                                            Select Main Branch
                                        </option>
                                        @foreach($branches as $branch)
                                        <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <button
                    type="button"
                    form="branchForm"
                    class="btn btn-dark btn-sm"
                    id="save_edit_branch_btn">
                    Update Branch
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="info_branchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <!-- Header -->
            <div class="modal-header">
                <div class="d-flex justify-content-between align-items-start w-100">
                    <div>
                        <h5 class="modal-title fw-bold" id="info_branch_title">
                            <i class="bi bi-building-fill me-2"></i>
                        </h5>
                        <small class="text-muted">
                            Manage branch information and details
                        </small>
                    </div>
                    <div>
                        <span class="custom-badge badge-success">Open</span>
                    </div>
                </div>
                <button type="button"
                    class="btn-close btn-close-sm"
                    data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body bg-light">
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).on('change', '#sub_branch', function() {
        var sub_branch = $('#sub_branch').val();
        if (sub_branch == "Y") {
            $('#main_branch').prop('disabled', false);
        } else {
            $('#main_branch').prop('disabled', true);
            $('#main_branch').val("");
        }
    });

    $(document).on('click', '#save_add_branch_btn', function() {
        var branch_data = {
            branch_code: $('#branch_code').val(),
            branch_name: $('#branch_name').val(),
            branch_desc: $('#branch_desc').val(),
            company_code: $("#company_code").val(),
            region: $('#region').val(),
            status: $('#status').val(),
            branch_address: $('#address').val(),
            warehouse_code: $('#warehouse_code').val(),
            warehouse_name: $('#warehouse_name').val(),
            purchase_branch: $('#purchase_branch').val(),
            purchase_bill_to: $('#purchase_bill_to').val(),
            purchase_prefix: $('#purchase_prefix').val(),
            purchase_suffix: $('#purchase_suffix').val(),
            LV: $('#LV').val(),
            psi_vieworder: $('#psi_vieworder').val(),
            sub_branch: $('#sub_branch').val(),
            main_branch: $('#main_branch').val()
        }

        Swal.fire({
            title: "Add New Branch?",
            text: "Are you sure you want to add this branch?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            width: '500px',
            padding: '2rem',
            customClass: {
                confirmButton: 'btn btn-outline-dark btn-sm px-4',
                cancelButton: 'btn btn-secondary btn-sm px-4',
                actions: 'gap-2',
                title: 'fs-4',
                htmlContainer: 'fs-6'
            },
            buttonsStyling: false,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('add_branch_data') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        branch_data: branch_data
                    },
                    success: function(response) {
                        $('#branch_table').DataTable().ajax.reload();
                        $('#branchModal').modal('hide');
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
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
                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;
                            let messages = [];

                            $.each(errors, function(field, errorMessages) {
                                messages.push(errorMessages.join('<br>'));
                            });

                            Swal.fire({
                                title: "Validation Error!",
                                html: messages.join('<br>'),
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

                        } else {

                            Swal.fire({
                                title: "Error!",
                                text: xhr.responseJSON?.message ?? "Something went wrong.",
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
                    }
                })
            }
        });
    });

    $(document).on('click', '.btn_update', function() {
        $('#edit_branchModal').modal('show');
        $('#edit_id').val($(this).data('id'));
        $('#edit_branch_code').val($(this).data('branch_code'));
        $('#edit_branch_name').val($(this).data('branch_name'));
        $('#edit_branch_desc').val($(this).data('branch_desc'));
        $('#edit_branch_address').val($(this).data('branch_address'));
        $('#edit_company_code').val($(this).data('company_code'));
        $('#edit_psi_vieworder').val($(this).data('psi_vieworder'));
        $('#edit_LV').val($(this).data('lv'));
        $('#edit_status').val($(this).data('status'));
        $('#edit_region').val($(this).data('region'));
        $('#edit_warehouse_code').val($(this).data('warehouse_code'));
        $('#edit_warehouse_name').val($(this).data('warehouse_name'));
        $('#edit_purchase_branch').val($(this).data('purchase_branch'));
        $('#edit_purchase_bill_to').val($(this).data('purchase_bill_to'));
        $('#edit_purchase_prefix').val($(this).data('purchase_prefix'));
        $('#edit_purchase_suffix').val($(this).data('purchase_suffix'));
        $('#edit_sub_branch').val($(this).data('sub_branch'));
        $('#edit_main_branch').val($(this).data('main_branch'));
    });

    $(document).on('click', '#save_edit_branch_btn', function() {
        var branch_id = $('#edit_id').val();
        var edit_branch_data = {
            id: $('#edit_id').val(),
            branch_code: $('#edit_branch_code').val(),
            branch_name: $('#edit_branch_name').val(),
            branch_desc: $('#edit_branch_desc').val(),
            company_code: $('#edit_company_code').val(),
            region: $('#edit_region').val(),
            status: $('#edit_status').val(),
            branch_address: $('#edit_branch_address').val(),
            warehouse_code: $('#edit_warehouse_code').val(),
            warehouse_name: $('#edit_warehouse_name').val(),
            purchase_branch: $('#edit_purchase_branch').val(),
            purchase_bill_to: $('#edit_purchase_bill_to').val(),
            purchase_prefix: $('#edit_purchase_prefix').val(),
            purchase_suffix: $('#edit_purchase_suffix').val(),
            LV: $('#edit_lv').val(),
            psi_vieworder: $('#edit_psi_vieworder').val(),
            sub_branch: $('#edit_sub_branch').val(),
            main_branch: $('#edit_main_branch').val()
        };

        Swal.fire({
            title: "Branch Update",
            text: "Are you sure you want to update this branch?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            width: '500px',
            padding: '2rem',
            customClass: {
                confirmButton: 'btn btn-outline-dark btn-sm px-4',
                cancelButton: 'btn btn-secondary btn-sm px-4',
                actions: 'gap-2',
                title: 'fs-4',
                htmlContainer: 'fs-6'
            },
            buttonsStyling: false,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('update_branch_data') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        edit_branch_data: edit_branch_data,
                        id: branch_id
                    },
                    success: function(response) {
                        $('#branch_table').DataTable().ajax.reload();
                        $('#edit_branchModal').modal('hide');
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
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
                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;
                            let messages = [];

                            $.each(errors, function(field, errorMessages) {
                                messages.push(errorMessages.join('<br>'));
                            });

                            Swal.fire({
                                title: "Validation Error!",
                                html: messages.join('<br>'),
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

                        } else {

                            Swal.fire({
                                title: "Error!",
                                text: xhr.responseJSON?.message ?? "Something went wrong.",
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
                    }
                })
            }
        });
    })


    $(document).ready(function() {
        $('#branch_table').DataTable({
            destroy: true,
            serverSide: false,
            processing: false,
            pageLength: 15,
            lengthMenu: [15, 25, 50, 65, 80],
            ajax: {
                url: "{{ route('display_branches') }}",
                type: 'GET', //if GET, no need for csrf token
                // data: {_token:''} 

            },
            columns: [{
                    data: 'id'
                },
                {
                    data: 'branch_code'
                },
                {
                    data: 'branch_name'
                },
                {
                    data: 'branch_desc'
                },
                {
                    data: 'branch_address'
                },
                {
                    data: 'company_code'
                },
                {
                    data: 'psi_vieworder'
                },
                {
                    data: 'LV'
                },
                {
                    data: 'status'
                },
                {
                    data: 'action'
                },
            ],
            drawCallback: function() {
                $('[data-toggle="tooltip"]').tooltip({
                    delay: {
                        show: 0,
                        hide: 0
                    }
                });
            }
        });
    });

    $(document).on('click', '.btn_delete', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: "Delete",
            text: "Are you sure you want to delete this branch?",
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
                    url: "{{ route('delete_branch_data') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function(response) {
                        $('#branch_table').DataTable().ajax.reload();
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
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
                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;
                            let messages = [];

                            $.each(errors, function(field, errorMessages) {
                                messages.push(errorMessages.join('<br>'));
                            });

                            Swal.fire({
                                title: "Validation Error!",
                                html: messages.join('<br>'),
                                icon: "error",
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

                        } else {

                            Swal.fire({
                                title: "Error!",
                                text: xhr.responseJSON?.message ?? "Something went wrong.",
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
                    }
                })
            }
        });
    })

    $(document).on('click', '.btn_info', function() {
        var branch_name = $(this).data('branch_name');
        $('#info_branch_title').text(branch_name);
        $('#info_branchModal').modal('show');
    });
</script>
@endsection