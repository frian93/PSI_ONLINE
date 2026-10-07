<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArrivalController extends Controller
{
    //
    public function show_arrival_page()
    {
        $poNumbers = PurchaseOrder::where('des', Auth::user()->branch)->distinct()->pluck('po#');
        $branches = Branches::select('branch_name', 'branch_desc')->where('status', 'Open')->get();
        return view('arrival', [
            'po_numbers' => $poNumbers,
            'branches' => $branches
        ]);
    }

    public function get_po_data(Request $request)
    {
        $po_num = $request->po_num;
        $po_data = PurchaseOrder::where('po#', $po_num)->get();
        return response()->json([
            'po_data' => $po_data
        ]);
    }
}
