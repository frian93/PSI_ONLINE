<?php

namespace App\Http\Controllers;

use App\Models\DSCRRItemized;
use App\Models\DSCRRSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class copyDscrrImportController extends Controller
{
    //

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        $spreadsheet = IOFactory::load($request->file('file')->getRealPath());



        $sheet = null;
        foreach ($spreadsheet->getSheetNames() as $name) {
            if (str_starts_with(strtoupper($name), 'DSCRR')) {
                $sheet = $spreadsheet->getSheetByName($name);
                break;
            }
        }


        if (! $sheet) {
            return back()->withErrors(['file' => 'Could not find a DSCRR sheet in this file.']);
        }

        $highestRow = $sheet->getHighestDataRow();
        $now        = now();
        $rows       = [];

        // Carried forward across rows within an SI group, since doc_type/doc_no
        // are only populated on the FIRST row of each SI — FREE/bundled rows
        // below it leave A/B blank but still belong to that SI.
        $currentDocType = null;
        $currentDocNo   = null;

        for ($row = 1; $row <= $highestRow; $row++) {
            $flag = $sheet->getCell("AS{$row}")->getCalculatedValue();

            // dd($flag);
            if ((int) $flag !== 5) {
                continue;
            }

            $docType   = $sheet->getCell("A{$row}")->getCalculatedValue();
            $docNo     = $sheet->getCell("B{$row}")->getCalculatedValue();
            $modelName = $sheet->getCell("P{$row}")->getCalculatedValue();

            // A new SI starts wherever doc_type/doc_no are actually present
            if (filled($docType) || filled($docNo)) {
                $currentDocType = $docType;
                $currentDocNo   = $docNo;
            }

            // The per-SI subtotal row (qty total, no item) has no model name — skip it.
            // Also skip stray rows before any SI has been seen yet.
            if (blank($modelName) || (blank($currentDocType) && blank($currentDocNo))) {
                continue;
            }

            $rows[] = [
                'doc_type'      => $currentDocType,
                'doc_no'        => $currentDocNo,
                'reference'     => $sheet->getCell("C{$row}")->getCalculatedValue(),
                'customer_name' => $sheet->getCell("I{$row}")->getCalculatedValue(),
                'remarks'       => $sheet->getCell("L{$row}")->getCalculatedValue(),
                'qty'           => $sheet->getCell("N{$row}")->getCalculatedValue(),
                'model_name'    => $modelName,
                'bundle_guide'  => $sheet->getCell("V{$row}")->getCalculatedValue(),
                'srp'           => $sheet->getCell("Z{$row}")->getCalculatedValue(),
                'auth'          => $sheet->getCell("AC{$row}")->getCalculatedValue(),
                'final'         => $sheet->getCell("AF{$row}")->getCalculatedValue(),
                'up'            => $sheet->getCell("AG{$row}")->getCalculatedValue(),
                'inv_amount'    => $sheet->getCell("AH{$row}")->getCalculatedValue(),
                'claimable'     => $sheet->getCell("AI{$row}")->getCalculatedValue(),
                'terms'         => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
                'u_inc'         => $sheet->getCell("AM{$row}")->getCalculatedValue(),
                'inc_r'         => $sheet->getCell("AN{$row}")->getCalculatedValue(),
                'prep_by'       => $sheet->getCell("AO{$row}")->getCalculatedValue(),
                'coor'          => $sheet->getCell("AP{$row}")->getCalculatedValue(),
                'column_AT'     => $sheet->getCell("AT{$row}")->getCalculatedValue(),
                'column_AU'     => $sheet->getCell("AU{$row}")->getCalculatedValue(),
                'column_AV'     => $sheet->getCell("AV{$row}")->getCalculatedValue(),
                'column_AW'     => $sheet->getCell("AW{$row}")->getCalculatedValue(),
                'column_AX'     => $sheet->getCell("AX{$row}")->getCalculatedValue(),
                'column_AY'     => $sheet->getCell("AY{$row}")->getCalculatedValue(),
                'column_AZ'     => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
                'status'        => '1',
                'created_at'    => $now,
                'updated_at'    => $now,
            ];
        }

        if (empty($rows)) {
            return back()->withErrors(['file' => 'No itemized rows (AS = 5) found in this file.']);
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DSCRRItemized::insert($chunk);
        }

        return back()->with('success', count($rows) . ' itemized rows uploaded.');
    }

    //!import

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $path = $request->file('file')->getRealPath();
        $spreadsheet = IOFactory::load($path);

        $rowsInserted = 0;
        $summariesInserted = 0;

        foreach ($spreadsheet->getAllSheets() as $sheet) {
            $items = $this->extractItemsBlock($sheet);
            $summaries = $this->extractSummaryBlock($sheet);

            if (!empty($items)) {
                DB::transaction(function () use ($items, $request, &$rowsInserted) {
                    foreach ($items as $row) {
                        // Skip fully blank rows
                        if (collect($row)->filter(fn($v) => $v !== null && $v !== '')->isEmpty()) {
                            continue;
                        }

                        DSCRRItemized::create(array_merge(
                            $this->mapToDscrrItemized($row),
                            ['source_file' => $request->file('file')->getClientOriginalName()]
                        ));
                        $rowsInserted++;
                    }
                });
            }

            if (!empty($summaries)) {
                DB::transaction(function () use ($summaries, $request, &$summariesInserted) {
                    foreach ($summaries as $row) {
                        DSCRRSummary::create(array_merge(
                            $row,
                            ['source_file' => $request->file('file')->getClientOriginalName()]
                        ));
                        $summariesInserted++;
                    }
                });
            }
        }

        return redirect()->back()->with(
            'success',
            "Imported {$rowsInserted} item row(s) and {$summariesInserted} summary row(s)."
        );
    }

    /**
     * The dscrr_itemized table only has columns for a subset of what gets
     * extracted (doc_type, doc_no, m_code, qty, m_name, free_guide, remarks).
     * Everything else extracted from the sheet (reference, customer_name,
     * srp, auth, terms, coor, etc.) stays available on $row for future
     * tables/columns — this is the one place that decides what actually
     * gets persisted today.
     *
     * remarks here is the per-item-row REMARKS column (from $headerMap in
     * extractItemsBlock()), captured for every row in the AS === 5 block —
     * not just the SI-declaring row. This is persisted in addition to (not
     * instead of) the summary-level remarks in DSCRRSummary, which comes
     * from the SI-declaring row only, matched by doc_no — see
     * buildRemarksMap(). Requires a `remarks` column on dscrr_itemized
     * (nullable string) and 'remarks' in the model's $fillable if
     * mass-assignment is guarded.
     */
    private function mapToDscrrItemized(array $row): array
    {
        return [
            'doc_type'    => $row['doc_type'] ?? null,
            'doc_no'      => $row['doc_no'] ?? null,
            'm_code'      => $row['m_code'] ?? null,
            'qty'         => $row['qty'] ?? null,
            'm_name'      => $row['model_name'] ?? null,
            'free_guide'  => $row['bundled_guide'] ?? null,
            'remarks'     => $row['remarks'] ?? null,
        ];
    }

    /**
     * PhpSpreadsheet 2.x removed getCellByColumnAndRow(). This rebuilds a
     * string coordinate (e.g. "C5") from a column index + row number and
     * fetches the cell through the standard getCell().
     */
    private function cellAt(Worksheet $sheet, int $colIndex, int $row)
    {
        $colLetter = Coordinate::stringFromColumnIndex($colIndex);
        return $sheet->getCell("{$colLetter}{$row}");
    }

    /**
     * Row-type indicator column. Every row belonging to the ITEMS/COOR block
     * (SI header row, FREE/bundled item rows, and the recap row) is flagged
     * with the value 5 in this column — no other row on the sheet is. This
     * replaces the old "stop after two consecutive blank rows" heuristic:
     * we now just ask "is this row flagged as an item-block row" instead of
     * guessing where the block ends from blank streaks.
     */
    private const ROW_TYPE_COL = 'AS';
    private const ROW_TYPE_ITEM = 5;

    private function extractItemsBlock(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestDataRow();
        $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());

        $headerMap = [
            'ITEMS'         => 'items',
            'REFERENCE'     => 'reference',
            'CUSTOMER NAME' => 'customer_name',
            'REMARKS'       => 'remarks',
            'QTY'           => 'qty',
            'MODEL NAME'    => 'model_name',
            'BUNDLED GUIDE' => 'bundled_guide',
            'SRP'           => 'srp',
            'AUTH'          => 'auth',
            'FINAL'         => 'final',
            'UP'            => 'up',
            'INV.AMT'       => 'inv_amt',
            'CLAIMABLE'     => 'claimable',
            'TERMS'         => 'terms',
            'U_INC'         => 'u_inc',
            'INC_R'         => 'inc_r',
            'Pre.by'        => 'prepared_by',
            'COOR'          => 'coor',
        ];

        $codeColumnAfter = 'TERMS';
        $codeColumnField = 'm_code';

        // 1. Find the row/column where "ITEMS" appears, and the column where "COOR" appears.
        //    Still needed to map columns -> field names, even though row selection
        //    below no longer depends on this for its start/end boundary.
        $headerRow = null;
        $startCol = null;
        $endCol = null;

        for ($r = 1; $r <= $highestRow; $r++) {
            for ($c = 1; $c <= $highestColIndex; $c++) {
                $val = trim((string) $this->cellAt($sheet, $c, $r)->getValue());
                if ($val === 'ITEMS') {
                    $headerRow = $r;
                    $startCol = $c;
                }
                if ($headerRow === $r && $val === 'COOR') {
                    $endCol = $c;
                }
            }
            if ($headerRow !== null && $endCol !== null) {
                break;
            }
        }

        if ($headerRow === null || $endCol === null) {
            return []; // block not found on this sheet
        }

        // 2. Within [startCol, endCol] on the header row, collect the columns
        //    that carry a recognized header label, plus the blank "code"
        //    column that immediately follows $codeColumnAfter.
        $columns = [];
        $prevLabel = null;

        for ($c = $startCol; $c <= $endCol; $c++) {
            $label = trim((string) $this->cellAt($sheet, $c, $headerRow)->getValue());

            if ($label !== '' && isset($headerMap[$label])) {
                $columns[$c] = $headerMap[$label];
                $prevLabel = $label;
                continue;
            }

            if ($label === '' && $prevLabel === $codeColumnAfter) {
                $columns[$c] = $codeColumnField;
                $prevLabel = null;
                continue;
            }

            if ($label !== '') {
                $prevLabel = $label;
            }
        }

        $docNoCol = $startCol + 1;
        $rowTypeColIndex = Coordinate::columnIndexFromString(self::ROW_TYPE_COL);

        // 3. Walk every row after the header and only look at rows flagged as
        //    item-block rows (AS === 5). Forward-fill the doc type ("SI") and
        //    doc number onto every item row within a group, and skip the recap
        //    row (no model name).
        $rows = [];
        $currentDocType = null;
        $currentDocNo = null;

        for ($r = $headerRow + 1; $r <= $highestRow; $r++) {
            $rowType = $this->cellAt($sheet, $rowTypeColIndex, $r)->getCalculatedValue();

            if ((int) $rowType !== self::ROW_TYPE_ITEM) {
                continue;
            }

            $row = [];
            foreach ($columns as $c => $field) {
                $row[$field] = $this->cellAt($sheet, $c, $r)->getCalculatedValue();
            }

            // If this row starts a new SI, remember its type ("SI") and doc
            // number separately for the following item rows in this group.
            $itemsVal = trim((string) ($row['items'] ?? ''));
            if ($itemsVal !== '') {
                $docNo = trim((string) $this->cellAt($sheet, $docNoCol, $r)->getCalculatedValue());
                $currentDocType = $itemsVal;
                $currentDocNo = $docNo !== '' ? $docNo : null;
            }

            // Recap row: no model name, and didn't start a new SI either —
            // just rolled-up totals for the group above it. Skip it, and
            // don't let it reset the current doc type/number.
            $modelName = trim((string) ($row['model_name'] ?? ''));
            $customerName = trim((string) ($row['customer_name'] ?? ''));
            if ($modelName === '' && $customerName === '' && $itemsVal === '') {
                continue;
            }

            // A real item row showed up but no doc type/number has ever been
            // detected — sheet doesn't match the expected structure. Stop
            // collecting; whatever we already gathered is still returned.
            if ($currentDocType === null) {
                break;
            }

            $row['doc_type'] = $currentDocType;
            $row['doc_no'] = $currentDocNo;
            unset($row['items']); // superseded by doc_type/doc_no

            $rows[] = $row;
        }

        return $rows;
    }
    //end of import


    // SUMMARY

    /**
     * TRANSACTION block constants. Mirrors the ITEMS block: "TRANSACTION" is
     * the header label (column A), doc_no sits in the very next column (B)
     * with no header label of its own. AS === 3 flags a genuine SI row in
     * this block, but the block is a fixed-size template — some AS === 3
     * rows are blank padding with no doc number, so those must be skipped.
     *
     * The transaction date and branch are NOT per-row — they're single
     * sheet-level values at fixed cells (AT5 for date, AR5 for the branch
     * code), the same for every summary row on that sheet.
     *
     * The buyer code is NOT in the TRANSACTION block at all — it's sourced
     * from the ITEMS block's AY column, on the SI-declaring row (AS === 5),
     * and matched back to each summary row by doc_no. See buildBuyerCodeMap().
     *
     * Remarks (for the SUMMARY table) is also not in the TRANSACTION block —
     * the TRANSACTION header row has no REMARKS label anywhere in it. It's
     * sourced from the ITEMS block instead, from the SI-declaring row
     * (AS === 5, same row buyer_code comes from) via its REMARKS column.
     * Matched back to each summary row by doc_no, same pattern as
     * buyer_code. See buildRemarksMap().
     */
    private const SUMMARY_HEADER_LABEL = 'TRANSACTION';
    private const TRANSACTION_ROW_TYPE = 3;
    private const TRANSACTION_DATE_CELL = 'AT5';
    private const BRANCH_CELL = 'AR5';

    private const ITEMS_HEADER_LABEL = 'ITEMS';
    private const BUYER_CODE_SOURCE_COL = 'AY';
    private const REMARKS_HEADER_LABEL = 'REMARKS';
    private const REFERENCE_HEADER_LABEL = 'REFERENCE';

    /**
     * Scans the ITEMS block for SI-declaring rows (AS === 5, and the row
     * carries the "SI" label in the ITEMS column itself) and returns a
     * doc_no => buyer_code map built from that row's AY value. Recap and
     * FREE/bundled item rows don't carry AY, so only the SI-declaring row
     * for each group is used.
     */
    private function buildBuyerCodeMap(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestDataRow();
        $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());

        $headerRow = null;
        $startCol = null;
        $endCol = null;

        for ($r = 1; $r <= $highestRow; $r++) {
            for ($c = 1; $c <= $highestColIndex; $c++) {
                $val = trim((string) $this->cellAt($sheet, $c, $r)->getValue());
                if ($val === self::ITEMS_HEADER_LABEL) {
                    $headerRow = $r;
                    $startCol = $c;
                }
                if ($headerRow === $r && $val === 'COOR') {
                    $endCol = $c;
                }
            }
            if ($headerRow !== null && $endCol !== null) {
                break;
            }
        }

        if ($headerRow === null) {
            return []; // ITEMS block not found on this sheet
        }

        $docNoCol = $startCol + 1;
        $rowTypeColIndex = Coordinate::columnIndexFromString(self::ROW_TYPE_COL);
        $buyerCodeColIndex = Coordinate::columnIndexFromString(self::BUYER_CODE_SOURCE_COL);

        $map = [];

        for ($r = $headerRow + 1; $r <= $highestRow; $r++) {
            $rowType = $this->cellAt($sheet, $rowTypeColIndex, $r)->getCalculatedValue();
            if ((int) $rowType !== self::ROW_TYPE_ITEM) {
                continue;
            }

            // Only the SI-declaring row carries a value in the ITEMS column
            // itself — FREE/bundled item rows and the recap row leave it blank.
            $itemsVal = trim((string) $this->cellAt($sheet, $startCol, $r)->getValue());
            if ($itemsVal === '') {
                continue;
            }

            $docNo = trim((string) $this->cellAt($sheet, $docNoCol, $r)->getCalculatedValue());
            if ($docNo === '') {
                continue;
            }

            $buyerCode = trim((string) $this->cellAt($sheet, $buyerCodeColIndex, $r)->getCalculatedValue());
            $map[$docNo] = $buyerCode !== '' ? $buyerCode : null;
        }

        return $map;
    }

    /**
     * Scans the ITEMS block for SI-declaring rows (AS === 5, and the row
     * carries the "SI" label in the ITEMS column itself — same condition
     * buildBuyerCodeMap() uses) and returns a doc_no => remarks map built
     * from that row's REMARKS column. The REMARKS column is located
     * dynamically off the ITEMS header row (it sits at column L on the
     * sheets we've seen, between CUSTOMER NAME and QTY, but we don't
     * hardcode that — we scan the header row for the REMARKS label instead,
     * bounded by [startCol, endCol] via the ITEMS...COOR span).
     */
    private function buildRemarksMap(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestDataRow();
        $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());

        $headerRow = null;
        $startCol = null;
        $endCol = null;

        for ($r = 1; $r <= $highestRow; $r++) {
            for ($c = 1; $c <= $highestColIndex; $c++) {
                $val = trim((string) $this->cellAt($sheet, $c, $r)->getValue());
                if ($val === self::ITEMS_HEADER_LABEL) {
                    $headerRow = $r;
                    $startCol = $c;
                }
                if ($headerRow === $r && $val === 'COOR') {
                    $endCol = $c;
                }
            }
            if ($headerRow !== null && $endCol !== null) {
                break;
            }
        }

        if ($headerRow === null || $endCol === null) {
            return []; // ITEMS block not found on this sheet
        }

        // Find the REMARKS column within [startCol, endCol] on the header row.
        $remarksCol = null;
        for ($c = $startCol; $c <= $endCol; $c++) {
            $label = trim((string) $this->cellAt($sheet, $c, $headerRow)->getValue());
            if ($label === self::REMARKS_HEADER_LABEL) {
                $remarksCol = $c;
                break;
            }
        }

        if ($remarksCol === null) {
            return []; // REMARKS column not found in the ITEMS header row
        }

        $docNoCol = $startCol + 1;
        $rowTypeColIndex = Coordinate::columnIndexFromString(self::ROW_TYPE_COL);

        $map = [];

        for ($r = $headerRow + 1; $r <= $highestRow; $r++) {
            $rowType = $this->cellAt($sheet, $rowTypeColIndex, $r)->getCalculatedValue();
            if ((int) $rowType !== self::ROW_TYPE_ITEM) {
                continue;
            }

            // Only the SI-declaring row carries a value in the ITEMS column
            // itself — FREE/bundled item rows and the recap row leave it blank.
            $itemsVal = trim((string) $this->cellAt($sheet, $startCol, $r)->getValue());
            if ($itemsVal === '') {
                continue;
            }

            $docNo = trim((string) $this->cellAt($sheet, $docNoCol, $r)->getCalculatedValue());
            if ($docNo === '') {
                continue;
            }

            $remarks = trim((string) $this->cellAt($sheet, $remarksCol, $r)->getCalculatedValue());

            // Every row in an SI group carries 'SI' in the ITEMS column (not
            // just a single "declaring" row), so this loop visits every row
            // of the group, not one. REMARKS is genuinely per-row and often
            // blank/'0' padding on some rows within a group — don't let
            // those overwrite a real remark already found for this doc_no.
            // '0' is treated as "no remark" (sheet's default filler), same
            // as an empty cell.
            $isMeaningful = $remarks !== '' && $remarks !== '0';

            if ($isMeaningful) {
                $map[$docNo] = $remarks;
            } elseif (!array_key_exists($docNo, $map)) {
                $map[$docNo] = null;
            }
        }

        return $map;
    }

    /**
     * Scans the ITEMS block the same way buildRemarksMap() does, but for the
     * REFERENCE column instead. Same overwrite issue applies (every row in
     * an SI group carries 'SI' in the ITEMS column, and REFERENCE is often
     * '0' padding or blank on most rows of a group with the real value only
     * on one row) — so a row only overwrites the map if it's meaningful,
     * same as remarks.
     */
    private function buildReferenceMap(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestDataRow();
        $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());

        $headerRow = null;
        $startCol = null;
        $endCol = null;

        for ($r = 1; $r <= $highestRow; $r++) {
            for ($c = 1; $c <= $highestColIndex; $c++) {
                $val = trim((string) $this->cellAt($sheet, $c, $r)->getValue());
                if ($val === self::ITEMS_HEADER_LABEL) {
                    $headerRow = $r;
                    $startCol = $c;
                }
                if ($headerRow === $r && $val === 'COOR') {
                    $endCol = $c;
                }
            }
            if ($headerRow !== null && $endCol !== null) {
                break;
            }
        }

        if ($headerRow === null || $endCol === null) {
            return []; // ITEMS block not found on this sheet
        }

        // Find the REFERENCE column within [startCol, endCol] on the header row.
        $referenceCol = null;
        for ($c = $startCol; $c <= $endCol; $c++) {
            $label = trim((string) $this->cellAt($sheet, $c, $headerRow)->getValue());
            if ($label === self::REFERENCE_HEADER_LABEL) {
                $referenceCol = $c;
                break;
            }
        }

        if ($referenceCol === null) {
            return []; // REFERENCE column not found in the ITEMS header row
        }

        $docNoCol = $startCol + 1;
        $rowTypeColIndex = Coordinate::columnIndexFromString(self::ROW_TYPE_COL);

        $map = [];

        for ($r = $headerRow + 1; $r <= $highestRow; $r++) {
            $rowType = $this->cellAt($sheet, $rowTypeColIndex, $r)->getCalculatedValue();
            if ((int) $rowType !== self::ROW_TYPE_ITEM) {
                continue;
            }

            $itemsVal = trim((string) $this->cellAt($sheet, $startCol, $r)->getValue());
            if ($itemsVal === '') {
                continue;
            }

            $docNo = trim((string) $this->cellAt($sheet, $docNoCol, $r)->getCalculatedValue());
            if ($docNo === '') {
                continue;
            }

            $reference = trim((string) $this->cellAt($sheet, $referenceCol, $r)->getCalculatedValue());
            $isMeaningful = $reference !== '' && $reference !== '0';

            if ($isMeaningful) {
                $map[$docNo] = $reference;
            } elseif (!array_key_exists($docNo, $map)) {
                $map[$docNo] = null;
            }
        }

        return $map;
    }
    private function extractSummaryBlock(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestDataRow();
        $highestColIndex = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());

        // 1. Find "TRANSACTION" (start) and "COOR" (end) on the header row.
        $headerRow = null;
        $startCol = null;
        $endCol = null;

        for ($r = 1; $r <= $highestRow; $r++) {
            for ($c = 1; $c <= $highestColIndex; $c++) {
                $val = trim((string) $this->cellAt($sheet, $c, $r)->getValue());
                if ($val === self::SUMMARY_HEADER_LABEL) {
                    $headerRow = $r;
                    $startCol = $c;
                }
                if ($headerRow === $r && $val === 'COOR') {
                    $endCol = $c;
                }
            }
            if ($headerRow !== null && $endCol !== null) {
                break;
            }
        }

        if ($headerRow === null || $endCol === null) {
            return []; // block not found on this sheet
        }

        $docTypeCol = $startCol;
        $docNoCol = $startCol + 1;

        // Locate CUSTOMER NAME within the header row.
        $customerCol = null;
        for ($c = $startCol; $c <= $endCol; $c++) {
            $label = trim((string) $this->cellAt($sheet, $c, $headerRow)->getValue());
            if ($label === 'CUSTOMER NAME') {
                $customerCol = $c;
                break;
            }
        }

        $rowTypeColIndex = Coordinate::columnIndexFromString(self::ROW_TYPE_COL);

        // Read the sheet-level transaction date and branch once.
        $rawDate = trim((string) $sheet->getCell(self::TRANSACTION_DATE_CELL)->getCalculatedValue());
        $transactionDate = $this->parseTransactionDate($rawDate);

        $rawBranch = trim((string) $sheet->getCell(self::BRANCH_CELL)->getCalculatedValue());
        $branch = $rawBranch !== '' ? $rawBranch : null;

        // Buyer code comes from the ITEMS block (AY, on AS === 5 SI rows).
        // Remarks and reference (summary-level) also come from the ITEMS
        // block (REMARKS / REFERENCE columns, on AS === 5 rows).
        // All are matched back to each TRANSACTION row by doc_no.
        $buyerCodeMap = $this->buildBuyerCodeMap($sheet);
        $remarksMap = $this->buildRemarksMap($sheet);
        $referenceMap = $this->buildReferenceMap($sheet);

        // 2. Walk rows flagged AS === 3, skipping blank padding rows (no doc_no).
        $rows = [];

        for ($r = $headerRow + 1; $r <= $highestRow; $r++) {
            $rowType = $this->cellAt($sheet, $rowTypeColIndex, $r)->getCalculatedValue();
            if ((int) $rowType !== self::TRANSACTION_ROW_TYPE) {
                continue;
            }

            $docNo = trim((string) $this->cellAt($sheet, $docNoCol, $r)->getCalculatedValue());
            if ($docNo === '') {
                continue; // blank padding row, not a real SI
            }

            $docType = trim((string) $this->cellAt($sheet, $docTypeCol, $r)->getCalculatedValue());
            $customerName = $customerCol
                ? trim((string) $this->cellAt($sheet, $customerCol, $r)->getCalculatedValue())
                : null;

            $rows[] = [
                'doc_type'         => $docType !== '' ? $docType : null,
                'doc_no'           => $docNo,
                'branch'           => $branch,
                'customer_name'    => $customerName !== '' ? $customerName : null,
                'buyer_code'       => $buyerCodeMap[$docNo] ?? null,
                'remarks'          => $remarksMap[$docNo] ?? null,
                'reference'        => $referenceMap[$docNo] ?? null,
                'transaction_date' => $transactionDate,
                'type' => 'type1',
            ];
        }

        return $rows;
    }

    /**
     * The date cell stores text like "08/01/2026" (m/d/Y). Returns Y-m-d for
     * the `date` column, or null if it can't be parsed.
     */
    private function parseTransactionDate(string $raw): ?string
    {
        if ($raw === '') {
            return null;
        }

        try {
            return \Carbon\Carbon::createFromFormat('m/d/Y', $raw)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    //! end of import
}
