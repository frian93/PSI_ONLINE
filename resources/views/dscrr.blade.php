@extends('layout.app')
@section('title', 'DSCRR')
@section('styles')
    <style>
        /* color the invalid in dsc */
        /* Invalid / mismatched cell — light red/pink instead of harsh red */
        #blocks-container .dscrr-invalid-cell {
            /* color: #b3261e; */
            color: #0c0808;
            background-color: #fde8e8;
            font-weight: 600;
            border-radius: 3px;
        }

        #blocks-container .dscrr-invalid-cell-amount {
            /* color: #b3261e; */
            /* color: #f35555; */
            color: #0c0808;
            background-color: #fde8e8;
            font-weight: 600;
            border-radius: 3px;
        }

        /* "Expected (Dlist)" reference row shown under a mismatched ITEMS row */
        #blocks-container .dscrr-expected-row td {
            /* background-color: #fff5f5; */
            /* background-color: #fcd3d3; */
            /* background-color: #fff3cd; */
            background-color: #F5C5C2;

            color: black;
            /* color: #c0605c; */
            /* font-style: italic; */
            font-size: 0.85em;
            border-top: none;
        }

        #blocks-container .dscrr-expected-label {
            font-weight: 600;
            white-space: nowrap;
            /* color: #b3261e; */
            color: #b40f06;


        }
    </style>
    <style>
        /* Compact, Excel-like styling for the DSCRR preview tables */
        #blocks-container table.dscrr-table {
            font-family: 'Arial Narrow', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.15;
            margin-bottom: 0;
        }

        #blocks-container table.dscrr-table th,
        #blocks-container table.dscrr-table td {
            padding: 2px 5px;
            border: 1px solid #c9c9c9;
            white-space: nowrap;
        }

        #blocks-container table.dscrr-table thead th {
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
        }

        #blocks-container table.dscrr-table tbody tr.dscrr-total-row td {
            font-weight: 700;
            /* background-color removed from here — each block sets its own below */
        }

        #blocks-container table.dscrr-transaction thead th {
            background-color: #fff9c4;
            /* light yellow */
        }

        #blocks-container table.dscrr-transaction tbody tr.dscrr-total-row td {
            background-color: color-mix(in srgb, #fff9c4 60%, #ffffff);
        }

        #blocks-container table.dscrr-collection thead th {
            background-color: #d9f2d9;
            /* light green */
        }

        #blocks-container table.dscrr-collection tbody tr.dscrr-total-row td {
            background-color: color-mix(in srgb, #d9f2d9 60%, #ffffff);
        }

        #blocks-container table.dscrr-items thead th {
            background-color: #ead9f2;
            /* light violet */
        }

        #blocks-container table.dscrr-items tbody tr.dscrr-total-row td {
            background-color: color-mix(in srgb, #ead9f2 60%, #ffffff);
        }

        /* end */

        /* table */
        #monitoringTable th,
        #monitoringTable td {
            border: 1px solid #dee2e6;
            /* light gray border */
        }

        /* table */
        /* modal */
        .modal-95 {
            width: 95vw !important;
            max-width: 95vw !important;
        }

        .modal-95 .modal-content {
            height: 95vh !important;
        }

        .modal-95 .modal-body {
            overflow-y: auto;
        }

        /* endmodal */

        #preview-wrapper {
            display: block;
            margin-top: 1rem;
        }

        #summary-table td,
        #summary-table th {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        #itemsModalTable th,
        #itemsModalTable td {
            font-size: 0.85rem;
            vertical-align: middle;
        }

        .sheet-heading {
            font-weight: 600;
            margin-top: 1rem;
        }

        #preview-empty {
            display: none;
        }

        #upload-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.85);
            z-index: 2000;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            text-align: center;
        }

        #upload-overlay .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        #upload-overlay p {
            margin-top: 1rem;
            font-weight: 500;
        }

        #itemsModal .modal-dialog-centered {
            margin-top: -6vh;
        }

        @media (max-width: 575.98px) {
            #itemsModal .modal-dialog-centered {
                margin-top: 0;
                /* modal-fullscreen-sm-down handles phones */
            }
        }

        @media (max-width: 767.98px) {
            #upload-form-row>[class*="col-"]:last-child {
                margin-top: 0.75rem;
            }

            #upload-btn {
                width: 100%;
            }
        }

        .dscrr-header {
            flex-wrap: wrap;
            row-gap: 0.5rem;
        }

        .dscrr-subtitle {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.15rem;
        }

        .view-items-btn {
            white-space: nowrap;
        }

        @media (max-width: 575.98px) {

            #summary-table td,
            #summary-table th,
            #itemsModalTable th,
            #itemsModalTable td {
                font-size: 0.8rem;
            }

            .card-body {
                padding: 1rem 0.75rem;
            }

            #upload-overlay .spinner-border {
                width: 2.5rem;
                height: 2.5rem;
            }

            #upload-overlay p {
                font-size: 0.95rem;
            }

            #itemsModal .modal-footer .btn {
                width: 100%;
            }
        }

        #blocks-container table.dscrr-table {
            font-size: 13px !important;
        }
    </style>
    <style>
        .big-check {
            font-size: 25px;
            color: green;
        }
    </style>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
@endsection
@section('content')

    <div class="d-flex justify-content-between align-items-start mb-3 dscrr-header">
        <div>
            <b class="mb-0">DSCRR File Uploader</b>
            <div class="dscrr-subtitle">Upload a DSCRR file to preview and submit its contents.</div>
        </div>
        {{-- <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" id="viewMonitoringModal"
            data-bs-target="#">
            View DSCRR Monitoring
        </button> --}}
    </div>

    <form action="{{ route('dscrr.upload') }}" method="POST" enctype="multipart/form-data" id="dscrr-form">
        @csrf

        <div class="d-flex align-items-end gap-2" id="upload-form-row">
            <div class="flex-grow-1" style="max-width: 50rem;">
                <label for="file" class="form-label text-dark dscrr-subtitle">DSCRR file</label>
                <input type="file" class="form-control form-control-sm" id="file" name="file"
                    accept=".xlsx,.xls,.csv,.xlsm" required>
            </div>

            <div class="flex-shrink-0">
                <button type="submit" id="upload-btn" class="btn btn-dark btn-sm">
                    Upload File
                </button>
            </div>
        </div>
        <div class="form-text mt-1">
            Accepted formats: .xlsx, .xls, .csv, .xlsm
        </div>
    </form>

    <!-- Validation result banner (pass/fail count). Populated by dscrr-preview.js -->
    <div id="validation-summary" style="display:none;"></div>

    <div id="preview-loading" class="text-muted" style="display:none;">Reading file…</div>
    <div id="preview-empty" class="alert alert-warning" style="display:none;">
        No TRANSACTION / COLLECTION / ITEMS blocks found in this file.
    </div>

    <div id="preview-wrapper" style="display:none;">
        <div class="form-text mb-3">
            {{-- Cells highlighted in red failed a validation check: the TRANSACTION vs COLLECTION totals
            don't match, the TRANSACTION vs ITEMS INV.AMT totals don't match, an item's AUTH exceeds
            its INV.AMT, or a document is unsettled (INV.AMT not fully covered by CASH/CHEQUE/CREDIT)
            while one of its items carries a REFERENCE. The shaded "TOTAL" row at the top of each
            table is that block's AS=9 grand-total row. --}}
        </div>

        <!-- One heading + 3 tables (TRANSACTION / COLLECTION / ITEMS) rendered per sheet -->
        <div id="blocks-container"></div>
    </div>

    <!-- Full-page overlay shown between clicking Upload and the server redirect -->
    <div id="upload-overlay"
        style="display:none; position:fixed; inset:0; background:rgba(255,255,255,.7); z-index:1050; align-items:center; justify-content:center;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Uploading…</span>
        </div>
        <p>Uploading file, please wait…</p>
    </div>

    @php
        $startYear = 1998;
        $endYear = now()->year;
    @endphp
    <div class="modal fade" id="monitoringModal" tabindex="-1" aria-labelledby="monitoringModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-95">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="monitoringModalLabel">DSCRR Monitoring</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    {{-- loading of changing year --}}
                    <div class="d-flex justify-content-end align-items-center mb-2">
                        <div id="monitoringTableLoading" class="d-none me-2">
                            <span class="spinner-border spinner-border-sm text-secondary" role="status"
                                aria-hidden="true"></span>
                            <span class="text-muted small">Loading...</span>
                        </div>

                        <label for="monitoringYearFilter" class="col-form-label me-2">Year</label>
                        <select id="monitoringYearFilter" class="form-select form-select-sm" style="width: auto;">
                            @for ($y = $endYear; $y >= $startYear; $y--)
                                <option value="{{ $y }}" {{ $y === $endYear ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="table-responsive h-100">
                        <table class="table table-sm table-striped" id="monitoringTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    @foreach ($branches as $code => $name)
                                        <th>{{ $name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        </table>
                    </div>

                    <div id="itemsModalEmpty" class="text-muted d-none">
                        No itemized rows found for this document.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/2.3.7/js/jquery.dataTables.min.js" ></script> --}}
    <link href="https://cdn.datatables.net/v/dt/dt-3.0.1/datatables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/v/dt/dt-3.0.1/datatables.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.DSCRR_CODE_MODEL_MAP = @json($codeModelMap);

        $(document).ready(function() {
            const ROW_TYPE_COL = 'AS';
            const ROW_TYPE_TOTAL = 9; // AS=9 "totals" row that sits right under each block header
            const ROW_TYPE_HIDDEN = 2;
            const ROW_TYPE_TRANSACTION = 3;
            const ROW_TYPE_COLLECTION = 4;
            const ROW_TYPE_ITEM = 5;
            const BUYER_CODE_COL = 'AR';
            const TRANSACTION_DATE_CELL = 'AT5';
            const EPS = 0.01; // float/rounding tolerance for peso comparisons

            // Canonical field names for every column label we expect to see across the
            // TRANSACTION / COLLECTION / ITEMS blocks. Anything not listed here still
            // gets displayed — it just falls back to an auto-generated field key.
            const GLOBAL_FIELD_MAP = {
                'CUSTOMER NAME': 'customer_name',
                'CHARGE TO': 'charge_to',
                'REMARKS': 'remarks',
                'REMARKS1': 'remarks1',
                'QTY': 'qty',
                'MODEL NAME': 'model_name',
                'BUNDLED GUIDE': 'bundled_guide',
                'SRP': 'srp',
                'AUTH': 'auth',
                'FINAL': 'final',
                'UP': 'up',
                'APPROVAL': 'approval',
                'VAT-R': 'vat_r',
                'VAT': 'vat',
                'INV.AMT': 'inv_amt',
                'CASH': 'cash',
                'CHEQUE': 'cheque',
                'CREDIT': 'credit',
                'TTL_PAY': 'ttl_pay',
                'UNSETTLED': 'unsettled',
                'SURCHARGE': 'surcharge',
                'SURCHAGE': 'surcharge', // typo variant used in the COLLECTION block header
                'CLAIMABLE': 'claimable',
                'NET': 'net',
                'NET DM': 'net_dm',
                'VAS': 'vas',
                'VAI': 'vai',
                'U_INC': 'u_inc',
                'INC_R': 'inc_r',
                'TTL.INC': 'ttl_inc',
                'COOR': 'coor',
                'TERMS': 'terms',
                'REFERENCE': 'reference',
                'Pre.by': 'prepared_by',
                'F': 'f_flag',
            };

            // Fields that are money/quantity and should be right-aligned + comma-formatted.
            const NUMERIC_FIELDS = new Set([
                'qty', 'auth', 'final', 'up', 'approval', 'vat_r', 'vat', 'inv_amt', 'cash',
                'cheque', 'credit', 'ttl_pay', 'unsettled', 'surcharge', 'claimable', 'net',
                'net_dm', 'vas', 'vai', 'u_inc', 'inc_r', 'ttl_inc', 'srp',
            ]);

            // Parsed block data from the last file load, keyed by sheet name, so the
            // renderer and the validation pass can both work off the same structures.
            let lastBlocks = [];

            // ---- cell helpers -------------------------------------------------

            function cellText(ws, r0, c0) {
                const addr = XLSX.utils.encode_cell({
                    r: r0,
                    c: c0
                });
                const cell = ws[addr];
                if (!cell || cell.v === undefined || cell.v === null) return '';
                return String(cell.v).trim();
            }

            // Documents are identified by DOC TYPE + DOC NO together (not doc_no
            // alone), since the same doc_no can appear under a different doc_type.
            function docKey(sheetName, docType, docNo) {
                return `${sheetName}||${docType}||${docNo}`;
            }

            function approxEqual(a, b) {
                return Math.abs((a || 0) - (b || 0)) <= EPS;
            }

            function slugify(label) {
                return String(label)
                    .trim()
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '') || 'col';
            }

            function formatValue(field, raw) {
                if (raw === '' || raw === null || raw === undefined) return '';
                if (NUMERIC_FIELDS.has(field)) {
                    const n = parseFloat(raw);
                    if (!isNaN(n)) {
                        return n.toLocaleString('en-PH', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 2
                        });
                    }
                }
                return String(raw);
            }

            function escapeHtml(val) {
                if (val === null || val === undefined) return '';
                return String(val)
                    .replace(/&/g, '&amp;')
                    .replace(/>/g, '&gt;')
                    .replace(/</g, '&lt;');
            }

            // ---- generic block-header lookup ----------------------
            //
            // Every block (TRANSACTION / COLLECTION / ITEMS) is laid out the same way:
            //   AS=1  header row       (the row containing the block label, e.g. "TRANSACTION")
            //   AS=9  totals row       (grand total for the block, right under the header)
            //   AS=2  hidden spacer row
            //   AS=3/4/5 ... detail rows

            function findHeaderBounds(ws, label) {
                const range = XLSX.utils.decode_range(ws['!ref'] || 'A1:A1');
                let headerRow = null,
                    startCol = null,
                    endCol = null;

                for (let r0 = range.s.r; r0 <= range.e.r; r0++) {
                    for (let c0 = range.s.c; c0 <= range.e.c; c0++) {
                        const val = cellText(ws, r0, c0);
                        if (val === label) {
                            headerRow = r0;
                            startCol = c0;
                        }
                        if (headerRow === r0 && val === 'COOR') {
                            endCol = c0;
                        }
                    }
                    if (headerRow !== null) break;
                }

                if (headerRow === null) return null;

                // Not every block header row ends in a "COOR" column (COLLECTION doesn't).
                // Fall back to the last non-blank cell on the header row, but never past
                // the metadata columns (AS = row type, AT/AU/... = date/buyer code/etc.),
                // since those aren't part of the block's data columns.
                if (endCol === null) {
                    const metaCol = XLSX.utils.decode_col(ROW_TYPE_COL);
                    for (let c0 = Math.min(range.e.c, metaCol - 1); c0 >= startCol; c0--) {
                        if (cellText(ws, headerRow, c0) !== '') {
                            endCol = c0;
                            break;
                        }
                    }
                }

                return {
                    headerRow,
                    startCol,
                    endCol: endCol !== null ? endCol : startCol,
                    range,
                };
            }

            function findTotalsRow(ws, headerRow, rowTypeCol) {
                for (let r0 = headerRow + 1; r0 <= headerRow + 5; r0++) {
                    const rt = parseInt(cellText(ws, r0, rowTypeCol), 10);
                    if (rt === ROW_TYPE_TOTAL) return r0;
                }
                return null;
            }

            // Reads every populated header cell between startCol+2..endCol into an
            // ordered column list (skipping startCol/startCol+1, which are reserved
            // for the "Type" and "Doc No" columns added separately). Also detects the
            // blank "code" column that follows codeColumnAfter (used by ITEMS: TERMS -> code).
            function buildColumns(ws, headerRow, startCol, endCol, codeColumnAfter) {
                const columns = [];
                let prevLabel = null;

                for (let c0 = startCol + 2; c0 <= endCol; c0++) {
                    const label = cellText(ws, headerRow, c0);

                    if (label !== '') {
                        const field = GLOBAL_FIELD_MAP[label] || slugify(label);
                        columns.push({
                            col: c0,
                            field,
                            label
                        });
                        prevLabel = label;
                        continue;
                    }

                    if (codeColumnAfter && prevLabel === codeColumnAfter) {
                        columns.push({
                            col: c0,
                            field: 'm_code',
                            label: 'CODE'
                        });
                        prevLabel = null;
                    }
                }

                return columns;
            }

            // Extracts a full block: its totals row (AS=9) and every detail row
            // (AS=3 / AS=4 / AS=5), with every labeled column, not just a curated subset.
            function extractFullBlock(ws, sheetName, headerLabel, detailRowType, opts) {
                opts = opts || {};
                const bounds = findHeaderBounds(ws, headerLabel);
                if (!bounds) return null;

                const {
                    headerRow,
                    startCol,
                    endCol,
                    range
                } = bounds;
                const docTypeCol = startCol;
                const docNoCol = startCol + 1;
                const rowTypeCol = XLSX.utils.decode_col(ROW_TYPE_COL);

                const columns = buildColumns(ws, headerRow, startCol, endCol, opts.codeColumnAfter);
                const totalsRow = findTotalsRow(ws, headerRow, rowTypeCol);

                const readRow = (r0) => {
                    const row = {};
                    columns.forEach(c => {
                        row[c.field] = cellText(ws, r0, c.col);
                    });
                    return row;
                };

                const totalsRowData = totalsRow !== null ? Object.assign({
                    doc_type: 'TOTAL',
                    doc_no: ''
                }, readRow(totalsRow)) : null;

                const rows = [];
                let currentDocType = null;
                let currentDocNo = null;

                for (let r0 = headerRow + 1; r0 <= range.e.r; r0++) {
                    const rowType = parseInt(cellText(ws, r0, rowTypeCol), 10);
                    if (rowType !== detailRowType) continue;

                    const rawDocType = cellText(ws, r0, docTypeCol);
                    const rawDocNo = cellText(ws, r0, docNoCol);
                    const row = readRow(r0);

                    // Skip fully-blank padding rows (present at the tail of some blocks).
                    const allBlank = rawDocType === '' && rawDocNo === '' &&
                        Object.values(row).every(v => v === '');
                    if (allBlank) continue;

                    if (opts.carryDoc) {
                        // ITEMS block: subtotal rows have blank type/doc columns and
                        // should inherit the doc# of the item rows above them.
                        if (rawDocType !== '') {
                            currentDocType = rawDocType;
                            currentDocNo = rawDocNo !== '' ? rawDocNo : null;
                        }
                        row.doc_type = currentDocType;
                        row.doc_no = currentDocNo;
                        row.is_subtotal = rawDocType === '';
                    } else {
                        row.doc_type = rawDocType;
                        row.doc_no = rawDocNo;
                        row.is_subtotal = false;
                    }

                    row.sheet = sheetName;
                    rows.push(row);
                }

                return {
                    sheet: sheetName,
                    label: headerLabel,
                    headerRow,
                    totalsRow,
                    columns,
                    totalsRowData,
                    rows,
                };
            }

            // ---- validation checks ----------------------------------------------

            // function num(row, field) {
            //     const v = parseFloat(row[field]);
            //     return isNaN(v) ? 0 : v;
            // }
            function num(row, field) {
                const raw = row[field];
                if (raw === '' || raw === null || raw === undefined) return 0;
                const v = parseFloat(String(raw).replace(/,/g, ''));
                return isNaN(v) ? 0 : v;
            }

            function flagCell(row, field) {
                if (!row._flags) row._flags = new Set();
                row._flags.add(field);
            }

            // Check 5: TRANSACTION doc numbers must increment by 1 with no gaps or
            // out-of-order/duplicate numbers, in the order they appear on the sheet.
            function validateDocSequence(block) {
                const issues = [];
                if (!block) return issues;

                const groups = [];
                block.rows.forEach(row => {
                    if (!row.doc_no || !/^\d+$/.test(String(row.doc_no))) return;

                    const last = groups[groups.length - 1];
                    if (last && last.doc_no === row.doc_no) {
                        return; // same SI continuing — not a new doc, skip
                    }
                    groups.push({
                        doc_no: row.doc_no,
                        row
                    });
                });

                for (let idx = 1; idx < groups.length; idx++) {
                    const prevGroup = groups[idx - 1];
                    const currGroup = groups[idx];
                    const prev = parseInt(prevGroup.doc_no, 10);
                    const curr = parseInt(currGroup.doc_no, 10);
                    const diff = curr - prev;

                    if (diff !== 1) {
                        const currRow = currGroup.row;
                        currRow._doc_no_flag = true;
                        currRow._row_flag = currRow._row_flag || 'doc_sequence_gap';

                        const missing = [];
                        if (diff > 1) {
                            for (let m = prev + 1; m < curr; m++) missing.push(m);
                        }
                        currRow._doc_no_tooltip = diff > 1 ?
                            `Missing doc #${missing.join(', #')} between ${prev} and ${curr}` :
                            `Doc # out of order or duplicated: ${prev} then ${curr}`;

                        issues.push({
                            type: 'doc_number_gap',
                            sheet: currRow.sheet,
                            block: block.label,
                            previous_doc_no: prev,
                            current_doc_no: curr,
                            missing_doc_numbers: missing,
                        });
                    }
                }

                return issues;
            }

            function validateBlocks(transactionBlock, collectionBlock, itemsBlock) {
                const issues = [];

                // Check 1: per-document (DOC TYPE + DOC NO) TRANSACTION vs summed
                // COLLECTION amounts.
                if (transactionBlock && collectionBlock) {
                    const PAYMENT_FIELDS = ['cash', 'cheque', 'credit', 'ttl_pay', 'surcharge'];

                    const collectionSumsByDoc = {};
                    collectionBlock.rows.forEach(row => {
                        if (row.is_subtotal) return;
                        const key = docKey(row.sheet, row.doc_type, row.doc_no);
                        if (!collectionSumsByDoc[key]) {
                            const bucket = {
                                rows: [],
                                matched: false
                            };
                            PAYMENT_FIELDS.forEach(f => bucket[f] = 0);
                            collectionSumsByDoc[key] = bucket;
                        }
                        const bucket = collectionSumsByDoc[key];
                        bucket.rows.push(row);
                        PAYMENT_FIELDS.forEach(field => {
                            bucket[field] += num(row, field);
                        });
                    });

                    transactionBlock.rows.forEach(txRow => {
                        if (txRow.is_subtotal) return;
                        const key = docKey(txRow.sheet, txRow.doc_type, txRow.doc_no);
                        const bucket = collectionSumsByDoc[key];
                        if (bucket) bucket.matched = true;

                        PAYMENT_FIELDS.forEach(field => {
                            const a = num(txRow, field);
                            const b = bucket ? bucket[field] : 0;
                            if (!approxEqual(a, b)) {
                                flagCell(txRow, field);
                                if (bucket) {
                                    bucket.rows.forEach(r => flagCell(r, field));
                                }
                                txRow._row_flag = txRow._row_flag || 'doc_totals_mismatch';
                                if (bucket) {
                                    bucket.rows.forEach(r => r._row_flag = r._row_flag ||
                                        'doc_totals_mismatch');
                                }
                                issues.push({
                                    type: 'doc_totals_mismatch',
                                    sheet: txRow.sheet,
                                    doc_type: txRow.doc_type,
                                    doc_no: txRow.doc_no,
                                    field,
                                    transaction_value: a,
                                    collection_value: b,
                                });
                            }
                        });
                    });

                    Object.keys(collectionSumsByDoc).forEach(key => {
                        const bucket = collectionSumsByDoc[key];
                        if (bucket.matched) return;
                        bucket.rows.forEach(r => {
                            flagCell(r, 'ttl_pay');
                            r._row_flag = r._row_flag || 'doc_totals_mismatch';
                        });
                        issues.push({
                            type: 'doc_totals_mismatch',
                            sheet: bucket.rows[0].sheet,
                            doc_type: bucket.rows[0].doc_type,
                            doc_no: bucket.rows[0].doc_no,
                            field: 'ttl_pay',
                            transaction_value: 0,
                            collection_value: bucket.ttl_pay,
                        });
                    });
                }

                // Check 2: TRANSACTION row's INV.AMT must equal TTL_PAY + UNSETTLED
                // for that same row.
                if (transactionBlock) {
                    transactionBlock.rows.forEach(txRow => {
                        if (txRow.is_subtotal) return;

                        const invAmt = num(txRow, 'inv_amt');
                        const ttlPay = num(txRow, 'ttl_pay');
                        const unsettled = num(txRow, 'unsettled');
                        const expectedAmt = ttlPay + unsettled;

                        if (!approxEqual(invAmt, expectedAmt)) {
                            flagCell(txRow, 'inv_amt');
                            flagCell(txRow, 'ttl_pay');
                            if (txRow.unsettled !== undefined) flagCell(txRow, 'unsettled');
                            txRow._row_flag = txRow._row_flag || 'inv_amt_settlement_mismatch';
                            txRow._inv_amt_tooltip =
                                `Expected INV.AMT = TTL_PAY (${ttlPay}) + UNSETTLED (${unsettled}) = ${expectedAmt.toFixed(2)}, got ${invAmt.toFixed(2)}`;

                            issues.push({
                                type: 'inv_amt_settlement_mismatch',
                                sheet: txRow.sheet,
                                doc_type: txRow.doc_type,
                                doc_no: txRow.doc_no,
                                ttl_pay: ttlPay,
                                unsettled,
                                transaction_value: invAmt,
                                expected_value: expectedAmt,
                            });
                        }
                    });
                }
                // Check 3: every ITEMS row, AUTH must not exceed INV.AMT.
                if (itemsBlock) {
                    itemsBlock.rows.forEach(row => {
                        if (row.is_subtotal) return;
                        const auth = num(row, 'auth');
                        const invAmt = num(row, 'inv_amt');
                        if ((auth - invAmt) > EPS) {
                            flagCell(row, 'auth');
                            flagCell(row, 'inv_amt');
                            issues.push({
                                type: 'auth_exceeds_inv_amt',
                                sheet: row.sheet,
                                doc_no: row.doc_no,
                                model_name: row.model_name,
                                auth,
                                inv_amt: invAmt,
                            });
                        }
                    });
                }

                // Check 4: unsettled TRANSACTION rows whose ITEMS carry a REFERENCE.
                // if (transactionBlock && itemsBlock) {
                //     const itemsByDoc = {};
                //     itemsBlock.rows.forEach(row => {
                //         if (row.is_subtotal) return;
                //         const key = docKey(row.sheet, row.doc_type, row.doc_no);
                //         if (!itemsByDoc[key]) itemsByDoc[key] = [];
                //         itemsByDoc[key].push(row);
                //     });

                //     transactionBlock.rows.forEach(row => {
                //         const unsettled = num(row, 'inv_amt') - num(row, 'ttl_pay');
                //         if (unsettled <= EPS) return;

                //         const key = docKey(row.sheet, row.doc_type, row.doc_no);
                //         const items = itemsByDoc[key] || [];
                //         const refItems = items.filter(it => {
                //             const ref = (it.reference || '').trim();
                //             return ref !== '' && ref !== '0';
                //         });

                //         if (refItems.length) {
                //             flagCell(row, 'inv_amt');
                //             flagCell(row, 'ttl_pay');
                //             if (row.unsettled !== undefined) flagCell(row, 'unsettled');
                //             row._row_flag = 'unsettled_reference';
                //             refItems.forEach(it => {
                //                 flagCell(it, 'reference');
                //                 it._row_flag = 'unsettled_reference';
                //             });
                //             issues.push({
                //                 type: 'unsettled_with_reference',
                //                 sheet: row.sheet,
                //                 doc_no: row.doc_no,
                //                 customer_name: row.customer_name,
                //                 unsettled_amount: unsettled,
                //                 references: refItems.map(it => it.reference),
                //             });
                //         }
                //     });
                // }

                return issues;
            }

            function normalize(str) {
                return String(str || '')
                    .replace(/\s+/g, ' ')
                    .trim()
                    .toUpperCase();
            }

            // Check 6: ITEMS row's CODE column must map (via the Dlist table) to the
            // same MODEL NAME, SRP, AUTH, and FINAL shown on that row.
            function validateItemCodes(itemsBlock) {
                const issues = [];
                if (!itemsBlock) return issues;

                const codeMap = window.DSCRR_CODE_MODEL_MAP || {};
                const COMPARE_FIELDS = ['model_name', 'srp', 'auth', 'final'];

                itemsBlock.rows.forEach(row => {
                    if (row.is_subtotal) return;

                    const rawCode = row.m_code || '';
                    const code = normalize(rawCode);
                    if (!code) return;

                    const entry = codeMap[code];

                    if (entry === undefined) {
                        flagCell(row, 'm_code');
                        row._row_flag = row._row_flag || 'unknown_item_code';
                        row._m_code_tooltip = `Code "${rawCode.trim()}" not found in Dlist`;
                        issues.push({
                            type: 'unknown_item_code',
                            sheet: row.sheet,
                            doc_type: row.doc_type,
                            doc_no: row.doc_no,
                            code: rawCode.trim(),
                        });
                        return;
                    }

                    const expected = (typeof entry === 'string') ? {
                        model_name: entry
                    } : entry;

                    const mismatchedFields = [];

                    if (expected.model_name !== undefined) {
                        const actualModel = normalize(row.model_name);
                        const expectedModel = normalize(expected.model_name);
                        if (expectedModel !== actualModel) {
                            mismatchedFields.push('model_name');
                        }
                    }

                    ['srp', 'auth', 'final'].forEach(field => {
                        if (expected[field] === undefined || expected[field] === null || expected[
                                field] === '') return;
                        const expectedVal = parseFloat(expected[field]);
                        if (isNaN(expectedVal)) return;
                        if (!approxEqual(num(row, field), expectedVal)) {
                            mismatchedFields.push(field);
                        }
                    });

                    if (mismatchedFields.length === 0) return;

                    mismatchedFields.forEach(field => flagCell(row, field));
                    flagCell(row, 'm_code');
                    row._row_flag = row._row_flag || 'code_model_mismatch';

                    if (mismatchedFields.includes('model_name')) {
                        row._model_name_tooltip =
                            `Expected "${expected.model_name}" (from code ${rawCode.trim()}), got "${row.model_name}"`;
                    }

                    row._expectedRow = {
                        // label: 'Expected (Dlist)',
                        label: '',
                        fields: {},
                    };
                    COMPARE_FIELDS.forEach(field => {
                        if (mismatchedFields.includes(field) && expected[field] !== undefined) {
                            row._expectedRow.fields[field] = expected[field];
                        }
                    });

                    issues.push({
                        type: 'code_model_mismatch',
                        sheet: row.sheet,
                        doc_type: row.doc_type,
                        doc_no: row.doc_no,
                        code: rawCode.trim(),
                        mismatched_fields: mismatchedFields,
                        expected,
                        actual: {
                            model_name: row.model_name,
                            srp: row.srp,
                            auth: row.auth,
                            final: row.final,
                        },
                    });
                });

                return issues;
            }

            // Check 7: every ITEMS row, INV.AMT must equal UP × QTY.
            // Per-SI subtotal rows are excluded — only actual line-item rows are checked.
            function validateItemLineAmounts(itemsBlock) {
                const issues = [];
                if (!itemsBlock) return issues;

                itemsBlock.rows.forEach(row => {
                    if (row.is_subtotal) return;

                    const up = num(row, 'up');
                    const qty = num(row, 'qty');
                    const invAmt = num(row, 'inv_amt');
                    const expectedAmt = up * qty;
                    console.log('LINE CHECK', row.doc_no, {
                        up,
                        qty,
                        invAmt,
                        expectedAmt
                    }); // TEMP

                    if (!approxEqual(invAmt, expectedAmt)) {
                        flagCell(row, 'up');
                        flagCell(row, 'qty');
                        flagCell(row, 'inv_amt');
                        row._row_flag = row._row_flag || 'inv_amt_line_mismatch';
                        row._inv_amt_tooltip =
                            `Expected INV.AMT = UP (${up}) × QTY (${qty}) = ${expectedAmt.toFixed(2)}, got ${invAmt.toFixed(2)}`;

                        issues.push({
                            type: 'inv_amt_line_mismatch',
                            sheet: row.sheet,
                            doc_type: row.doc_type,
                            doc_no: row.doc_no,
                            up,
                            qty,
                            expected_inv_amt: expectedAmt,
                            actual_inv_amt: invAmt,
                        });
                    }
                });

                return issues;
            }


            // ---- rendering ------------------------------------------------------

            function clearPreview() {
                lastBlocks = [];
                $('#validation-summary').hide().empty();
                $('#blocks-container').empty();
                $('#preview-empty').hide();
                $('#preview-loading').hide();
                $('#preview-wrapper').hide();
            }

            function renderValidationSummary(issueCount) {
                const $panel = $('#validation-summary').empty();
                if (issueCount === 0) {
                    $panel.append(`
                <div class="alert alert-success py-2 px-3 mb-2 small">
                    ✓ All validation checks passed — no mismatches found.
                </div>
            `);
                } else {
                    $panel.append(`
                <div class="alert alert-danger py-2 px-3 mb-2 small">
                    ⚠ ${issueCount} validation issue(s) found. Cells/rows highlighted in red below need review before uploading.
                </div>
            `);
                }
                $panel.show();
            }

            // Renders the light-red "Expected (Dlist)" reference row directly
            // below an ITEMS row that failed the code/model/srp/auth/final check.
            function renderExpectedRow(block, expectedRow) {
                let cells = `<td class="dscrr-expected-label" colspan="2">${escapeHtml(expectedRow.label)}</td>`;
                block.columns.forEach(c => {
                    const val = expectedRow.fields[c.field];
                    const align = NUMERIC_FIELDS.has(c.field) ? 'text-end' : '';
                    cells +=
                        `<td class="${align}">${val !== undefined ? escapeHtml(formatValue(c.field, val)) : ''}</td>`;
                });
                return `<tr class="dscrr-expected-row">${cells}</tr>`;
            }

            function renderTable(block, opts) {
                opts = opts || {};
                if (!block) {
                    return `<div class="alert alert-secondary py-2 px-3 mb-2 small">No ${escapeHtml(opts.title || '')} block found on this sheet.</div>`;
                }

                const headCells = ['Type', 'Doc No']
                    .concat(block.columns.map(c => escapeHtml(c.label)));

                // Only the TRANSACTION table gets the light-red "amount" styling
                // for ttl_pay/unsettled/inv_amt (Check 2's settlement mismatch).
                // COLLECTION and ITEMS keep the default dark invalid-cell style.
                const isTransactionTable = opts.themeClass === 'dscrr-transaction';
                const AMOUNT_FIELDS = isTransactionTable ?
                    new Set(['inv_amt', 'ttl_pay', 'unsettled']) :
                    new Set();

                const renderDataRow = (row, isTotal) => {
                    const rowFlag = row._row_flag ? ' table-warning' : '';
                    const totalClass = isTotal ? ' dscrr-total-row' : '';
                    const subtotalClass = (!isTotal && row.is_subtotal) ? ' table-light fst-italic' : '';

                    const docNoClass = row._doc_no_flag ? 'dscrr-invalid-cell' : '';
                    const docNoTitle = row._doc_no_tooltip ? ` title="${escapeHtml(row._doc_no_tooltip)}"` : '';
                    let cells =
                        `<td>${escapeHtml(row.doc_type)}</td><td class="${docNoClass}"${docNoTitle}>${escapeHtml(row.doc_no)}</td>`;
                    block.columns.forEach(c => {
                        const raw = row[c.field];
                        const flagged = row._flags && row._flags.has(c.field);
                        const cellClass = flagged ?
                            ('dscrr-invalid-cell' + (AMOUNT_FIELDS.has(c.field) ?
                                ' dscrr-invalid-cell-amount' : '')) :
                            '';
                        const align = NUMERIC_FIELDS.has(c.field) ? 'text-end' : '';
                        const tooltipKey = `_${c.field}_tooltip`;
                        const title = row[tooltipKey] ? ` title="${escapeHtml(row[tooltipKey])}"` : '';
                        cells +=
                            `<td class="${cellClass} ${align}"${title}>${escapeHtml(formatValue(c.field, raw))}</td>`;
                    });

                    return `<tr class="${totalClass}${subtotalClass}${rowFlag}">${cells}</tr>`;
                };

                let bodyHtml = '';
                if (block.totalsRowData) {
                    bodyHtml += renderDataRow(block.totalsRowData, true);
                }
                const displayRows = opts.hideSubtotalRows ? block.rows.filter(r => !r.is_subtotal) : block.rows;
                displayRows.forEach(row => {
                    bodyHtml += renderDataRow(row, false);
                    if (row._expectedRow) {
                        bodyHtml += renderExpectedRow(block, row._expectedRow);
                    }
                });

                return `
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-hover align-middle dscrr-table ${opts.themeClass || ''}">
                    <thead>
                        <tr>${headCells.map(h => `<th>${h}</th>`).join('')}</tr>
                    </thead>
                    <tbody>${bodyHtml || `<tr><td colspan="${headCells.length}" class="text-muted">No rows found.</td></tr>`}</tbody>
                </table>
            </div>
        `;
            }

            function renderPreview(blocksBySheet) {
                const $container = $('#blocks-container').empty();
                let totalIssues = 0;
                let anyBlockFound = false;

                blocksBySheet.forEach(({
                    sheetName,
                    transactionBlock,
                    collectionBlock,
                    itemsBlock,
                    issues
                }) => {
                    if (!transactionBlock && !collectionBlock && !itemsBlock)
                        return;
                    anyBlockFound = true;
                    totalIssues += issues.length;

                    $container.append('<span>Transaction</span>');
                    $container.append(renderTable(transactionBlock, {
                        title: 'TRANSACTION',
                        themeClass: 'dscrr-transaction'
                    }));

                    $container.append('<span>Collection</span');
                    $container.append(renderTable(collectionBlock, {
                        title: 'COLLECTION',
                        themeClass: 'dscrr-collection'
                    }));

                    $container.append('<span>Items</span>');
                    $container.append(renderTable(itemsBlock, {
                        title: 'ITEMS',
                        themeClass: 'dscrr-items',
                        hideSubtotalRows: true
                    }));
                });

                renderValidationSummary(totalIssues);
                lastBlocks = blocksBySheet;

                if (!anyBlockFound) {
                    $('#preview-empty').show();
                    return;
                }
                $('#preview-wrapper').show();
            }

            // ---- file handling ---------------------------------------------------

            $('#file').on('change', function(e) {
                const file = e.target.files[0];
                clearPreview();

                if (!file) return;

                $('#preview-loading').show();

                const reader = new FileReader();
                reader.onload = function(evt) {
                    try {
                        const data = new Uint8Array(evt.target.result);
                        const workbook = XLSX.read(data, {
                            type: 'array'
                        });

                        const blocksBySheet = workbook.SheetNames.map(sheetName => {
                            const ws = workbook.Sheets[sheetName];

                            const transactionBlock = extractFullBlock(ws, sheetName,
                                'TRANSACTION', ROW_TYPE_TRANSACTION);
                            const collectionBlock = extractFullBlock(ws, sheetName,
                                'COLLECTION', ROW_TYPE_COLLECTION, {
                                    carryDoc: true
                                });
                            const itemsBlock = extractFullBlock(ws, sheetName, 'ITEMS',
                                ROW_TYPE_ITEM, {
                                    carryDoc: true,
                                    codeColumnAfter: 'TERMS'
                                });

                            const issues = validateBlocks(transactionBlock, collectionBlock,
                                    itemsBlock)
                                .concat(validateDocSequence(transactionBlock))
                                .concat(validateDocSequence(collectionBlock))
                                .concat(validateDocSequence(itemsBlock))
                                .concat(validateItemCodes(itemsBlock))
                                .concat(validateItemLineAmounts(itemsBlock));

                            return {
                                sheetName,
                                transactionBlock,
                                collectionBlock,
                                itemsBlock,
                                issues
                            };
                        });

                        renderPreview(blocksBySheet);
                    } catch (err) {
                        console.error('Preview parse error:', err);
                        $('#preview-empty').text('Could not read this file for preview.').show();
                    } finally {
                        $('#preview-loading').hide();
                    }
                };
                reader.readAsArrayBuffer(file);
            });

            // ---- upload handling ---------------------------------------------------

            $('#dscrr-form').on('submit', async function(e) {
                e.preventDefault();

                const totalIssues = (lastBlocks || []).reduce(
                    (sum, b) => sum + (b.issues ? b.issues.length : 0),
                    0
                );

                if (totalIssues > 0) {
                    const confirmation = await Swal.fire({
                        icon: 'warning',
                        title: 'Validation issues found',
                        text: `This file has ${totalIssues} validation issue(s) highlighted in red. Upload anyway?`,
                        showCancelButton: true,
                        confirmButtonText: 'Upload anyway',
                        cancelButtonText: 'Cancel'
                    });

                    if (!confirmation.isConfirmed) {
                        return;
                    }
                }

                let form = this;
                let formData = new FormData(form);

                $('#upload-btn').prop('disabled', true);
                $('#upload-overlay').css('display', 'flex');

                $.ajax({
                    url: $(form).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function(response) {
                        console.log(response.is_dscrr_exists);
                        $('#upload-overlay').hide();
                        $('#upload-btn').prop('disabled', false);

                        if (response.is_dscrr_exists == true) {
                            Swal.fire({
                                title: "Record Existing",
                                text: "Do you want to overwrite the current record?",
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
                                    formData.append('_token', "{{ csrf_token() }}");

                                    $.ajax({
                                        url: "{{ route('insert_dscrr_data') }}",
                                        type: "POST",
                                        data: formData,
                                        processData: false,
                                        contentType: false,

                                        success: function(response) {
                                            Swal.fire({
                                                title: "Success!",
                                                text: "Record updated!",
                                                icon: "success",
                                                confirmButtonText: "OK",
                                                width: '500px',
                                                padding: '2rem',
                                                customClass: {
                                                    confirmButton: 'btn btn-outline-dark btn-sm px-4',
                                                    title: 'fs-4',
                                                    htmlContainer: 'fs-6'
                                                },
                                                buttonsStyling: false,
                                            });

                                            $('#dscrr-form')[0].reset();
                                            clearPreview();
                                        },

                                        error: function(xhr) {
                                            console.error(xhr.responseText);
                                        }
                                    });
                                }
                            });
                        } else {
                            formData.append('_token', "{{ csrf_token() }}");

                            $.ajax({
                                url: "{{ route('insert_dscrr_data') }}",
                                type: "POST",
                                data: formData,
                                processData: false,
                                contentType: false,

                                success: function(response) {
                                    Swal.fire({
                                        title: "Success!",
                                        text: "File uploaded successfully!",
                                        icon: "success",
                                        confirmButtonText: "OK",
                                        width: '500px',
                                        padding: '2rem',
                                        customClass: {
                                            confirmButton: 'btn btn-outline-dark btn-sm px-4',
                                            title: 'fs-4',
                                            htmlContainer: 'fs-6'
                                        },
                                        buttonsStyling: false,
                                    });

                                    $('#dscrr-form')[0].reset();
                                    clearPreview();
                                },

                                error: function(xhr) {
                                    console.error(xhr.responseText);
                                }
                            });
                        }
                    },

                    error: function(xhr) {

                        $('#upload-overlay').hide();
                        $('#upload-btn').prop('disabled', false);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message ||
                                'Something went wrong while uploading the file.'
                        });
                    }
                });
            });

            // Safety net: if the browser restores this page from bfcache
            // (e.g. user hits Back after uploading), make sure the overlay
            // isn't stuck visible and the preview/file input are reset.
            $(window).on('pageshow', function(e) {
                const bfcached = e.originalEvent && e.originalEvent.persisted;
                if (bfcached) {
                    $('#upload-overlay').hide();
                    $('#upload-btn').prop('disabled', false);
                    $('#file').val('');
                    clearPreview();
                }
            });
        });

        $(document).ready(function() {
            let monitoringTable = null;

            $('#viewMonitoringModal').on('click', function() {
                $('#monitoringModal').modal('show');

                if (monitoringTable) {
                    // Table already exists — just refresh with current year filter
                    monitoringTable.ajax.reload();
                    return;
                }

                let columns = [{
                    data: 'date',
                    title: 'Date'
                }];

                @foreach ($branches as $code => $name)
                    columns.push({
                        data: "{{ $code }}",
                        title: "{{ $name }}",
                        defaultContent: ''
                    });
                @endforeach

                monitoringTable = $('#monitoringTable').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('dscrrMonitoring') }}",
                        data: function(d) {
                            d.year = $('#monitoringYearFilter').val();
                        }
                    },
                    columns: columns,
                    pageLength: 366,
                    lengthMenu: [
                        [366, 730],
                        [366, 730]
                    ]
                });
            });

            // Reload the table whenever the year changes
            $('#monitoringYearFilter').on('change', function() {
                if (!monitoringTable) return;

                const $filter = $(this);

                $filter.prop('disabled', true);
                $('#monitoringTableLoading').removeClass('d-none');

                monitoringTable.ajax.reload(function() {
                    $filter.prop('disabled', false);
                    $('#monitoringTableLoading').addClass('d-none');
                }, false); // false = keep current paging position
            });
        });
    </script>

@endsection
