<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RS_Itemized;
use App\Models\RS_Serialized;
use App\Models\RS_Summary;
use Illuminate\Http\Request;
use Mpdf\Tag\Summary;
use Yajra\DataTables\Facades\DataTables;

class PickingController extends Controller
{
    //
    public function show_picker_form_page()
    {
        $rs_no = RS_Summary::select('rs_no')
            ->where('rs_status', 'For Picking')
            ->orderBy('rs_no', 'desc')
            ->get();
        return view('picker.picking', [
            'rs_no' => $rs_no,
        ]);
    }

    public function display_for_picking()
    {
        $for_picking = RS_Summary::where('rs_status', '!=', 'For Approval');
        return DataTables::of($for_picking)
            ->addColumn('rs_no', function ($row) {
                return str_pad($row->rs_no, 2, '0', STR_PAD_LEFT);
            })
            ->addColumn('tdate', function ($row) {
                return $row->tdate;
            })
            ->addColumn('status', function ($row) {
                $status =  $row->rs_status;

                $styles = [
                    'For Approval'  => 'bg-warning-subtle text-warning-emphasis',
                    'For Picking'   => 'bg-info-subtle text-info-emphasis',
                    'For Checking'  => 'bg-primary-subtle text-primary-emphasis',
                    'For Releasing' => 'bg-warning-subtle text-warning-emphasis',
                    'For Receiving' => 'bg-secondary-subtle text-secondary-emphasis',
                    'Complete'      => 'bg-success-subtle text-success-emphasis',
                ];

                $class = $styles[$status] ?? 'bg-light text-dark';

                return '<span class="badge rounded-pill px-3 py-2 ' . $class . '">' . e($status) . '</span>';
            })
            ->addColumn('pick', function ($row) {
                $rs_summary = RS_Summary::where('rs_no', $row->rs_no)->first();
                return '<center><button type="button" class="btn btn-outline-dark btn_itemized btn-sm pick_btn"  
                data-rs_no = "' . $row->rs_no . '"   
                data-tdate = "' . $rs_summary->tdate . '"    
                data-source = "' . $rs_summary->source . '"   
                data-destination = "' . $rs_summary->destination . '"   
                data-rs_type = "' . $rs_summary->rs_type . '"    
                data-discount = "' . $rs_summary->discount . '"       
                data-terms = "' . $rs_summary->terms . '"  
                data-address = "' . $rs_summary->address . '"   
                data-buyer_code = "' . $rs_summary->buyer_code . '"  
                data-customer_name = "' . $rs_summary->customer_name . '"      
                data-coor = "' . $rs_summary->coor . '"     
                data-reference = "' . $rs_summary->reference . '"            
                ><i class="bi bi-hand-index-fill"></i> Pick Items</button></center>
            ';
            })

            ->rawColumns(['pick', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function display_picking_items(int $rs_no)
    {
        $rs_itemized = RS_Itemized::where('rs_no', $rs_no)->get();
        return DataTables::of($rs_itemized)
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
            ->addColumn('final_qty', function ($row) {
                return '<input type="text" class="form-control form-control-sm f-qty" data-mcode="' . $row->mcode . '" value="' . $row->final_qty . '">';
            })
            ->addColumn('srp', function ($row) {
                return '<span>₱ ' . number_format($row->srp, 2) . '</span>';
            })
            ->rawColumns(['srp', 'final_qty'])
            ->addIndexColumn()
            ->make(true);
    }
    public function get_rs_data_for_picking(Request $request)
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

    public function save_rs_serialized_data(Request $request)
    {
        // dd($fqty = $request->input('rs_itemized.0.fqty'));
        // return;
        $rs_serialized = collect($request->rs_serialized)
            ->map(function ($item) use ($request) {
                return [
                    'rs_no'        => $request->rs_no,
                    'mcode'        => $item['mcode'],
                    'serial_number' => $item['serial_number'] ?? null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            })
            ->toArray();

        $fqty = $request->input('rs_itemized.0.fqty');

        RS_Serialized::insert($rs_serialized);
        RS_Summary::where('rs_no',  $request->rs_no)->update([
            'rs_status' => 'For TS'
        ]);
        RS_Itemized::where('rs_no',  $request->rs_no)->update([
            'final_qty' =>   $fqty
        ]);
    }

    public function save_final_qty(Request $request)
    {
        $picker = $request->picker;
        $rs_itemized = collect($request->rs_itemized)->map(function ($item) use ($request) {
            return [
                'rs_no'       => $request->rs_no,
                'mcode'       => $item['mcode'],
                'final_qty'   => $item['fqty'] ?? null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        })->toArray();

        foreach ($request->rs_itemized as $item) {
            RS_Itemized::where('rs_no', $request->rs_no)
                ->where('mcode', $item['mcode'])
                ->update([
                    'final_qty'  => $item['fqty'] ?? null,
                    'updated_at' => now(),
                ]);
        }

        RS_Summary::where('rs_no', $request->rs_no)->update([
            'rs_status' => "For TS",
            'picked_by' => $picker
        ]);
    }
}
