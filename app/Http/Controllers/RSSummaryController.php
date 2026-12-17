<?php

namespace App\Http\Controllers;

use App\Models\ApproverProcess;
use App\Models\RS_Itemized;
use App\Models\RS_Summary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class RSSummaryController extends Controller
{
    //
    public function show_rssummary()
    {
        return view('rs_summary');
    }

    public function check_approver(Request $request)
    {
        $request_id = $request->request_id;

        // dd($request->all());
        // dd($request->request_id);

        $approver = ApproverProcess::where('status', '1')
            ->where('approver_status', 'pending')
            ->where('approver_id', Auth::id())
            ->where('request_id', $request_id)
            ->get()
            ->map(function ($item) {

                $previous_pending = ApproverProcess::where('request_id', $item->request_id)
                    ->where('request_type', $item->request_type)
                    ->where('status', '1')
                    ->whereRaw('CAST(approver_sequence AS UNSIGNED) < ?', [
                        $item->approver_sequence
                    ])
                    ->where(function ($query) {
                        $query->whereNull('approver_status')
                            ->orWhereRaw('LOWER(approver_status) != ?', ['approved']);
                    })
                    ->exists();

                $item->can_approve = $previous_pending ? 0 : 1;

                return $item;
            });

        $can_approve = $approver->contains('can_approve', 1) ? 1 : 0;

        return response()->json([
            'request_id' => $request_id,
            'can_approve' => $can_approve
        ]);
    }

    public function display_rs_summary()
    {
        $data = RS_Summary::orderBy('id', 'desc')
            ->where('status', '1')
            ->get();
        return DataTables::of($data)

            ->addColumn('rs_status', function ($row) {
                $status =  $row->rs_status;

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
                $coor_name = User::where('status', '1')
                    ->where('id', $rs_summary->coor)
                    ->value('name');

                // dd($coor_name);
                return '<center><button type="button" class="btn btn-outline-dark btn_itemized btn-sm"  
                data-rs_id = "' . $row->id . '"     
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
                data-coor-name = "' .  $coor_name . '" 
                data-reference = "' . $rs_summary->reference . '"   
                data-status = "' . $rs_summary->rs_status . '"         
                >View Details</button></center>
            ';
            })

            ->addColumn('coor', function ($row) {
                $coor_name = User::where('status', '1')
                    ->where('id', $row->coor)
                    ->value('name');
                return $coor_name;
            })
            ->addColumn('serial_no', function ($row) {
                return '<center><button type="button" class="btn btn-outline-dark btn_update btn-sm" id=""                            
                >View SN</button></center>
            ';
            })
            ->rawColumns(['details', 'serial_no', 'rs_status'])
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
        // dd($request->all());
        // return;
        $rs_no = $request->rs_no;
        $rs_id = $request->rs_id;
        $rs_type = $request->rs_type;
        $approver  = $request->approver;

        $get_rs = RS_Summary::where('rs_no', $rs_no)->first();
        $get_rs->update([
            // 'rs_status' => 'For Picking',
            // 'approved_by' => $approver
            //frian update
            'rs_status' => 'For ' .  $rs_type,
            // 'approved_by' => Auth::id()

        ]);

        ApproverProcess::where('status', '1')
            ->where('request_id', $rs_id)
            ->where('approver_id', Auth::id())
            ->where('request_type', $rs_type)
            ->update([
                'approver_status' => 'approved',
                'date_process' => now('Asia/Manila')
            ]);
    }
}
