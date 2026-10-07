@extends('layout.app')
@section('title', 'RS Summary')

@section('content')
<style>
    #dlist_table {
        width: auto !important;
        table-layout: auto;
    }

    #dlist_table td,
    #dlist_table th {
        white-space: nowrap;
        padding: 4px 10px;
        line-height: 1.2;
    }

    .stat-card {
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        padding: 1rem 1.25rem;
        background: #fff;
    }

    .stat-card .stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6c757d;
        font-weight: 600;
    }

    .stat-card .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #212529;
    }

    .stat-card .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
</style>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <b class="mb-1">Desired List (DList)</b>
    </div>
</div>

<!-- Summary Stat Cards -->

<!-- Upload Card -->
<!-- <span class="mb-0">Upload DList file</span>
<div class="row g-2 align-items-center mb-2">
    <div class="col">
        <input type="file" class="form-control form-control-sm" id="dlist_file" name="dlist_file" accept=".xlsx,.xls,.csv">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-dark btn-sm" type="button" id="dlist_file_upload_btn">
            Upload File
        </button>
    </div>
    <div class="form-text">
        <i class="bi bi-info-circle"></i> Uploading a new file will refresh the table below with the latest records.
    </div>
</div> -->
<div class="row">
    <div class="col-8"></div>
</div>

<div class="d-flex align-items-end gap-2" id="upload-form-row">
    <div class="flex-grow-1" style="max-width: 50rem;">
        <label for="file" class="form-label text-sm">Select Dlist file</label>
        <input type="file" class="form-control form-control-sm" id="dlist_file" name="file" accept=".xlsx,.xls,.csv,.xlsm"
            required>
    </div>

    <div class="flex-shrink-0">
        <button type="submit" id="dlist_file_upload_btn" class="btn btn-dark btn-sm">
            Upload File
        </button>
    </div>
</div>
<div class="form-text mt-1 mb-2">
    <i class="bi bi-info-circle-fill text-dark"></i> Uploading a new file will refresh the table below with the latest records.
</div>
<br>
<!-- Table Card -->


<div class="table-responsive">
    <table class="table table-bordered table-sm" id="dlist_table">
        <thead class="table-light">
            <tr>
                <th class="p-2">No</th>
                <th class="p-2">Code</th>
                <th class="p-2">Newcode</th>
                <th class="p-2">Brand</th>
                <th class="p-2">Model Name</th>
                <th class="p-2">Free Guide</th>
                <th class="p-2">RP</th>
                <th class="p-2">SRP</th>
                <th class="p-2">LC</th>
                <th class="p-2">WA</th>
                <th class="p-2">AP</th>
                <th class="p-2">PLFOB</th>
                <th class="p-2">PLFOBVAT</th>
                <th class="p-2">DP</th>
                <th class="p-2">PS</th>
                <th class="p-2">PO</th>
                <th class="p-2">LV</th>
                <th class="p-2">WH</th>
                <th class="p-2">PLY</th>
                <th class="p-2">SLY</th>
                <th class="p-2">BOH LY</th>
                <th class="p-2">AFF LY</th>
                <th class="p-2">PROD D</th>
                <th class="p-2">Bundle</th>
                <th class="p-2">Purch Free</th>
                <th class="p-2">SKU1</th>
                <th class="p-2">Q1</th>
                <th class="p-2">SKU2</th>
                <th class="p-2">Q2</th>
                <th class="p-2">SKU3</th>
                <th class="p-2">Q3</th>
                <th class="p-2">SKU4</th>
                <th class="p-2">Q4</th>
                <th class="p-2">SKU5</th>
                <th class="p-2">Q5</th>
                <th class="p-2">SKU6</th>
                <th class="p-2">Q6</th>
                <th class="p-2">V Item D</th>
                <th class="p-2">P Vendor C</th>
                <th class="p-2">Ave SE</th>
                <th class="p-2">Ave CH</th>
                <th class="p-2">PC1</th>
                <th class="p-2">PC2</th>
                <th class="p-2">New</th>
                <th class="p-2">WA2</th>
                <th class="p-2">WB</th>
                <th class="p-2">WC</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function formatNumber(value) {
        if (value === null || value === undefined || value === '') return '';
        return parseFloat(value).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    $(document).ready(function() {
        Swal.fire({
            title: 'Loading...',
            text: 'Preparing the table and loading records...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            width: '500px',
            padding: '2rem',
            customClass: {
                title: 'fs-4',
                htmlContainer: 'fs-6'
            },
            didOpen: () => {
                Swal.showLoading();
            }
        });
        var table = $('#dlist_table').DataTable({
            destroy: true,
            serverSide: false,
            processing: false,
            pageLength: 25,
            lengthMenu: [25, 50, 75, 100, 200],
            ajax: {
                url: "{{ route('get_dlist_data') }}",
                type: 'GET',
                dataSrc: function(json) {
                    // Update stat cards once data loads
                    var data = json.data || [];
                    $('#stat_total_items').text(data.length.toLocaleString());
                    $('#table_row_count').text(data.length.toLocaleString() + ' records');

                    var brands = new Set(data.map(row => row.brand).filter(Boolean));
                    $('#stat_total_brands').text(brands.size);

                    $('#stat_last_uploaded').text(new Date().toLocaleDateString());

                    return data;
                }
            },
            columns: [{
                    data: 'id'
                },
                {
                    data: 'code'
                },
                {
                    data: 'newcode'
                },
                {
                    data: 'brand'
                },
                {
                    data: 'model_name'
                },
                {
                    data: 'free_guide'
                },
                {
                    data: 'rp',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'srp',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'lc',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'wa',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'ap',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'plfob',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'plfobvat',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'dp',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'ps'
                },
                {
                    data: 'po'
                },
                {
                    data: 'lv'
                },
                {
                    data: 'wh'
                },
                {
                    data: 'ply'
                },
                {
                    data: 'sly'
                },
                {
                    data: 'boh_ly'
                },
                {
                    data: 'aff_ly'
                },
                {
                    data: 'prod_d'
                },
                {
                    data: 'bundle'
                },
                {
                    data: 'purch_free'
                },
                {
                    data: 'sku1'
                },
                {
                    data: 'q1'
                },
                {
                    data: 'sku2'
                },
                {
                    data: 'q2'
                },
                {
                    data: 'sku3'
                },
                {
                    data: 'q3'
                },
                {
                    data: 'sku4'
                },
                {
                    data: 'q4'
                },
                {
                    data: 'sku5'
                },
                {
                    data: 'q5'
                },
                {
                    data: 'sku6'
                },
                {
                    data: 'q6'
                },
                {
                    data: 'v_item_d'
                },
                {
                    data: 'p_vendor_c'
                },
                {
                    data: 'ave_se',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'ave_ch',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'pc1'
                },
                {
                    data: 'pc2'
                },
                {
                    data: 'new'
                },
                {
                    data: 'wa2',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'wb',
                    render: (data) => formatNumber(data)
                },
                {
                    data: 'wc',
                    render: (data) => formatNumber(data)
                },
            ],
            initComplete: function() {
                Swal.close();
            }
        });


        $('#dlist_file_upload_btn').on('click', function() {
            var file = $('#dlist_file')[0].files[0];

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
                });
                return;
            }

            var formData = new FormData();
            formData.append('dlist_file', file);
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
                    htmlContainer: 'fs-6'
                },
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('upload_dlist') }}",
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
                            confirmButton: 'btn btn-outline-secondary btn-sm px-4',
                            title: 'fs-4',
                            htmlContainer: 'fs-6'
                        },
                        buttonsStyling: false,
                    });
                    table.ajax.reload();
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
                    console.log('Upload error:', xhr.responseText);
                }
            });
        });
    });
</script>
@endsection