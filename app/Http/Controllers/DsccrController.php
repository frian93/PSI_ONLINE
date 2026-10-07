<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use App\Models\Dlist;
use App\Models\DSCRRItemized;
use App\Models\DSCRRSummary;
use App\Models\DSCRRTransaction;
use App\Models\PriceList;
use App\Models\UploadedBranch1;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Yajra\DataTables\Facades\DataTables;


class DsccrController extends Controller
{
    //
    public function dsccPage()
    {
        $branches = Branches::where('status', 'Open')->pluck('branch_name', 'branch_code');
        $codeModelMap = PriceList::whereNotNull('code')
            ->get(['code', 'prod_n', 'srp', 'final_auth'])
            ->mapWithKeys(fn($row) => [
                strtoupper(trim(preg_replace('/\s+/', ' ', $row->code))) => [
                    'model_name' => $row->prod_n,
                    'srp'        => $row->srp,
                    'auth'       => $row->final_auth,
                    'final'      => $row->final_auth,
                ],
            ]);

        return view('dscrr', compact(['branches', 'codeModelMap']));
    }

    public function dscrrMonitoringPage()
    {
        $branches = Branches::where('status', 'Open')->pluck('branch_name');
        $codeModelMap = Dlist::whereNotNull('code')
            ->get(['code', 'model_name'])
            ->mapWithKeys(fn($row) => [
                strtoupper(trim(preg_replace('/\s+/', ' ', $row->code))) => $row->model_name,
            ]);

        return view('dscrr_monitoring', compact(['branches', 'codeModelMap']));
    }
    //



    // public function dscrrMonitoring1()
    // {
    //     $startYear = 1998;
    //     $endYear   = now()->year;

    //     // Selected year from the dropdown, default to current year
    //     $year = (int) request('year', $endYear);

    //     // Clamp to a sane range so someone can't pass year=1
    //     if ($year < $startYear || $year > $endYear) {
    //         $year = $endYear;
    //     }

    //     $branchCodes = Branches::where('status', 'Open')->pluck('branch_name');

    //     $rangeStart = Carbon::create($year, 1, 1)->startOfDay();
    //     $rangeEnd   = Carbon::create($year, 12, 31)->endOfDay();

    //     // $uploads = DSCRRSummary::whereBetween('transaction_date', [$rangeStart, $rangeEnd])
    //     //     ->whereIn('branch', $branchCodes)
    //     //     ->get(['transaction_date', 'branch'])
    //     //     ->groupBy(fn($row) => $row->transaction_date->format('Y-m-d'));

    //     $uploads = DSCRRTransaction::whereBetween('transaction_date', [$rangeStart, $rangeEnd])
    //         ->whereIn('column_AY', $branchCodes)
    //         ->get(['transaction_date', 'column_AY'])
    //         ->groupBy(fn($row) => $row->transaction_date->format('Y-m-d'));

    //     $period = CarbonPeriod::create($rangeStart, $rangeEnd);

    //     $dates = collect($period)->map(function ($date) use ($uploads, $branchCodes) {
    //         $dateStr = $date->format('Y-m-d');
    //         $row = ['date' => $dateStr];

    //         $branchesUploadedThisDate = $uploads->get($dateStr, collect())
    //             ->pluck('column_AY')
    //             ->unique();

    //         foreach ($branchCodes as $branchCode) {
    //             $row[$branchCode] = $branchesUploadedThisDate->contains($branchCode) ? 'Y' : '';
    //         }

    //         return $row;
    //     });

    //     return DataTables::of($dates)
    //         ->editColumn('date', function ($row) {
    //             return $row['date'];
    //         })
    //         ->rawColumns($branchCodes->toArray())
    //         ->make(true);
    // }


    public function dscrrMonitoring()
    {
        $startYear = 1998;
        $endYear = now()->year;

        $year = (int) request('year', $endYear);

        if ($year < $startYear || $year > $endYear) {
            $year = $endYear;
        }

        /*
    |--------------------------------------------------------------------------
    | 1. GET OPEN BRANCHES
    |--------------------------------------------------------------------------
    */

        $branchCodes = Branches::where('status', 'Open')
            ->pluck('branch_name')
            ->map(function ($branch) {
                return strtoupper(trim($branch));
            })
            ->filter()
            ->values()
            ->toArray();


        /*
    |--------------------------------------------------------------------------
    | 2. DATE RANGE
    |--------------------------------------------------------------------------
    */

        $rangeStart = Carbon::create($year, 1, 1)->startOfDay();
        $rangeEnd = Carbon::create($year, 12, 31)->endOfDay();


        /*
    |--------------------------------------------------------------------------
    | 3. GET UPLOADED BRANCHES
    |--------------------------------------------------------------------------
    */

        $uploads = UploadedBranch1::whereBetween(
            'transaction_date',
            [$rangeStart, $rangeEnd]
        )
            ->where('status', '1')
            ->get([
                'transaction_date',
                'branch'
            ]);


        /*
    |--------------------------------------------------------------------------
    | 4. CREATE LOOKUP
    |--------------------------------------------------------------------------
    |
    | Example:
    |
    | 2026-01-23|HG2 => true
    | 2026-01-22|HG2 => true
    |
    */

        $uploadedLookup = [];

        foreach ($uploads as $upload) {

            if (empty($upload->transaction_date)) {
                continue;
            }

            $date = Carbon::parse($upload->transaction_date)
                ->format('Y-m-d');

            $branch = strtoupper(trim($upload->branch ?? ''));

            if ($branch === '') {
                continue;
            }

            $uploadedLookup[$date . '|' . $branch] = true;
        }


        /*
    |--------------------------------------------------------------------------
    | 5. CREATE ALL DATES
    |--------------------------------------------------------------------------
    */

        $rows = [];

        for (
            $date = $rangeStart->copy();
            $date->lte($rangeEnd);
            $date->addDay()
        ) {

            $dateStr = $date->format('Y-m-d');

            // Create a normal PHP array
            $row = [];

            // Date
            $row['date'] = $dateStr;

            /*
        |--------------------------------------------------------------------------
        | Add every branch
        |--------------------------------------------------------------------------
        */

            foreach ($branchCodes as $branch) {

                $key = $dateStr . '|' . $branch;

                if (isset($uploadedLookup[$key])) {
                    $row[$branch] = '<i class="bi bi-check-square-fill"></i>';
                } else {
                    $row[$branch] = '';
                }
            }

            // Add row to normal PHP array
            $rows[] = $row;
        }


        /*
    |--------------------------------------------------------------------------
    | 6. RETURN DATATABLE
    |--------------------------------------------------------------------------
    */

        return DataTables::of(collect($rows))
            ->rawColumns($branchCodes)
            ->make(true);
    }
}
