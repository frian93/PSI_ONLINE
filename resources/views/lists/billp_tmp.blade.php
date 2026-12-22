@extends('layout.app')
@section('title', 'RS Summary')

@section('content')
    <style>
        #masterlist_table {
            width: auto !important;
            table-layout: auto;
        }

        #masterlist_table td,
        #masterlist_table th {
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
            <b class="mb-1">Master List</b>
        </div>
    </div>

    <div class="d-flex align-items-end gap-2" id="upload-form-row">
        <div class="flex-grow-1" style="max-width: 50rem;">
            <label for="file" class="form-label text-sm">Select file</label>
            <input type="file" class="form-control form-control-sm" id="masterlist_file" name="file"
                accept=".xlsx,.xls,.csv,.xlsm" required>
        </div>

        <div class="flex-shrink-0">
            <button type="submit" id="masterlist_file_upload_btn" class="btn btn-outline-dark btn-sm">
                Upload File
            </button>
        </div>
    </div>
    <div class="form-text mt-1 mb-2">
        <i class="bi bi-info-circle"></i> Uploading a new file will refresh the table below with the latest records.
    </div>
    <br>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="masterlist_table">
            <thead>
                <tr>
                    <th class="p-2">Old Model Code</th>
                    <th class="p-2">New Model Code</th>
                    <th class="p-2">Barcode</th>
                    <th class="p-2">Model Name</th>
                    <th class="p-2">Model Long Name</th>
                    <th class="p-2">Product Description</th>
                    <th class="p-2">Variant Code</th>
                    <th class="p-2">Tech Code</th>
                    <th class="p-2">Tech Name</th>
                    <th class="p-2">Tech Factor</th>
                    <th class="p-2">BrandC</th>
                    <th class="p-2">BrandNick</th>
                    <th class="p-2">Code</th>
                    <th class="p-2">Code Name</th>
                    <th class="p-2">GroupCode</th>
                    <th class="p-2">GroupName</th>
                    <th class="p-2">Collection</th>
                    <th class="p-2">CollectName</th>
                    <th class="p-2">PS</th>
                    <th class="p-2">Act</th>
                    <th class="p-2">PO</th>
                    <th class="p-2">Lev</th>
                    <th class="p-2">Relev</th>
                    <th class="p-2">MinInvn</th>
                    <th class="p-2">EOQ</th>
                    <th class="p-2">ScreenLxW</th>
                    <th class="p-2">ATTN</th>
                    <th class="p-2">ActiveFrom</th>
                    <th class="p-2">ActiveTill</th>
                    <th class="p-2">Active Status</th>
                    <th class="p-2">PC1</th>
                    <th class="p-2">PC1 Def</th>
                    <th class="p-2">PC2</th>
                    <th class="p-2">PC2 Def</th>
                    <th class="p-2">Alert</th>
                    <th class="p-2">Select</th>
                    <th class="p-2">DDD</th>
                    <th class="p-2">Serial</th>
                    <th class="p-2">SKU</th>
                    <th class="p-2">SKU1C</th>
                    <th class="p-2">SKU1Qt</th>
                    <th class="p-2">SKU1Sh</th>
                    <th class="p-2">SKU2C</th>
                    <th class="p-2">SKU2Qt</th>
                    <th class="p-2">SKU2Sh</th>
                    <th class="p-2">SKU3C</th>
                    <th class="p-2">SKU3Qt</th>
                    <th class="p-2">SKU3Sh</th>
                    <th class="p-2">SKU4C</th>
                    <th class="p-2">SKU4Qt</th>
                    <th class="p-2">SKU4Sh</th>
                    <th class="p-2">SKU5C</th>
                    <th class="p-2">SKU5Qt</th>
                    <th class="p-2">SKU5Sh</th>
                    <th class="p-2">SKU6C</th>
                    <th class="p-2">SKU6Qt</th>
                    <th class="p-2">SKU6Sh</th>
                    <th class="p-2">PackageContent : Group 1</th>
                    <th class="p-2">PackageContent : Group 2</th>
                    <th class="p-2">PackageContent : Group 3</th>
                    <th class="p-2">PackageContent : Group 4</th>
                    <th class="p-2">PackageContent : Group 5</th>
                    <th class="p-2">ImaGroup</th>
                    <th class="p-2">ImaCon</th>
                    <th class="p-2">Present</th>
                    <th class="p-2">Tag Code</th>
                    <th class="p-2">TagColorName</th>
                    <th class="p-2">PriceTagCapt : Top</th>
                    <th class="p-2">PriceTagCapt : Left</th>
                    <th class="p-2">PriceTagCapt : Center</th>
                    <th class="p-2">PriceTagCapt : Right</th>
                    <th class="p-2">PriceTagCapt : Bottom</th>
                    <th class="p-2">RecomAcc1</th>
                    <th class="p-2">RecomAcc2</th>
                    <th class="p-2">RecomAcc3</th>
                    <th class="p-2">RecomAcc4</th>
                    <th class="p-2">RecomAcc5</th>
                    <th class="p-2">RecomAcc6</th>
                    <th class="p-2">RecomAcc7</th>
                    <th class="p-2">RecomAcc8</th>
                    <th class="p-2">MainProdPositioning</th>
                    <th class="p-2">MainDescription1</th>
                    <th class="p-2">MainDescription2</th>
                    <th class="p-2">Search1</th>
                    <th class="p-2">S1Text</th>
                    <th class="p-2">S_1N</th>
                    <th class="p-2">S1Value</th>
                    <th class="p-2">Search2</th>
                    <th class="p-2">S2Text</th>
                    <th class="p-2">S_2N</th>
                    <th class="p-2">S2Value</th>
                    <th class="p-2">Search3</th>
                    <th class="p-2">S3Text</th>
                    <th class="p-2">S_3N</th>
                    <th class="p-2">S3Value</th>
                    <th class="p-2">Search4</th>
                    <th class="p-2">S4Text</th>
                    <th class="p-2">S_4N</th>
                    <th class="p-2">S4Value</th>
                    <th class="p-2">Feature5</th>
                    <th class="p-2">Feature6</th>
                    <th class="p-2">Feature7</th>
                    <th class="p-2">Feature8</th>
                    <th class="p-2">Feature9</th>
                    <th class="p-2">Feature10</th>
                    <th class="p-2">Feature11</th>
                    <th class="p-2">Feature12</th>
                    <th class="p-2">Feature13</th>
                    <th class="p-2">Volume</th>
                    <th class="p-2">L</th>
                    <th class="p-2">W</th>
                    <th class="p-2">H</th>
                    <th class="p-2">Weight</th>
                    <th class="p-2">Handling</th>
                    <th class="p-2">Freight</th>
                    <th class="p-2">Months</th>
                    <th class="p-2">Coverage</th>
                    <th class="p-2">Vendor</th>
                    <th class="p-2">PurcStat</th>
                    <th class="p-2">PurcMemoDate</th>
                    <th class="p-2">PurcSDate</th>
                    <th class="p-2">PurcEDate</th>
                    <th class="p-2">ApplySite</th>
                    <th class="p-2">FIB%</th>
                    <th class="p-2">Currency</th>
                    <th class="p-2">VatRate%</th>
                    <th class="p-2">DutyRate%</th>
                    <th class="p-2">Excise</th>
                    <th class="p-2">PLFOB</th>
                    <th class="p-2">PLFOBVAT</th>
                    <th class="p-2">History</th>
                    <th class="p-2">PurcFreebieGuide</th>
                    <th class="p-2">PFree1Code</th>
                    <th class="p-2">PFree1Q</th>
                    <th class="p-2">PFree2Code</th>
                    <th class="p-2">PFree2Q</th>
                    <th class="p-2">PFree3Code</th>
                    <th class="p-2">PFree3Q</th>
                    <th class="p-2">PFree4Code</th>
                    <th class="p-2">PFree4Q</th>
                    <th class="p-2">PFree5Code</th>
                    <th class="p-2">PFree5Q</th>
                    <th class="p-2">PFree6Code</th>
                    <th class="p-2">PFree6Q</th>
                    <th class="p-2">Free Main</th>
                    <th class="p-2">SellingFreebiesGuide</th>
                    <th class="p-2">SFreeMainCode</th>
                    <th class="p-2">SFreeMainQ</th>
                    <th class="p-2">SFree1Code</th>
                    <th class="p-2">SFree1Q</th>
                    <th class="p-2">SFree2Code</th>
                    <th class="p-2">SFree2Q</th>
                    <th class="p-2">SFree3Code</th>
                    <th class="p-2">SFree3Q</th>
                    <th class="p-2">SFree4Code</th>
                    <th class="p-2">SFree4Q</th>
                    <th class="p-2">SFree5Code</th>
                    <th class="p-2">SFree5Q</th>
                    <th class="p-2">SFree6Code</th>
                    <th class="p-2">SFree6Q</th>
                    <th class="p-2">ClaimToThirdParty</th>
                    <th class="p-2">Supplier</th>
                    <th class="p-2">Selling Price</th>
                    <th class="p-2">Sell Stat</th>
                    <th class="p-2">SellSDate</th>
                    <th class="p-2">SellEdate</th>
                    <th class="p-2">Apply Site</th>
                    <th class="p-2">NextSellDate</th>
                    <th class="p-2">StraightLowst</th>
                    <th class="p-2">3 Month Lowest</th>
                    <th class="p-2">6 Month Lowest</th>
                    <th class="p-2">12 Month Lowest</th>
                    <th class="p-2">%Srp</th>
                    <th class="p-2">Claim Amount</th>
                    <th class="p-2">Claim Rate</th>
                    <th class="p-2">Claim In Kind</th>
                    <th class="p-2">Claim 2 Amount</th>
                    <th class="p-2">Claim Text Data</th>
                    <th class="p-2">Conditions and Claim</th>
                    <th class="p-2">Gp1</th>
                    <th class="p-2">Gp2</th>
                    <th class="p-2">Gp3</th>
                    <th class="p-2">%WA</th>
                    <th class="p-2">WA</th>
                    <th class="p-2">WaFreeC1</th>
                    <th class="p-2">WaFreeQ1</th>
                    <th class="p-2">WaFreeC2</th>
                    <th class="p-2">WaFreeQ2</th>
                    <th class="p-2">WaFreeC3</th>
                    <th class="p-2">WaFreeQ3</th>
                    <th class="p-2">WaFreeC4</th>
                    <th class="p-2">WaFreeQ4</th>
                    <th class="p-2">WaFreeC5</th>
                    <th class="p-2">WaFreeQ5</th>
                    <th class="p-2">%WB</th>
                    <th class="p-2">WB</th>
                    <th class="p-2">WbFreeC1</th>
                    <th class="p-2">WbFreeQ1</th>
                    <th class="p-2">WbFreeC2</th>
                    <th class="p-2">WbFreeQ2</th>
                    <th class="p-2">WbFreeC3</th>
                    <th class="p-2">WbFreeQ3</th>
                    <th class="p-2">WbFreeC4</th>
                    <th class="p-2">WbFreeQ4</th>
                    <th class="p-2">WbFreeC5</th>
                    <th class="p-2">WbFreeQ5</th>
                    <th class="p-2">%WC</th>
                    <th class="p-2">WC</th>
                    <th class="p-2">WcFreeC1</th>
                    <th class="p-2">WcFreeQ1</th>
                    <th class="p-2">WcFreeC2</th>
                    <th class="p-2">WcFreeQ2</th>
                    <th class="p-2">WcFreeC3</th>
                    <th class="p-2">WcFreeQ3</th>
                    <th class="p-2">WcFreeC4</th>
                    <th class="p-2">WcFreeQ4</th>
                    <th class="p-2">WcFreeC5</th>
                    <th class="p-2">WcFreeQ5</th>
                    <th class="p-2">DFP</th>
                    <th class="p-2">LastDFP</th>
                    <th class="p-2">List SRP</th>
                    <th class="p-2">SRP</th>
                    <th class="p-2">Changed</th>
                    <th class="p-2">%LSRP</th>
                    <th class="p-2">Last SRP</th>
                    <th class="p-2">%PrevSRP</th>
                    <th class="p-2">Prev SRP</th>
                    <th class="p-2">%LC</th>
                    <th class="p-2">LCash</th>
                    <th class="p-2">% Auth</th>
                    <th class="p-2">Auth</th>
                    <th class="p-2">Final Auth</th>
                    <th class="p-2">% Appv</th>
                    <th class="p-2">Appv</th>
                    <th class="p-2">%WS</th>
                    <th class="p-2">WS</th>
                    <th class="p-2">%SP</th>
                    <th class="p-2">SP</th>
                    <th class="p-2">Sp Change</th>
                    <th class="p-2">Prev Sp</th>
                    <th class="p-2">SP Reference</th>
                    <th class="p-2">%LB</th>
                    <th class="p-2">LB</th>
                    <th class="p-2">Term</th>
                    <th class="p-2">0%Supp</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const masterlistColumns = @json($columns);

        function formatNumber(value) {
            if (value === null || value === undefined || value === '') return '';
            return parseFloat(value).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        $(function() {
            const escapeCell = function(value, type) {
                if (value === null || value === undefined) return '';
                if (type !== 'display') return value;
                return $('<div>').text(String(value)).html();
            };

            const headerRow = $('#masterlist_table thead tr').empty();
            masterlistColumns.forEach(function(column) {
                $('<th>', {
                    class: 'p-2',
                    text: column
                }).appendTo(headerRow);
            });

            const tableColumns = masterlistColumns.map(function(column) {
                return {
                    data: column,
                    defaultContent: '',
                    render: escapeCell,
                    orderable: true,
                    searchable: true
                };
            });

            $('#masterlist_table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                ordering: true,
                searching: true,
                ajax: {
                    url: "{{ route('masterlist_data') }}",
                    data: function(request) {
                        // The server only needs paging values; omit 244 unused column descriptors.
                        delete request.columns;
                    }
                },
                columns: tableColumns,
                scrollX: true,
                autoWidth: false
            });
        });

        $(document).on('click', '#masterlist_file_upload_btn', function() {
            var file = $('#masterlist_file')[0].files[0];

            if (!file) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No file selected',
                    text: 'Please choose a file first.'
                });
                return;
            }

            var formData = new FormData();
            formData.append('masterlist_file', file);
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
                },
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('upload_masterlist') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    Swal.close();
                    $('#masterlist_table').DataTable().ajax.reload();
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
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload failed',
                        text: xhr.responseJSON?.message || 'Something went wrong.'
                    });
                }
            });
        })
    </script>
@endsection
