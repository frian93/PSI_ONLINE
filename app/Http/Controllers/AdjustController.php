<?php

namespace App\Http\Controllers;

use App\Models\AdjustItemized;
use App\Models\AdjustSerialized;
use App\Models\AdjustSummary;
use App\Models\Branches;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AdjustController extends Controller
{
    //
    public function show_adjust_page()
    {
        $branches = Branches::select('branch_name', 'branch_desc')->where('status', 'Open')->get();
        $approver = User::where('status', '1')->get();
        // return view('adjust', [
        //     'branches' => $branches,
        // ]);

        return view('adjust', compact('branches', 'approver'));
    }

    public function get_next_doc_id()
    {
        $last = AdjustSummary::latest('doc_id')->first();

        if (!$last) {
            $doc_id = "00001";
        } else {
            $doc_id = str_pad($last->doc_id + 1, 5, '0', STR_PAD_LEFT);
        }

        return response()->json(['doc_id' => $doc_id]);
    }

    // public function save_adjust_data(Request $request)
    // {
    //     dd($request->all());
    //     return;
    //     $adjust_itemized = collect($request->adjust_itemized)->map(function ($item) use ($request) {
    //         return [
    //             'doc_id'      => $request->adjust_summary['doc_id'],
    //             'mcode'       => $item['mcode'],
    //             'model_name'  => $item['model_name'] ?? null,
    //             'free_guide'  => $item['free_guide'] ?? null,
    //             'qty'         => $item['qty'],
    //             'srp'         => str_replace(',', '', $item['srp']),
    //             'created_at'  => now(),
    //             'updated_at'  => now(),
    //         ];
    //     })->toArray();
    //     AdjustItemized::insert($adjust_itemized);

    //     $adjust_serialized = collect($request->adjust_serialized)->map(function ($item) use ($request) {
    //         return [
    //             'doc_id'      => $request->adjust_summary['doc_id'],
    //             'mcode'       => $item['mcode'],
    //             'serial_no'   => $item['serial_number'],
    //             'created_at'  => now(),
    //             'updated_at'  => now(),
    //         ];
    //     })->toArray();
    //     AdjustSerialized::insert($adjust_serialized);

    //     AdjustSummary::create([
    //         'adjust_id' => $request->adjust_summary->id,
    //         'doc_id' => $request->adjust_summary['doc_id'],
    //         'doc_ref' => $request->adjust_summary['doc_ref'],
    //         'transaction_date' => $request->adjust_summary['date'],
    //         'branch' => $request->adjust_summary['branch'],
    //         'remarks' => $request->adjust_summary['remarks'],
    //         'adjust_status' => 'Pending',
    //         'prepared_by' => $request->adjust_summary['prepared_by'],
    //         'approved_by' => $request->adjust_summary['approved_by'],
    //         'released_by' => $request->adjust_summary['approved_by'],
    //     ]);
    // }

    public function save_adjust_data(Request $request)
    {
        $request->validate([
            'adjust_summary'         => 'required|array',
            'adjust_summary.doc_id'  => 'required',
            'adjust_summary.date'    => 'required',
            'adjust_summary.branch'  => 'required',
            'adjust_itemized'        => 'required|array|min:1',
        ]);

        $summary = $request->adjust_summary;

        // dd($summary);
        // return;

        DB::beginTransaction();

        try {
            // 1. Summary
            $adjust = AdjustSummary::create([
                'doc_id'           => $summary['doc_id'],
                'doc_ref'          => $summary['doc_ref'] ?? null,
                'transaction_date' => $summary['date'],
                'branch'           => $summary['branch'],
                'remarks'          => $summary['remarks'] ?? null,
                'adjust_status'    => 'Pending',
                'prepared_by'      => $summary['prepared_by_id'] ?? null,
                'approved_by'      => $summary['approved_by'] ?? null,
                'released_by'      => $summary['released_by'] ?? $summary['approved_by'] ?? null,
            ]);

            $adjust_id = $adjust->id; // generated primary key

            // dd($adjust_id);
            // return;

            // 2. Itemized
            $adjust_itemized = collect($request->adjust_itemized)->map(function ($item) use ($summary, $adjust_id) {
                return [
                    'adjust_id'  => $adjust_id,          // remove if this table has no adjust_id column
                    'doc_id'     => $summary['doc_id'],
                    'mcode'      => $item['mcode'],
                    'model_name' => $item['model_name'] ?? null,
                    'free_guide' => $item['free_guide'] ?? null,
                    'qty'        => $item['qty'],
                    'srp'        => str_replace(',', '', $item['srp'] ?? 0),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray();

            AdjustItemized::insert($adjust_itemized);

            // 3. Serialized
            $adjust_serialized = collect($request->adjust_serialized ?? [])
                ->filter(fn($item) => !empty($item['serial_number']))
                ->map(function ($item) use ($summary, $adjust_id) {
                    return [
                        'adjust_id'  => $adjust_id,      // remove if this table has no adjust_id column
                        'doc_id'     => $summary['doc_id'],
                        'mcode'      => $item['mcode'],
                        'serial_no'  => $item['serial_number'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->values()->toArray();

            if (!empty($adjust_serialized)) {
                AdjustSerialized::insert($adjust_serialized);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Adjustment successfully saved!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show_adjust_monitoring()
    {
        return view('adjust_monitoring');
    }

    public function display_adjust_data()
    {
        $data = AdjustSummary::orderBy('id', 'desc')->get();
        return DataTables::of($data)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('transaction_date', function ($row) {
                return $row->transaction_date;
            })
            ->addColumn('doc_no', function ($row) {
                return str_pad($row->doc_id, 5, '0', STR_PAD_LEFT);
            })
            ->addColumn('branch', function ($row) {
                return $row->branch;
            })
            ->addColumn('doc_ref', function ($row) {
                return $row->doc_ref;
            })
            ->addColumn('remarks', function ($row) {
                return $row->remarks;
            })
            ->addColumn('remarks', function ($row) {
                return $row->remarks;
            })
            ->addColumn('status', function ($row) {
                $status =  $row->adjust_status;
                $styles = [
                    'Pending'  => 'custom-badge badge-warning',
                    'Approved'      => 'custom-badge badge-success',
                ];
                $class = $styles[$status] ?? 'bg-light text-dark';

                return '<span class="badge rounded-pill px-3 py-2 ' . $class . '">' . e($status) . '</span>';
            })
            ->addColumn('prepared_by', function ($row) {
                return $row->prepared_by;
            })
            ->addColumn('approved_by', function ($row) {
                return $row->approved_by;
            })
            ->addColumn('released_by', function ($row) {
                return $row->released_by;
            })
            ->addColumn('action', function ($row) {
                return '<center>
                            <button type="button" class="btn btn-dark btn_itemized btn-sm table_btn me-1 view_details_btn"
                                data-id="' . $row->id . '"
                                data-doc_id="' . $row->doc_id . '">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-dark btn_update btn-sm table_btn approve_btn"
                                data-id="' . $row->id . '"
                                data-toggle="tooltip"
                                data-placement="top"
                                title="Approved ?">
                                <i class="bi bi-check"></i>
                            </button>   
                        </center>';
            })
            ->rawColumns(['action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function approved_adjust(Request $request)
    {
        $id = $request->id;

        AdjustSummary::where('id', $id)->update([
            'adjust_status' => "Approved",
            'approved_by' => Auth::user()->name
        ]);
    }

    public function display_adjust_items(int $doc_id)
    {
        $adjust_itemized = AdjustItemized::where('doc_id', $doc_id)->get();
        return DataTables::of($adjust_itemized)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('model_name', function ($row) {
                return $row->model_name;
            })
            ->addColumn('free_guide', function ($row) {
                return $row->free_guide;
            })
            ->addColumn('qty', function ($row) {
                return $row->qty;
            })
            ->addColumn('srp', function ($row) {
                return '<span>₱ ' . number_format($row->srp, 2) . '</span>';
            })
            ->rawColumns(['srp'])
            ->addIndexColumn()
            ->make(true);
    }

    public function display_adjust_serials(int $doc_id)
    {
        $adjust_serialized = AdjustSerialized::where('doc_id', $doc_id)->get();
        return DataTables::of($adjust_serialized)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('serial_no', function ($row) {
                return $row->serial_no;
            })
            ->make(true);
    }
}
