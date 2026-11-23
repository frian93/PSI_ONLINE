<?php

namespace App\Http\Controllers;

use App\Models\AdjustSummary;
use App\Models\Branches;
use App\Models\BreakItemized;
use App\Models\BreakSummary;
use App\Models\DSCRRItemized;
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

        $moves   = [];
        $sales   = [];
        $adjusts = [];
        $breaks  = [];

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

                $moves[$code][$ts->ship_to]   = ($moves[$code][$ts->ship_to]   ?? 0) + $received_qty;
                $moves[$code][$ts->ship_from] = ($moves[$code][$ts->ship_from] ?? 0) - $qty;

                // TOTAL = sum of all branches = received in minus sent out
                $moves[$code]['TOTAL'] = ($moves[$code]['TOTAL'] ?? 0) + $received_qty - $qty;
            }
        }

        // Sales (DSC) per mcode per branch -> SYLM / SMTD
        //!DSC
        $dscItemized = DSCRRItemized::with('dscBranchName')->where('status', '1')->get();
        foreach ($dscItemized as $dsc) {
            $code   = trim($dsc->mcode);
            $branch = $dsc->dscBranchName->branch_name ?? null;
            $qty    = (float) $dsc->qty;

            if (!$code || !$branch) {
                continue;
            }

            $sales[$code][$branch] = ($sales[$code][$branch] ?? 0) - $qty;
            $sales[$code]['TOTAL'] = ($sales[$code]['TOTAL'] ?? 0) - $qty;
        }

        // Adjustments per mcode per branch -> AYLM / AMTD (qty is already + or -)
        //!ADJUST
        $adjustSummaries = AdjustSummary::with('adjustItemized')
            ->where('status', '1')
            ->get();

        foreach ($adjustSummaries as $adj) {
            $branch = $adj->branch;

            foreach ($adj->adjustItemized as $item) {
                if ($item->status != '1') {
                    continue;
                }
                $code = trim($item->mcode);
                $qty  = (float) $item->qty;

                $adjusts[$code][$branch] = ($adjusts[$code][$branch] ?? 0) + $qty;
                $adjusts[$code]['TOTAL'] = ($adjusts[$code]['TOTAL'] ?? 0) + $qty;
            }
        }

        // Breaks per mcode per branch -> BYLM / BMTD (qty is already + or -)
        //!BREAK
        $breakSummaries = BreakSummary::with('breakItemized')
            ->where('status', '1')
            ->get();

        foreach ($breakSummaries as $brk) {
            $branch = $brk->branch;

            foreach ($brk->breakItemized as $item) {
                $code = trim($item->mcode);
                $qty  = (float) $item->qty;

                $breaks[$code][$branch] = ($breaks[$code][$branch] ?? 0) + $qty;
                $breaks[$code]['TOTAL'] = ($breaks[$code]['TOTAL'] ?? 0) + $qty;
            }
        }
        // dd($breakSummaries);

        $sortSources = [
            'RYLM' => $moves,
            'RMTD' => $moves,
            'SYLM' => $sales,
            'SMTD' => $sales,
            'AYLM' => $adjusts,
            'AMTD' => $adjusts,
            'BYLM' => $breaks,
            'BMTD' => $breaks,
            // 'BOY' => $boy,  'XRYLM' => $xr,  ... add new ones here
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
            ->addColumn('moves',   fn($row) => (object) ($moves[trim($row->prod_c)] ?? []))
            ->addColumn('sales',   fn($row) => (object) ($sales[trim($row->prod_c)] ?? []))
            ->addColumn('adjusts', fn($row) => (object) ($adjusts[trim($row->prod_c)] ?? []))
            ->addColumn('breaks',  fn($row) => (object) ($breaks[trim($row->prod_c)] ?? []))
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
            ->rawColumns(['moves', 'sales', 'adjusts', 'breaks'])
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
