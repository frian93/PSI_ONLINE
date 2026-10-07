<?php

namespace App\Http\Controllers;

use App\Models\RS_Itemized;
use App\Models\RS_Serialized;
use App\Models\RS_Summary;
use Illuminate\Http\Request;
use Mpdf\Tag\Summary;
use Yajra\DataTables\Facades\DataTables;

class ReleasingController extends Controller
{

    public function show_releasing_form_page()
    {
        $rs_no = RS_Summary::select('rs_no')
            ->orderBy('rs_no', 'desc')
            ->get();

        return view('releasing.releasing_form', [
            'rs_no' => $rs_no,
        ]);
    }

    public function get_rs_data_for_releasing(Request $request)
    {
        $rs_no = $request->rs_no;
        $rs_summary = RS_Summary::where('rs_no', $rs_no)->first();
        $rs_itemized = RS_Itemized::where('rs_no', $rs_no)->get();

        $rs_itemized->each(function ($item) use ($rs_no) {

            $item->serialized_count = RS_Serialized::where('rs_no', $rs_no)
                ->where('mcode', $item->mcode)
                ->whereNotNull('serial_number')
                ->where('serial_number', '!=', '')
                ->count();
        });



        return response()->json([
            'rs_data' => $rs_summary,
            'rs_itemized' => $rs_itemized
        ]);
    }

    public function get_serialized_items(Request $request, int $rs_no)
    {
        $unselected_items = $request->input('unselected_items', []);

        if (empty($unselected_items)) {

            $rs_serialized =
                RS_Serialized::where('rs_no', $rs_no)->get();
        } else {

            $rs_serialized =
                RS_Serialized::where('rs_no', $rs_no)
                ->whereNotIn('id', $unselected_items)
                ->get();
        }

        return DataTables::of($rs_serialized)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('serial_number', function ($row) {
                return $row->serial_number;
            })
            ->addColumn('check', function ($row) {
                return '<input type="checkbox"
                class="form-check-input select-checkbox"
                data-id="' . $row->id . '"
                value="' . $row->id . '">';
            })
            ->rawColumns(['check'])
            ->make(true);
    }

    // public function get_serialized_items(Request $request, int $rs_no)
    // {
    //     $unselected_items = $request->input('unselected_items', []);

    //     if (empty($unselected_items)) {
    //         $rs_serialized = RS_Serialized::where('rs_no', $rs_no)->get();
    //     } 
    //     else {
    //         $rs_serialized = RS_Serialized::where('rs_no', $rs_no)
    //             ->whereNotIn('id', $unselected_items)
    //             ->get();
    //     }

    //     return DataTables::of($rs_serialized)
    //         ->addColumn('id', function ($row) {
    //             return $row->id;
    //         })
    //         ->addColumn('mcode', function ($row) {
    //             return $row->mcode;
    //         })
    //         ->addColumn('serial_number', function ($row) {
    //             return $row->serial_number;
    //         })
    //         ->addColumn('check', function ($row) {
    //             return '<input type="checkbox" class="form-check-input select-checkbox" data-id="' . $row->id . '" value="' . $row->id . '">';
    //         })
    //         ->rawColumns(['check'])
    //         ->addIndexColumn()
    //         ->make(true);
    // }
}
