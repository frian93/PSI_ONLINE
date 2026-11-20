<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use App\Models\BreakItemized;
use App\Models\BreakSerialized;
use App\Models\BreakSummary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BreakController extends Controller
{
    //
    public function show_break_page()
    {
        $branches = Branches::select('branch_name', 'branch_desc')->where('status', 'Open')->get();
        $approver = User::where('status', '1')->get();
        // return view('breaks', [
        //     'branches' => $branches,
        // ]);
        return view('breaks', compact(['branches', 'approver']));
    }

    public function get_brk_next_doc_id()
    {
        $last = BreakSummary::latest('doc_id')->first();

        if (!$last) {
            $doc_id = "00001";
        } else {
            $doc_id = str_pad($last->doc_id + 1, 5, '0', STR_PAD_LEFT);
        }

        return response()->json(['doc_id' => $doc_id]);
    }

    // public function save_break_data(Request $request)
    // {
    //     $break_itemized = collect($request->break_itemized)->map(function ($item) use ($request) {
    //         return [
    //             'doc_id'      => $request->break_summary['doc_id'],
    //             'mcode'       => $item['mcode'],
    //             'model_name'  => $item['model_name'] ?? null,
    //             'free_guide'  => $item['free_guide'] ?? null,
    //             'qty'         => $item['qty'],
    //             'srp'         => str_replace(',', '', $item['srp']),
    //             'created_at'  => now(),
    //             'updated_at'  => now(),
    //         ];
    //     })->toArray();
    //     BreakItemized::insert($break_itemized);

    //     $break_serialized = collect($request->break_serialized)->map(function ($item) use ($request) {
    //         return [
    //             'doc_id'      => $request->break_summary['doc_id'],
    //             'mcode'       => $item['mcode'],
    //             'serial_no'   => $item['serial_number'],
    //             'created_at'  => now(),
    //             'updated_at'  => now(),
    //         ];
    //     })->toArray();
    //     BreakSerialized::insert($break_serialized);

    //     BreakSummary::create([
    //         'doc_id' => $request->break_summary['doc_id'],
    //         'doc_ref' => $request->break_summary['doc_ref'],
    //         'transaction_date' => $request->break_summary['date'],
    //         'branch' => $request->break_summary['branch'],
    //         'remarks' => $request->break_summary['remarks'],
    //         'break_status' => 'Pending',
    //         'prepared_by' => $request->break_summary['prepared_by'],
    //         'approved_by' => $request->break_summary['approved_by'],
    //         'released_by' => $request->break_summary['approved_by'],
    //     ]);
    // }

    public function save_break_data(Request $request)
    {
        $request->validate([
            'break_summary'         => 'required|array',
            'break_summary.doc_id'  => 'required',
            'break_summary.date'    => 'required',
            'break_summary.branch'  => 'required',
            'break_itemized'        => 'required|array|min:1',
        ]);

        $summary = $request->break_summary;

        DB::beginTransaction();

        try {
            // 1. Summary
            $break = BreakSummary::create([
                'doc_id'           => $summary['doc_id'],
                'doc_ref'          => $summary['doc_ref'] ?? null,
                'transaction_date' => $summary['date'],
                'branch'           => $summary['branch'],
                'remarks'          => $summary['remarks'] ?? null,
                'break_status'     => 'Pending',
                'prepared_by'      => $summary['prepared_by'] ?? null,
                'approved_by'      => $summary['approved_by'] ?? null,
                'released_by'      => $summary['released_by'] ?? $summary['approved_by'] ?? null,
            ]);

            $break_id = $break->id; // summary primary key

            // 2. Itemized
            $break_itemized = collect($request->break_itemized)->map(function ($item) use ($summary, $break_id) {
                return [
                    'break_id'   => $break_id,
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

            BreakItemized::insert($break_itemized);

            // 3. Serialized
            $break_serialized = collect($request->break_serialized ?? [])
                ->filter(fn($item) => !empty($item['serial_number']))
                ->map(function ($item) use ($summary, $break_id) {
                    return [
                        'break_id'   => $break_id,
                        'doc_id'     => $summary['doc_id'],
                        'mcode'      => $item['mcode'],
                        'serial_no'  => $item['serial_number'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->values()->toArray();

            if (!empty($break_serialized)) {
                BreakSerialized::insert($break_serialized);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Break successfully saved!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show_break_monitoring()
    {
        return view('break_monitoring');
    }

    public function display_break_data()
    {
        $data = breakSummary::orderBy('id', 'desc')->get();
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
                $status =  $row->break_status;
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

    public function approved_break(Request $request)
    {
        $id = $request->id;

        breakSummary::where('id', $id)->update([
            'break_status' => "Approved",
            'approved_by' => Auth::user()->name
        ]);
    }

    public function display_break_items(int $doc_id)
    {
        $break_itemized = breakItemized::where('doc_id', $doc_id)->get();
        return DataTables::of($break_itemized)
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

    public function display_break_serials(int $doc_id)
    {
        $break_serialized = breakSerialized::where('doc_id', $doc_id)->get();
        return DataTables::of($break_serialized)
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
