<?php

namespace App\Http\Controllers;

use App\Models\RS_Itemized;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\RS_Summary;

class RSSummaryController extends Controller
{
    //
    public function show_rssummary()
    {
        return view('rs_summary');
    }

    public function display_rs_summary()
    {
        $data = RS_Summary::orderBy('id', 'desc')->get();
        return DataTables::of($data)
            ->addColumn('rs_no', function ($row) {
                return str_pad($row->rs_no, 2, '0', STR_PAD_LEFT);;
            })
            ->addColumn('tdate', function ($row) {
                return $row->tdate;
            })
            ->addColumn('status', function ($row) {
                $status =  $row->status;

                $styles = [
                    'For Approval'  => 'custom-badge badge-warning',
                    'For Picking'   => 'custom-badge badge-info',
                    'For Checking'  => 'custom-badge badge-primary',
                    'For Releasing' => 'custom-badge badge-warning',
                    'For Receiving' => 'custom-badge badge-secondary',
                    'Complete'      => 'custom-badge badge-success',
                    'For TS'      => 'custom-badge badge-dark',
                ];
                $class = $styles[$status] ?? 'bg-light text-dark';

                return '<span class="badge rounded-pill px-3 py-2 ' . $class . '">' . e($status) . '</span>';
            })
            ->addColumn('details', function ($row) {
                $rs_summary = RS_Summary::where('rs_no', $row->rs_no)->first();
                return '<center><button type="button" class="btn btn-outline-dark btn_itemized btn-sm"  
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
                data-status = "' . $rs_summary->status . '"         
                >View Details</button></center>
            ';
            })
            ->addColumn('serial_no', function ($row) {
                return '<center><button type="button" class="btn btn-outline-dark btn_update btn-sm" id=""                            
                >View SN</button></center>
            ';
            })
            ->rawColumns(['details', 'serial_no', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function display_rs_items(int $rs_no)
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
            ->addColumn('srp', function ($row) {
                return '<span>₱ ' . number_format($row->srp, 2) . '</span>';
            })
            ->rawColumns(['srp'])
            ->addIndexColumn()
            ->make(true);
    }

    public function approve_rs(Request $request)
    {
        $rs_no = $request->rs_no;
        $approver  = $request->approver;

        $get_rs = RS_Summary::where('rs_no', $rs_no)->first();
        $get_rs->update([
            'status' => 'For Picking',
            'approved_by' => $approver
        ]);
    }
}
