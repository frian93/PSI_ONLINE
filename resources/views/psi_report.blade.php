@extends('layout.app')
@section('title', 'PSI Report')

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
        <b class="mb-0">PSI Report Monitoring</b>
        <button type="button" class="btn btn-success btn-sm" id="export_psi_excel">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export to Excel
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="psi_report_tbl" style="width:100%; font-size:0.8rem;">
            <thead>
                <tr>
                    @foreach (['CODE', 'NEWCODE', 'BRAND', 'MODEL NAME', 'FREE', 'RP', 'SRP', 'LC', 'WA', 'AP', 'PLFOB', 'PLFOBVAT', 'DP', 'PS', 'PO', 'LV', 'WH', 'PLY', 'SLY', 'BOH_LY', 'VAR', 'AFF_LY'] as $h)
                        <th rowspan="2" class="align-middle">{{ $h }}</th>
                    @endforeach

                    @foreach ($groups as $g)
                        <th colspan="{{ count($subCols) }}" class="text-center bg-light">{{ $g }}</th>
                    @endforeach

                    @foreach (['PROD_D', 'BUNDLE', 'PURCH_FREE', 'SKU1', 'Q1', 'SKU2', 'Q2', 'SKU3', 'Q3', 'SKU4', 'Q4', 'SKU5', 'Q5', 'SKU6', 'Q6'] as $h)
                        <th rowspan="2" class="align-middle">{{ $h }}</th>
                    @endforeach

                    <th colspan="2" class="text-center bg-light">OBF</th>

                    @foreach (['Borrow', 'Gift', 'Asset', 'V_ITEM_D', 'VENDOR', 'AveSE', 'AveCH', 'PC1', 'PC2', 'NEW', 'WA', 'WB', 'WC'] as $h)
                        <th rowspan="2" class="align-middle">{{ $h }}</th>
                    @endforeach
                </tr>
                <tr>
                    @foreach ($groups as $g)
                        @foreach ($subCols as $s)
                            <th class="text-center">{{ $s }}</th>
                        @endforeach
                    @endforeach

                    {{-- under OBF --}}
                    <th class="text-center">OUT</th>
                    <th class="text-center">IN</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        $(function() {
            const num = (d) => (d === null || d === '') ? '' : Number(d).toLocaleString();
            const money = (d) => (d === null || d === '') ? '' :
                Number(d).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            const groups = @json($groups);
            const subs = @json($subCols);
            const rCols = ['RYLM', 'RMTD'];
            const xCols = ['XRYLM', 'XRMTD'];
            const sCols = ['SYLM', 'SMTD'];
            const aCols = ['AYLM', 'AMTD'];
            const bCols = ['BYLM', 'BMTD'];
            const realCols = 22;

            // ---- 1. The 22 fixed columns ----
            let columns = [{
                    data: 'prod_c'
                }, // CODE
                {
                    data: 'prod_cn'
                }, // NEWCODE
                {
                    data: 'prodbrandn'
                }, // BRAND
                {
                    data: 'prod_n'
                }, // MODEL NAME
                {
                    data: 'free'
                }, // FREE
                {
                    data: 'pc_rp',
                    className: 'text-end',
                    render: money
                }, // RP
                {
                    data: 'pc_pa',
                    className: 'text-end',
                    render: money
                }, // SRP
                {
                    data: 'pc_lc',
                    className: 'text-end',
                    render: money
                }, // LC
                {
                    data: 'pc_wa',
                    className: 'text-end',
                    render: money
                }, // WA
                {
                    data: 'pc_pd',
                    className: 'text-end',
                    render: money
                }, // AP
                {
                    data: 'pc_fc',
                    className: 'text-end',
                    render: money
                }, // PLFOB
                {
                    data: 'nwf',
                    className: 'text-end',
                    render: money
                }, // PLFOBVAT
                {
                    data: 'pc_pd',
                    className: 'text-end',
                    render: money
                }, // DP
                {
                    data: 'sprd',
                    className: 'text-end'
                }, // PS
                {
                    data: 'billptmp_status',
                    className: 'text-end'
                }, // PO
                {
                    data: 'pi_imp_lv',
                    className: 'text-end'
                }, // LV
                {
                    data: 'act',
                    className: 'text-end'
                }, // WH
                {
                    data: 'ly_purc',
                    className: 'text-end',
                    render: num
                }, // PLY
                {
                    data: 'sly_q',
                    className: 'text-end',
                    render: num
                }, // SLY
                {
                    data: 'pi_byear',
                    className: 'text-end',
                    render: num
                }, // BOH_LY
                {
                    data: 'pi_yqa',
                    className: 'text-end',
                    render: num
                }, // VAR
                {
                    data: 'pi_uq',
                    className: 'text-end',
                    render: num
                }, // AFF_LY
            ];

            // ---- 2. Branch columns: TOTAL + open branches x 20 sub-columns ----
            // R = transfers, S = sales, A = adjustments, B = breaks
            groups.forEach(function(g) {
                subs.forEach(function(s) {
                    columns.push({
                        data: null,
                        className: 'text-end',
                        orderable: true,
                        searchable: false,
                        render: function(data, type, row) {
                            if (rCols.includes(s) && row.moves && row.moves[s] && row.moves[s][g] !==
                                undefined) {
                                return num(row.moves[s][g]);
                            }
                            if (xCols.includes(s) && row.pob_received && row.pob_received[s] && row.pob_received[s][g] !== undefined) {
                                return num(row.pob_received[s][g]);
                            }
                            if (sCols.includes(s) && row.sales && row.sales[s] && row.sales[s][g] !==
                                undefined) {
                                return num(row.sales[s][g]);
                            }
                            if (aCols.includes(s) && row.adjusts && row.adjusts[s] && row.adjusts[s][g] !==
                                undefined) {
                                return num(row.adjusts[s][g]);
                            }
                            if (bCols.includes(s) && row.breaks && row.breaks[s] && row.breaks[s][g] !==
                                undefined) {
                                return num(row.breaks[s][g]);
                            }
                            return '';
                        }
                    });
                });
            });

            // ---- 3. Extra columns AFTER the branches (same order as the Excel) ----
            const text = (data) => ({
                data: data,
                orderable: false,
                searchable: false
            });
            const qty = (data) => ({
                data: data,
                orderable: false,
                searchable: false,
                className: 'text-end',
                render: num
            });
            const blank = () => ({
                data: null,
                defaultContent: '',
                orderable: false,
                searchable: false
            });
            const mon = (data) => ({
                data: data,
                orderable: false,
                searchable: false,
                className: 'text-end',
                render: money
            });

            columns.push(
                text('prod_d'), // PROD_D
                text('bundled'), // BUNDLE
                text('free'), // PURCH_FREE
                text('sku1'), qty('sku1q'),
                text('sku2'), qty('sku2q'),
                text('sku3'), qty('sku3q'),
                text('sku4'), qty('sku4q'),
                text('sku5'), qty('sku5q'),
                text('sku6'), qty('sku6q'),
                blank(), blank(), // OBF - OUT, IN
                blank(), // Borrow
                blank(), // Gift
                blank(), // Asset
                text('v_item_d'), // V_ITEM_D
                text('p_vendorc'), // VENDOR
                blank(), // AveSE
                blank(), // AveCH
                text('prn_ctrl'), // PC1
                text('prn_ctrla'), // PC2
                blank(), // NEW
                mon('pc_wa'), // WA
                mon('pc_wb'), // WB
                mon('pc_wc') // WC
            );

            // Show missing values as zero throughout the report grid.
            columns = columns.map(function(column) {
                const render = column.render;
                column.defaultContent = '0';
                column.render = function(data, type, row, meta) {
                    const value = render ? render(data, type, row, meta) : data;
                    if (type === 'display' && (value === null || value === undefined || value === '')) {
                        return '0';
                    }
                    return value;
                };
                return column;
            });

            // ---- 4. The table ----
            const table = $('#psi_report_tbl').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                deferRender: true,
                pageLength: 25,
                lengthMenu: [25, 50, 100],
                searchDelay: 500,
                ajax: {
                    url: "{{ route('psi_report_data') }}",
                    data: function(d) {
                        // Sorting on a branch column: send group + sub-column to the server
                        if (d.order && d.order.length && d.order[0].column >= realCols) {
                            const idx = d.order[0].column - realCols;
                            d.branch_sort = {
                                group: groups[Math.floor(idx / subs.length)],
                                sub: subs[idx % subs.length],
                                dir: d.order[0].dir
                            };
                            d.order = [];
                        }

                        // only send the 22 real columns to the server (keeps the URL short)
                        d.columns = d.columns.slice(0, realCols);
                    }
                },
                columns: columns
            });

            $('#export_psi_excel').on('click', function() {
                const url = new URL("{{ route('psi_report_export') }}", window.location.origin);
                url.searchParams.set('search', table.search());
                window.location.assign(url.toString());
            });
        });
    </script>

    {{-- <script>
        $(function() {
            const num = (d) => (d === null || d === '') ? '' : Number(d).toLocaleString();
            const money = (d) => (d === null || d === '') ? '' :
                Number(d).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            const groupCount = {{ count($groups) }};
            const subCount = {{ count($subCols) }};

            let columns = [{
                    data: 'prod_c'
                }, // CODE
                {
                    data: 'prod_cn'
                }, // NEWCODE
                {
                    data: 'prodbrandn'
                }, // BRAND
                {
                    data: 'prod_n'
                }, // MODEL NAME
                {
                    data: 'free'
                }, // FREE
                {
                    data: 'pc_rp',
                    className: 'text-end',
                    render: money
                }, // RP
                {
                    data: 'pc_pa',
                    className: 'text-end',
                    render: money
                }, // SRP
                {
                    data: 'pc_lc',
                    className: 'text-end',
                    render: money
                }, // LC
                {
                    data: 'pc_wa',
                    className: 'text-end',
                    render: money
                }, // WA
                {
                    data: 'pc_pd',
                    className: 'text-end',
                    render: money
                }, // AP
                {
                    data: 'pc_fc',
                    className: 'text-end',
                    render: money
                }, // PLFOB
                {
                    data: 'nwf',
                    className: 'text-end',
                    render: money
                }, // PLFOBVAT
                {
                    data: 'pc_pd',
                    className: 'text-end',
                    render: money
                }, // DP
                {
                    data: 'sprd',
                    className: 'text-end'
                }, // PS
                {
                    data: 'billptmp_status',
                    className: 'text-end'
                }, // PO
                {
                    data: 'pi_imp_lv',
                    className: 'text-end'
                }, // LV
                {
                    data: 'act',
                    className: 'text-end'
                }, // WH
                {
                    data: 'ly_purc',
                    className: 'text-end',
                    render: num
                }, // PLY
                {
                    data: 'sly_q',
                    className: 'text-end',
                    render: num
                }, // SLY
                {
                    data: 'pi_byear',
                    className: 'text-end',
                    render: num
                }, // BOH_LY
                {
                    data: 'pi_yqa',
                    className: 'text-end',
                    render: num
                }, // VAR
                {
                    data: 'pi_uq',
                    className: 'text-end',
                    render: num
                }, // AFF_LY
            ];

            // Branch columns: headers only, empty cells for now
            for (let i = 0; i < groupCount * subCount; i++) {
                columns.push({
                    data: null,
                    defaultContent: '',
                    className: 'text-end',
                    orderable: false,
                    searchable: false
                });
            }
            const realCols = 22;
            $('#psi_report_tbl').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                deferRender: true,
                pageLength: 25,
                lengthMenu: [25, 50, 100],
                searchDelay: 500,
                orderCellsTop: true,
                ajax: {
                    url: "{{ route('psi_report_data') }}",
                    data: function(d) {
                        // don't send the empty branch columns to the server
                        d.columns = d.columns.slice(0, realCols);
                    }
                },
                columns: columns
            });
        });
    </script> --}}

@endsection


