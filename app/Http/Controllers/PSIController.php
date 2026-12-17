<?php

namespace App\Http\Controllers;

use App\Models\AdjustSummary;
use App\Models\Branches;
use App\Models\BreakItemized;
use App\Models\BreakSummary;
use App\Models\DSCRRItemized;
use App\Models\DSCRRTransaction;
use App\Models\TransferStockSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PSIController extends Controller
{
    //

    // public function psiReport()
    // {
    //     return view('psi_report');
    // }

    public function index()
    {
        $branches = Branches::where('status', 'Open')
            ->orderBy('psi_vieworder', 'ASC')
            ->get();

        // Sub-columns repeated under every location, same order as the Excel
        $subCols = [
            'BOY',
            'XRYLM',
            'XRMTD',
            'NRYLM',
            'NRMTD',
            'RYLM',
            'RMTD',
            'BYLM',
            'BMTD',
            'AYLM',
            'AMTD',
            'NSYLM',
            'NSMTD',
            'SYLM',
            'SMTD',
            'TAR',
            'BOH',
            'PC',
            'TS',
            'PO'
        ];

        // TOTAL and WH1 first, then each open branch
        $groups = collect(['TOTAL'])
            ->merge($branches->pluck('branch_name')) // <-- change to your branch code/name column
            // ->unique()   // drop duplicates such as WH1
            ->values();

        return view('psi_report', compact('groups', 'subCols'));
    }

    public function data(Request $request)
    {
        $query = DB::table('billp_tmp')->select([
            'id',
            'prod_c',
            'prod_cn',
            'prodbrandn',
            'prod_n',
            'free',
            'pc_rp',
            'pc_pa',
            'pc_lc',
            'pc_wa',
            'pc_pd',
            'pc_fc',
            'nwf',
            'sprd',
            'billptmp_status',
            'pi_imp_lv',
            'act',
            'ly_purc',
            'sly_q',
            'pi_byear',
            'pi_yqa',
            'pi_uq',

            // ---- new columns ----
            'prod_d',
            'bundled',
            'sku1',
            'sku1q',
            'sku2',
            'sku2q',
            'sku3',
            'sku3q',
            'sku4',
            'sku4q',
            'sku5',
            'sku5q',
            'sku6',
            'sku6q',
            'v_item_d',
            'p_vendorc',
            'prn_ctrl',
            'prn_ctrla',
            'pc_wb',
            'pc_wc',
        ]);

        $total = cache()->remember('psi_report_total', 300, fn() => DB::table('billp_tmp')->count());

        // Use the same calendar periods for every dated transaction source.
        $today = now('Asia/Manila');
        $yearStart = $today->copy()->startOfYear();
        $lastMonthEnd = $today->copy()->startOfMonth()->subSecond();
        $monthStart = $today->copy()->startOfMonth();
        $periodFor = static function ($date) use ($yearStart, $lastMonthEnd, $monthStart, $today) {
            if (!$date) {
                return null;
            }

            $date = \Carbon\Carbon::parse($date, 'Asia/Manila');
            if ($date->betweenIncluded($yearStart, $lastMonthEnd)) {
                return 'YLM';
            }
            if ($date->betweenIncluded($monthStart, $today)) {
                return 'MTD';
            }

            return null;
        };

        // The page and Excel export both need these same transaction totals.
        // Reuse them briefly so exporting after the report loads does not repeat
        // the expensive transaction scans and Eloquent relationship loads.
        $maps = cache()->remember('psi_report_maps_' . $today->format('Ymd'), 90, function () use ($today, $periodFor) {
            $moves   = ['RYLM' => [], 'RMTD' => []];
            $sales   = ['SYLM' => [], 'SMTD' => []];
            $adjusts = ['AYLM' => [], 'AMTD' => []];
            $breaks  = ['BYLM' => [], 'BMTD' => []];
            $pobReceived = [];

        // POB receipts by mcode and destination branch. XRYLM is year-to-date
        // through the end of last month; XRMTD is month-to-date.
        $yearToLastMonthEnd = $today->copy()->startOfMonth()->subDay();
        $pobReceipts = DB::table('purchase_order_receipt_items as items')
            ->join('purchase_order_receipts as receipts', 'receipts.id', '=', 'items.receipt_id')
            ->whereNotNull('items.mcode')
            ->where(function ($query) use ($today, $yearToLastMonthEnd) {
                $query->whereBetween('receipts.receipt_date', [$today->copy()->startOfYear()->toDateString(), $yearToLastMonthEnd->toDateString()])
                    ->orWhereBetween('receipts.receipt_date', [$today->copy()->startOfMonth()->toDateString(), $today->toDateString()]);
            })
            ->selectRaw('TRIM(items.mcode) as mcode, receipts.branch, receipts.receipt_date, SUM(items.received_qty) as received_qty')
            ->groupBy('items.mcode', 'receipts.branch', 'receipts.receipt_date')
            ->get();

        foreach ($pobReceipts as $receipt) {
            $code = trim($receipt->mcode);
            $branch = trim($receipt->branch);
            if ($code === '' || $branch === '') {
                continue;
            }

            $date = $receipt->receipt_date;
            if ($date >= $today->copy()->startOfYear()->toDateString() && $date <= $yearToLastMonthEnd->toDateString()) {
                $pobReceived['XRYLM'][$code][$branch] = ($pobReceived['XRYLM'][$code][$branch] ?? 0) + (float) $receipt->received_qty;
                $pobReceived['XRYLM'][$code]['TOTAL'] = ($pobReceived['XRYLM'][$code]['TOTAL'] ?? 0) + (float) $receipt->received_qty;
            } elseif ($date >= $today->copy()->startOfMonth()->toDateString() && $date <= $today->toDateString()) {
                $pobReceived['XRMTD'][$code][$branch] = ($pobReceived['XRMTD'][$code][$branch] ?? 0) + (float) $receipt->received_qty;
                $pobReceived['XRMTD'][$code]['TOTAL'] = ($pobReceived['XRMTD'][$code]['TOTAL'] ?? 0) + (float) $receipt->received_qty;
            }
        }

        // Net received qty per mcode per branch: +received to ship_to, -qty from ship_from
        //!TS
        $summaries = TransferStockSummary::with('TsItemized')
            ->where('status', '1')
            ->where('ts_status', 'Received')
            ->get();

        foreach ($summaries as $ts) {
            foreach ($ts->TsItemized as $item) {
                if ($item->status != '1' || $item->received_qty === null) {
                    continue;
                }
                $code         = trim($item->mcode);
                $received_qty = (float) $item->received_qty;
                $qty          = (float) $item->qty;

                $period = $periodFor($ts->receiver_date_process ?? $ts->date_process);
                if (!$period) {
                    continue;
                }
                $column = $period === 'YLM' ? 'RYLM' : 'RMTD';

                $moves[$column][$code][$ts->ship_to] = ($moves[$column][$code][$ts->ship_to] ?? 0) + $received_qty;
                $moves[$column][$code][$ts->ship_from] = ($moves[$column][$code][$ts->ship_from] ?? 0) - $qty;

                // TOTAL = sum of all branches = received in minus sent out
                $moves[$column][$code]['TOTAL'] = ($moves[$column][$code]['TOTAL'] ?? 0) + $received_qty - $qty;
            }
        }

        // Sales (DSC) per mcode per branch -> SYLM / SMTD
        //!DSC
        $dscItemized = DSCRRItemized::with('dscBranchName')->where('status', '1')->get();
        $dscDates = DSCRRTransaction::query()
            ->select('doc_no', DB::raw('MIN(transaction_date) as transaction_date'))
            ->whereNotNull('transaction_date')
            ->groupBy('doc_no')
            ->pluck('transaction_date', 'doc_no');
        foreach ($dscItemized as $dsc) {
            $code   = trim($dsc->mcode);
            $branch = $dsc->dscBranchName->branch_name ?? null;
            $qty    = (float) $dsc->qty;

            if (!$code || !$branch) {
                continue;
            }

            $period = $periodFor($dscDates[$dsc->doc_no] ?? null);
            if (!$period) {
                continue;
            }
            $column = $period === 'YLM' ? 'SYLM' : 'SMTD';
            $sales[$column][$code][$branch] = ($sales[$column][$code][$branch] ?? 0) + $qty;
            $sales[$column][$code]['TOTAL'] = ($sales[$column][$code]['TOTAL'] ?? 0) + $qty;
        }

        // Adjustments per mcode per branch -> AYLM / AMTD (qty is already + or -)
        //!ADJUST
        $adjustSummaries = AdjustSummary::with('adjustItemized')
            ->where('status', '1')
            ->get();

        foreach ($adjustSummaries as $adj) {
            $branch = $adj->branch;
            $period = $periodFor($adj->transaction_date);
            if (!$period) {
                continue;
            }
            $column = $period === 'YLM' ? 'AYLM' : 'AMTD';

            foreach ($adj->adjustItemized as $item) {
                if ($item->status != '1') {
                    continue;
                }
                $code = trim($item->mcode);
                $qty  = (float) $item->qty;

                $adjusts[$column][$code][$branch] = ($adjusts[$column][$code][$branch] ?? 0) + $qty;
                $adjusts[$column][$code]['TOTAL'] = ($adjusts[$column][$code]['TOTAL'] ?? 0) + $qty;
            }
        }

        // Breaks per mcode per branch -> BYLM / BMTD (qty is already + or -)
        //!BREAK
        $breakSummaries = BreakSummary::with('breakItemized')
            ->where('status', '1')
            ->get();

        foreach ($breakSummaries as $brk) {
            $branch = $brk->branch;
            $period = $periodFor($brk->transaction_date);
            if (!$period) {
                continue;
            }
            $column = $period === 'YLM' ? 'BYLM' : 'BMTD';

            foreach ($brk->breakItemized as $item) {
                $code = trim($item->mcode);
                $qty  = (float) $item->qty;

                $breaks[$column][$code][$branch] = ($breaks[$column][$code][$branch] ?? 0) + $qty;
                $breaks[$column][$code]['TOTAL'] = ($breaks[$column][$code]['TOTAL'] ?? 0) + $qty;
            }
        }
            return compact('moves', 'sales', 'adjusts', 'breaks', 'pobReceived');
        });

        ['moves' => $moves, 'sales' => $sales, 'adjusts' => $adjusts, 'breaks' => $breaks, 'pobReceived' => $pobReceived] = $maps;

        $sortSources = [
            'RYLM' => $moves['RYLM'],
            'RMTD' => $moves['RMTD'],
            'SYLM' => $sales['SYLM'],
            'SMTD' => $sales['SMTD'],
            'AYLM' => $adjusts['AYLM'],
            'AMTD' => $adjusts['AMTD'],
            'BYLM' => $breaks['BYLM'],
            'BMTD' => $breaks['BMTD'],
            'XRYLM' => $pobReceived['XRYLM'] ?? [],
            'XRMTD' => $pobReceived['XRMTD'] ?? [],
        ];

        $bs = $request->input('branch_sort');
        if ($bs) {
            $group  = $bs['group'] ?? null;
            $sub    = $bs['sub'] ?? null;
            $dir    = strtolower($bs['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
            $source = $sortSources[$sub] ?? [];

            $cases = '';
            $bindings = [];
            foreach ($source as $code => $byBranch) {
                if (isset($byBranch[$group])) {
                    $cases .= ' WHEN ? THEN ' . (float) $byBranch[$group];
                    $bindings[] = $code;
                }
            }

            if ($cases !== '') {
                $query->orderByRaw("CASE TRIM(prod_c){$cases} ELSE 0 END {$dir}", $bindings)
                    ->orderBy('id');
            }
        }

        if ($request->boolean('psi_export')) {
            $keyword = trim((string) $request->input('search.value', ''));
            if ($keyword !== '') {
                $query->where(function ($where) use ($keyword) {
                    $where->where('prod_c', 'like', "$keyword%")
                        ->orWhere('prod_cn', 'like', "$keyword%")
                        ->orWhere('prod_n', 'like', "%$keyword%")
                        ->orWhere('prodbrandn', 'like', "$keyword%");
                });
            }

            return $query->get()->map(function ($row) use ($moves, $sales, $adjusts, $breaks, $pobReceived) {
                $code = trim($row->prod_c);
                $row->moves = [
                    'RYLM' => $moves['RYLM'][$code] ?? [],
                    'RMTD' => $moves['RMTD'][$code] ?? [],
                ];
                $row->sales = [
                    'SYLM' => $sales['SYLM'][$code] ?? [],
                    'SMTD' => $sales['SMTD'][$code] ?? [],
                ];
                $row->adjusts = [
                    'AYLM' => $adjusts['AYLM'][$code] ?? [],
                    'AMTD' => $adjusts['AMTD'][$code] ?? [],
                ];
                $row->breaks = [
                    'BYLM' => $breaks['BYLM'][$code] ?? [],
                    'BMTD' => $breaks['BMTD'][$code] ?? [],
                ];
                $row->pob_received = [
                    'XRYLM' => $pobReceived['XRYLM'][$code] ?? [],
                    'XRMTD' => $pobReceived['XRMTD'][$code] ?? [],
                ];

                return (array) $row;
            })->all();
        }

        return DataTables::of($query)
            ->setTotalRecords($total)
            ->addColumn('moves', fn($row) => (object) [
                'RYLM' => (object) ($moves['RYLM'][trim($row->prod_c)] ?? []),
                'RMTD' => (object) ($moves['RMTD'][trim($row->prod_c)] ?? []),
            ])
            ->addColumn('sales', fn($row) => (object) [
                'SYLM' => (object) ($sales['SYLM'][trim($row->prod_c)] ?? []),
                'SMTD' => (object) ($sales['SMTD'][trim($row->prod_c)] ?? []),
            ])
            ->addColumn('adjusts', fn($row) => (object) [
                'AYLM' => (object) ($adjusts['AYLM'][trim($row->prod_c)] ?? []),
                'AMTD' => (object) ($adjusts['AMTD'][trim($row->prod_c)] ?? []),
            ])
            ->addColumn('breaks', fn($row) => (object) [
                'BYLM' => (object) ($breaks['BYLM'][trim($row->prod_c)] ?? []),
                'BMTD' => (object) ($breaks['BMTD'][trim($row->prod_c)] ?? []),
            ])
            ->addColumn('pob_received', fn($row) => (object) [
                'XRYLM' => (object) ($pobReceived['XRYLM'][trim($row->prod_c)] ?? []),
                'XRMTD' => (object) ($pobReceived['XRMTD'][trim($row->prod_c)] ?? []),
            ])
            ->filter(function ($q) use ($request) {
                $kw = trim($request->input('search.value', ''));
                if ($kw !== '') {
                    $q->where(function ($w) use ($kw) {
                        $w->where('prod_c', 'like', "$kw%")
                            ->orWhere('prod_cn', 'like', "$kw%")
                            ->orWhere('prod_n', 'like', "%$kw%")
                            ->orWhere('prodbrandn', 'like', "$kw%");
                    });
                }
            }, true)
            ->rawColumns(['moves', 'sales', 'adjusts', 'breaks', 'pob_received'])
            ->make(true);
    }

    public function export(Request $request)
    {
        // The workbook is wide and can take longer than PHP's default request limit.
        set_time_limit(0);
        // Reuse the report data builder, requesting all matching records in one
        // server-side operation instead of transferring a huge JSON response to the browser.
        $request->merge([
            'draw' => 1,
            'start' => 0,
            'length' => 1000000,
            'search' => ['value' => trim((string) $request->query('search', '')), 'regex' => false],
            'columns' => [],
            'order' => [],
            'psi_export' => true,
        ]);

        $response = $this->data($request);
        $report = $response;
        $branches = Branches::where('status', 'Open')->orderBy('psi_vieworder', 'ASC')->get();
        $groups = collect(['TOTAL'])->merge($branches->pluck('branch_name'))->values();
        $subCols = ['BOY', 'XRYLM', 'XRMTD', 'NRYLM', 'NRMTD', 'RYLM', 'RMTD', 'BYLM', 'BMTD', 'AYLM', 'AMTD', 'NSYLM', 'NSMTD', 'SYLM', 'SMTD', 'TAR', 'BOH', 'PC', 'TS', 'PO'];
        $headers = array_merge(
            ['CODE', 'NEWCODE', 'BRAND', 'MODEL NAME', 'FREE', 'RP', 'SRP', 'LC', 'WA', 'AP', 'PLFOB', 'PLFOBVAT', 'DP', 'PS', 'PO', 'LV', 'WH', 'PLY', 'SLY', 'BOH_LY', 'VAR', 'AFF_LY'],
            $groups->flatMap(fn ($group) => array_map(fn ($sub) => "{$group} {$sub}", $subCols))->all(),
            ['PROD_D', 'BUNDLE', 'PURCH_FREE', 'SKU1', 'Q1', 'SKU2', 'Q2', 'SKU3', 'Q3', 'SKU4', 'Q4', 'SKU5', 'Q5', 'SKU6', 'Q6', 'OBF OUT', 'OBF IN', 'Borrow', 'Gift', 'Asset', 'V_ITEM_D', 'VENDOR', 'AveSE', 'AveCH', 'PC1', 'PC2', 'NEW', 'WA', 'WB', 'WC']
        );

        $columnName = static function (int $column): string {
            $name = '';
            while ($column > 0) {
                $remainder = ($column - 1) % 26;
                $name = chr(65 + $remainder) . $name;
                $column = intdiv($column - 1, 26);
            }
            return $name;
        };
        $columnNames = [];
        for ($column = 1; $column <= count($headers); $column++) {
            $columnNames[$column] = $columnName($column);
        }
        $xmlPath = tempnam(storage_path('app'), 'psi-sheet-');
        $xlsxPath = tempnam(storage_path('app'), 'psi-xlsx-');
        $xml = new \XMLWriter();
        $xml->openUri($xmlPath);
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNS(null, 'worksheet', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $xml->startElement('sheetViews');
        $xml->startElement('sheetView');
        $xml->writeAttribute('workbookViewId', '0');
        $xml->startElement('pane');
        $xml->writeAttribute('xSplit', '4');
        $xml->writeAttribute('ySplit', '7');
        $xml->writeAttribute('topLeftCell', 'E8');
        $xml->writeAttribute('activePane', 'bottomRight');
        $xml->writeAttribute('state', 'frozen');
        $xml->endElement();
        $xml->startElement('selection');
        $xml->writeAttribute('pane', 'bottomRight');
        $xml->writeAttribute('activeCell', 'E8');
        $xml->writeAttribute('sqref', 'E8');
        $xml->endElement();
        $xml->endElement();
        $xml->endElement();
        $xml->startElement('cols');
        foreach ([1 => 16, 2 => 23, 3 => 12, 4 => 28] as $column => $width) {
            $xml->startElement('col');
            $xml->writeAttribute('min', (string) $column);
            $xml->writeAttribute('max', (string) $column);
            $xml->writeAttribute('width', (string) $width);
            $xml->writeAttribute('customWidth', '1');
            $xml->endElement();
        }
        $xml->startElement('col');
        $xml->writeAttribute('min', '5');
        $xml->writeAttribute('max', (string) count($headers));
        $xml->writeAttribute('width', '10');
        $xml->writeAttribute('customWidth', '1');
        $xml->endElement();
        $xml->endElement();
        $xml->startElement('sheetData');

        $writeRow = static function (int $rowNumber, array $values, ?callable $forceText = null) use ($xml, $columnNames): void {
            $cells = [];
            foreach ($values as $index => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $column = $index + 1;
                $cellRef = $columnNames[$column] . $rowNumber;
                $isText = ($forceText ? $forceText($column) : false)
                    && !(is_numeric($value) && (float) $value === 0.0);
                $numeric = !$isText && is_numeric($value);
                $style = $rowNumber === 1 ? 3 : ($rowNumber === 6 ? 1 : (($rowNumber === 3 || $rowNumber === 4) ? 2 : (($rowNumber >= 7 && $column >= 6 && $column <= 13) ? 4 : ($numeric ? 5 : 0))));
                if ($numeric) {
                    $styleAttribute = $style > 0 ? ' s="' . $style . '"' : '';
                    $cells[] = '<c r="' . $cellRef . '"' . $styleAttribute . '><v>' . (0 + $value) . '</v></c>';
                } else {
                    $styleAttribute = $style > 0 ? ' s="' . $style . '"' : '';
                    $text = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $cells[] = '<c r="' . $cellRef . '"' . $styleAttribute . ' t="inlineStr"><is><t xml:space="preserve">' . $text . '</t></is></c>';
                }
            }
            $xml->writeRaw('<row r="' . $rowNumber . '">' . implode('', $cells) . '</row>');
        };

        $writeRow(1, ['PSI REPORT']);
        $writeRow(2, ['Generated ' . now('Asia/Manila')->format('Y-m-d H:i')]);
        $groupHeader = array_fill(0, count($headers), '');
        $subHeader = array_fill(0, count($headers), '');
        $merges = [];
        foreach ($groups as $groupIndex => $group) {
            $start = 23 + ($groupIndex * count($subCols));
            $end = $start + count($subCols) - 1;
            $groupHeader[$start - 1] = $group;
            $merges[] = $columnName($start) . '3:' . $columnName($end) . '3';
            foreach ($subCols as $index => $sub) {
                $subHeader[$start + $index - 1] = $sub;
            }
        }
        $writeRow(3, $groupHeader);
        $writeRow(4, $subHeader);
        $writeRow(5, []);
        $writeRow(6, $headers);
        $extraStart = 23 + (count($groups) * count($subCols));
        $textColumns = [1, 2, 3, 4, 5, 15, 17];
        foreach ([0, 1, 2, 3, 5, 7, 9, 11, 13, 20, 21, 24, 25] as $offset) {
            $textColumns[] = $extraStart + $offset;
        }
        $textColumnLookup = array_fill_keys($textColumns, true);
        $forceText = static fn (int $column): bool => isset($textColumnLookup[$column]);
        $rowNumber = 7;
        foreach ($report as $row) {
            $values = [$row['prod_c'], $row['prod_cn'], $row['prodbrandn'], $row['prod_n'], $row['free'],
                $row['pc_rp'], $row['pc_pa'], $row['pc_lc'], $row['pc_wa'], $row['pc_pd'], $row['pc_fc'],
                $row['nwf'], $row['pc_pd'], $row['sprd'], $row['billptmp_status'], $row['pi_imp_lv'],
                $row['act'], $row['ly_purc'], $row['sly_q'], $row['pi_byear'], $row['pi_yqa'], $row['pi_uq']];
            foreach ($groups as $group) {
                foreach ($subCols as $sub) {
                    $source = match (true) {
                        in_array($sub, ['RYLM', 'RMTD'], true) => $row['moves'][$sub] ?? [],
                        in_array($sub, ['XRYLM', 'XRMTD'], true) => $row['pob_received'][$sub] ?? [],
                        in_array($sub, ['SYLM', 'SMTD'], true) => $row['sales'][$sub] ?? [],
                        in_array($sub, ['AYLM', 'AMTD'], true) => $row['adjusts'][$sub] ?? [],
                        in_array($sub, ['BYLM', 'BMTD'], true) => $row['breaks'][$sub] ?? [],
                        default => [],
                    };
                    $values[] = $source[$group] ?? '';
                }
            }
            array_push($values, $row['prod_d'], $row['bundled'], $row['free'], $row['sku1'], $row['sku1q'],
                $row['sku2'], $row['sku2q'], $row['sku3'], $row['sku3q'], $row['sku4'], $row['sku4q'],
                $row['sku5'], $row['sku5q'], $row['sku6'], $row['sku6q'], '', '', '', '', '',
                $row['v_item_d'], $row['p_vendorc'], '', '', $row['prn_ctrl'], $row['prn_ctrla'], '',
                $row['pc_wa'], $row['pc_wb'], $row['pc_wc']);
            foreach ($values as &$value) {
                if ($value === null || $value === '') {
                    $value = 0;
                }
            }
            unset($value);
            $writeRow($rowNumber, $values, $forceText);
            $rowNumber++;
        }
        $xml->endElement();
        $xml->startElement('autoFilter');
        $xml->writeAttribute('ref', 'A6:' . $columnName(count($headers)) . max(6, $rowNumber - 1));
        $xml->endElement();
        if ($merges) {
            $xml->startElement('mergeCells');
            $xml->writeAttribute('count', (string) count($merges));
            foreach ($merges as $range) {
                $xml->startElement('mergeCell');
                $xml->writeAttribute('ref', $range);
                $xml->endElement();
            }
            $xml->endElement();
        }
        $xml->endElement();
        $xml->endDocument();
        $xml->flush();

        $lastColumn = $columnName(count($headers));
        $zip = new \ZipArchive();
        $zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="PSI Report" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="10"/><name val="Calibri"/></font><font><b/><color rgb="FF17365D"/><sz val="10"/><name val="Calibri"/></font></fonts><fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF4472C4"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFD9EAF7"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left style="thin"><color rgb="FFA6A6A6"/></left><right style="thin"><color rgb="FFA6A6A6"/></right><top style="thin"><color rgb="FFA6A6A6"/></top><bottom style="thin"><color rgb="FFA6A6A6"/></bottom><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="6"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf><xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0"/><xf numFmtId="4" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf></cellXfs></styleSheet>');
        $zip->addFile($xmlPath, 'xl/worksheets/sheet1.xml');
        $zip->setCompressionName('xl/worksheets/sheet1.xml', \ZipArchive::CM_DEFLATE, 1);
        $zip->close();
        @unlink($xmlPath);

        return response()->streamDownload(function () use ($xlsxPath) {
            readfile($xlsxPath);
            @unlink($xlsxPath);
        }, 'PSI_Report.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }


    public function test(Request $request)
    {
        // $data = TransferStockSummary::with([
        //     'TsItemized.TsSerialized'
        // ])->get();

        // $data =  $dscItemized = DSCRRItemized::with('dscBranchName')->where('status', '1')->get()->toArray();

        // $data = AdjustSummary::with('adjustItemized')->get()->toArray();

        $data = BreakSummary::with([
            'breakItemized.breakSerialized'
        ])->get()->toArray();

        dd($data);
        // return json_encode($test);
    }
}

