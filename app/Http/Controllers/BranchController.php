<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BranchController extends Controller
{
    public function show_branches()
    {
        $branches = Branches::all();
        return view('branches', [
            'branches' => $branches
        ]);
    }

    public function display_branches()
    {
        $data = Branches::all();
        return DataTables::of($data)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('branch_code', function ($row) {
                return $row->branch_code;
            })
            ->addColumn('branch_name', function ($row) {
                // return $row->type;
                return $row->branch_name;
            })
            ->addColumn('branch_desc', function ($row) {
                return $row->branch_desc;
            })
            ->addColumn('branch_address', function ($row) {
                return $row->branch_address;
            })
            ->addColumn('company_code', function ($row) {
                return $row->company_code;
            })
            ->addColumn('psi_vieworder', function ($row) {
                return $row->psi_vieworder;
            })
            ->addColumn('LV', function ($row) {
                return $row->LV;
            })
            ->addColumn('status', function ($row) {
                $status =  $row->status;
                if ($status == 'Open') {
                    return '<span class="custom-badge badge-success">' . e($status) . '</span>';
                } elseif ($status == 'Closed') {
                    return '<span class="custom-badge badge-danger">' . e($status) . '</span>';
                }

                return '<span class="custom-badge badge-light">' . e($status) . '</span>';
            })
            // ->addColumn('region', function ($row) {
            //     return $row->region;
            // })
            // ->addColumn('warehouse_code', function ($row) {
            //     return $row->warehouse_code;
            // })
            // ->addColumn('warehouse_name', function ($row) {
            //     return $row->warehouse_name;
            // })
            // ->addColumn('purchase_branch', function ($row) {
            //     return $row->purchase_branch;
            // })
            // ->addColumn('purchase_bill_to', function ($row) {
            //     return $row->purchase_bill_to;
            // })
            // ->addColumn('purchase_prefix', function ($row) {
            //     return $row->purchase_prefix;
            // })
            // ->addColumn('purchase_suffix', function ($row) {
            //     return $row->purchase_suffix;
            // })
            ->addColumn('action', function ($row) {
                return '<button type="button" data-toggle="tooltip" data-placement="top" title="Update Branch" class="btn btn-dark btn_update btn-sm"
                            data-id="' . $row->id . '"
                            data-branch_code="' . $row->branch_code . '"
                            data-branch_name="' . $row->branch_name . '"
                            data-branch_desc="' . $row->branch_desc . '"
                            data-branch_address="' . $row->branch_address . '"
                            data-company_code="' . $row->company_code . '"
                            data-psi_vieworder="' . $row->psi_vieworder . '"
                            data-lv="' . $row->LV . '"
                            data-status="' . $row->status . '"
                            data-region="' . $row->region . '"
                            data-warehouse_code="' . $row->warehouse_code . '"
                            data-warehouse_name="' . $row->warehouse_name . '"
                            data-purchase_branch="' . $row->purchase_branch . '"
                            data-purchase_bill_to="' . $row->purchase_bill_to . '"
                            data-purchase_prefix="' . $row->purchase_prefix . '"
                            data-purchase_suffix="' . $row->purchase_suffix . '"
                            data-sub_branch="' . $row->sub_branch . '"
                            data-main_branch="' . $row->main_branch . '"
                ><i class="bi bi-pencil-square"></i></button>
                <button type="button" data-toggle="tooltip" data-placement="top" title="Show Branch Info" class="btn btn-dark btn_info btn-sm" id="" 
                            data-id="' . $row->id . '"
                            data-branch_name="' . $row->branch_name . '"
                            data-branch_desc="' . $row->branch_desc . '"
                            data-branch_address="' . $row->branch_address . '"
                            data-company_code="' . $row->company_code . '"
                            data-psi_vieworder="' . $row->psi_vieworder . '"
                            data-lv="' . $row->LV . '"
                            data-status="' . $row->status . '"
                            data-region="' . $row->region . '"
                            data-warehouse_code="' . $row->warehouse_code . '"
                            data-warehouse_name="' . $row->warehouse_name . '"
                            data-purchase_branch="' . $row->purchase_branch . '"
                            data-purchase_bill_to="' . $row->purchase_bill_to . '"
                            data-purchase_prefix="' . $row->purchase_prefix . '"
                            data-purchase_suffix="' . $row->purchase_suffix . '"
                            data-sub_branch="' . $row->sub_branch . '"
                            data-main_branch="' . $row->main_branch . '"                    
                ><i class="bi bi-info-circle"></i></button>
                <button type="button" data-toggle="tooltip" data-placement="top" title="Remove Branch" class="btn btn-dark btn_delete btn-sm" id="" data-id="' . $row->id . '"><i class="bi bi-trash3-fill"></i></button>
            ';
            })
            ->rawColumns(['action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function add_branch_data(Request $request)
    {
        $request->validate([
            'branch_data.branch_code' => 'required|string|max:6',
            'branch_data.branch_name' => 'required|string|max:255',
            'branch_data.branch_desc' => 'required|string',
            'branch_data.company_code' => 'required',
            'branch_data.sub_branch' => 'required',
            'branch_data.psi_vieworder' => 'required',
        ]);

        $branch_data = $request->input('branch_data');

        Branches::create($branch_data);

        return response()->json([
            'success' => true,
            'message' => 'Branch added successfully.'
        ]);
    }

    public function update_branch_data(Request $request)
    {
        $branch_id = $request->id;

        $request->validate([
            'edit_branch_data.branch_code' => 'required|string|max:6',
            'edit_branch_data.branch_name' => 'required|string|max:255',
            'edit_branch_data.branch_desc' => 'required|string',
            'edit_branch_data.company_code' => 'required',
            'edit_branch_data.psi_vieworder' => 'required',
        ]);

        $branch_data = $request->input('edit_branch_data');

        $updated = Branches::where('id', $branch_id)
            ->update($branch_data);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Branch could not be updated.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Branch updated successfully.'
        ]);
    }

    public function delete_branch_data(Request $request)
    {
        $id = $request->id;

        $deleted = Branches::where('id', $id)->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Branch not found or could not be deleted.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Branch deleted successfully.'
        ]);
    }
}
