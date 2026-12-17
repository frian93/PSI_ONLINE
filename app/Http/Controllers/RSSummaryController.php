<?php

namespace App\Http\Controllers;

use App\Models\ApproverProcess;
use App\Models\RS_Itemized;
use App\Models\RS_Summary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $validated = $request->validate([
            'request_id' => 'required|integer|exists:rs_summary,id',
        ]);

        $requestId = $validated['request_id'];
        $summary = RS_Summary::whereKey($requestId)->where('status', '1')->first();
        if (!$summary || $summary->rs_status !== 'For Approval') {
            return response()->json(['request_id' => $requestId, 'can_approve' => 0]);
        }

        $approver = ApproverProcess::where('status', '1')
            ->where('approver_status', 'pending')
            ->where('approver_id', Auth::id())
            ->where('request_id', $requestId)
            ->where('request_type', $summary->rs_type)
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
            'request_id' => $requestId,
            'can_approve' => $can_approve
        ]);
    }

    public function display_rs_summary()
    {
        $data = RS_Summary::query()
            ->leftJoin('users as coordinators', 'coordinators.id', '=', 'rs_summary.coor')
            ->where('rs_summary.status', '1')
            ->orderByDesc('rs_summary.id')
            ->select('rs_summary.*', 'coordinators.name as coor_name')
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
                    'Rejected'    => 'custom-badge badge-danger',
                ];
                $class = $styles[$status] ?? 'bg-light text-dark';

                return '<span class="badge rounded-pill px-3 py-2 ' . $class . '">' . e($status) . '</span>';
            })
            ->addColumn('details', function ($row) {
                $attributes = [
                    'rs_id' => $row->id,
                    'rs_no' => $row->rs_no,
                    'tdate' => $row->tdate,
                    'source' => $row->source,
                    'destination' => $row->destination,
                    'rs_type' => $row->rs_type,
                    'discount' => $row->discount,
                    'terms' => $row->terms,
                    'address' => $row->address,
                    'buyer_code' => $row->buyer_code,
                    'customer_name' => $row->customer_name,
                    'coor' => $row->coor,
                    'coor-name' => $row->coor_name,
                    'reference' => $row->reference,
                    'status' => $row->rs_status,
                ];
                $dataAttributes = collect($attributes)
                    ->map(fn ($value, $key) => 'data-' . $key . '="' . e($value ?? '') . '"')
                    ->implode(' ');

                return '<button type="button" class="btn btn-outline-dark btn_itemized btn-sm" ' . $dataAttributes . '>View Details</button>';
            })
            ->addColumn('coor', fn ($row) => $row->coor_name ?? '')
            ->rawColumns(['details', 'rs_status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function display_rs_items(int $rs_no)
    {
        $rs_itemized = RS_Itemized::where('rs_no', $rs_no)
            ->where('status', '1')
            ->orderBy('id')
            ->get();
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
        return $this->processApproval($request, 'approved');
    }

    public function reject_rs(Request $request)
    {
        return $this->processApproval($request, 'rejected');
    }

    private function processApproval(Request $request, string $decision)
    {
        $validated = $request->validate([
            'rs_id' => 'required|integer|exists:rs_summary,id',
        ]);

        return DB::transaction(function () use ($validated, $decision) {
            $summary = RS_Summary::whereKey($validated['rs_id'])
                ->where('status', '1')
                ->lockForUpdate()
                ->firstOrFail();

            if ($summary->rs_status !== 'For Approval') {
                abort(409, 'This requisition is no longer awaiting approval.');
            }
            $process = ApproverProcess::where('request_id', $summary->id)
                ->where('request_type', $summary->rs_type)
                ->where('approver_id', Auth::id())
                ->where('status', '1')
                ->where('approver_status', 'pending')
                ->lockForUpdate()
                ->first();

            if (!$process) {
                abort(403, 'You do not have a pending approval for this requisition.');
            }

            $earlierPending = ApproverProcess::where('request_id', $summary->id)
                ->where('request_type', $summary->rs_type)
                ->where('status', '1')
                ->whereRaw('CAST(approver_sequence AS UNSIGNED) < ?', [(int) $process->approver_sequence])
                ->where(function ($query) {
                    $query->whereNull('approver_status')
                        ->orWhereRaw('LOWER(approver_status) != ?', ['approved']);
                })
                ->exists();

            if ($earlierPending) {
                abort(409, 'A previous approver must approve this requisition first.');
            }

            $process->approver_status = $decision;
            $process->date_process = now('Asia/Manila');
            $process->save();

            if ($decision === 'rejected') {
                $summary->rs_status = 'Rejected';
                ApproverProcess::where('request_id', $summary->id)
                    ->where('request_type', $summary->rs_type)
                    ->where('status', '1')
                    ->where('approver_status', 'pending')
                    ->update(['status' => '0', 'updated_at' => now('Asia/Manila')]);
            } else {
                $hasPendingApprover = ApproverProcess::where('request_id', $summary->id)
                    ->where('request_type', $summary->rs_type)
                    ->where('status', '1')
                    ->where(function ($query) {
                        $query->whereNull('approver_status')
                            ->orWhereRaw('LOWER(approver_status) != ?', ['approved']);
                    })
                    ->exists();

                if (!$hasPendingApprover) {
                    $summary->rs_status = 'For ' . $summary->rs_type;
                }
            }

            $summary->save();

            return response()->json([
                'success' => true,
                'message' => $decision === 'approved' ? 'Requisition slip approved.' : 'Requisition slip rejected.',
                'rs_status' => $summary->rs_status,
            ]);
        }, 5);
    }
}
