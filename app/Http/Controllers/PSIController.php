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

        $moves   = ['RYLM' => [], 'RMTD' => []];
        $sales   = ['SYLM' => [], 'SMTD' => []];
        $adjusts = ['AYLM' => [], 'AMTD' => []];
        $breaks  = ['BYLM' => [], 'BMTD' => []];
        $pobReceived = [];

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
            $sales[$column][$code][$branch] = ($sales[$column][$code][$branch] ?? 0) - $qty;
            $sales[$column][$code]['TOTAL'] = ($sales[$column][$code]['TOTAL'] ?? 0) - $qty;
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
        // dd($breakSummaries);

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
