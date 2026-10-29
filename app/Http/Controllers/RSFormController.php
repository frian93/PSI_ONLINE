<?php

namespace App\Http\Controllers;

use App\Models\BillPTMP;
use App\Models\Branches;
use App\Models\Dlist;
use App\Models\RS_Itemized;
use App\Models\RS_Summary;
use App\Models\Serialized;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RSFormController extends Controller
{
    //
    public function show_rsform()
    {
        $branches = Branches::select('branch_name', 'branch_desc')->where('status', 'Open')->get();

        // SELECT branch_name, branch_desc FROM branches WHERE status = 'Open';
        // $last = RS_Summary::latest('rs_no')->first();

        // if (!$last) {
        //     $rs_no = "000001";
        // } else {
        //     $rs_no = str_pad($last->rs_no + 1, 6, '0', STR_PAD_LEFT);
        // }

        return view('rs_form', [
            'branches' => $branches,
            // 'rs_no' => $rs_no
        ]);
    }

    public function get_next_rs_no()
    {
        $last = RS_Summary::latest('rs_no')->first();

        if (!$last) {
            $rs_no = "156852";
        } else {
            $rs_no = str_pad($last->rs_no + 1, 2, '0', STR_PAD_LEFT);
        }

        return response()->json(['rs_no' => $rs_no]);
    }

    public function get_address(Request $request)
    {
        $branch = $request->branch;
        $address = Branches::where('branch_name', $branch)->first();
        return response()->json([
            'address' => $address->branch_address
        ]);
    }

    public function search(Request $request)
    {
        $term = $request->get('q');
        // $results = BillPTMP::where('prod_c', 'like', "%{$term}%")
        //     // ->orderBy('prod_c')
        //     ->limit(20)
        //     ->get([
        //         'prod_c',
        //         'prod_n',
        //         'free',
        //         'pc_pa',
        //         'pc_lc',
        //         'pc_wa',
        //         'serial',
        //     ]);

        $results = BillPTMP::where('prod_c', 'like', "{$term}%")
            ->orWhere('prod_c', 'like', "%{$term}%")
            ->orderByRaw("CASE WHEN prod_c LIKE ? THEN 0 ELSE 1 END", ["{$term}%"])
            ->orderBy('prod_c')
            ->limit(20)
            ->get([
                'prod_c',
                'prod_n',
                'free',
                'pc_pa',
                'pc_lc',
                'pc_wa',
                'serial',
            ]);

        return response()->json([
            'results' => $results->map(fn($d) => [
                'id'     => $d->prod_c,
                'text'   => $d->prod_c, // <-- THIS FIXES THE BLANK OPTIONS
                'prod_c' => $d->prod_c,
                'prod_n' => $d->prod_n,
                'free'   => $d->free,
                'pc_pa'  => number_format($d->pc_pa, 2),
                'pc_wa'  => number_format($d->pc_wa, 2),
                'pc_lc'  => number_format($d->pc_lc, 2),
                'serial' => $d->serial
            ]),
        ]);
    }


    public function save_rs_data(Request $request)
    {
        $rs_itemized = collect($request->items)->map(function ($item) use ($request) {
            return [
                'box_no'      => $item['box_no'] ?? null,
                'rs_no'       => $request->summary['rs_no'],
                'mcode'       => $item['mcode'],
                'model_name'  => $item['model_name'] ?? null,
                'free_guide'  => $item['free_guide'] ?? null,
                'qty'         => $item['qty'],
                'final_qty'   => $item['final_qty'] ?? null,
                'unit_price'  => str_replace(',', '', $item['unit_price']) ?? 0.00,
                'srp'         => str_replace(',', '', $item['srp']),
                'lc'          => str_replace(',', '', $item['lc']),
                'wa'          => str_replace(',', '', $item['wa']),
                'ap'          => '0.00',
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        })->toArray();

        RS_Itemized::insert($rs_itemized);

        RS_Summary::create([
            'rs_no' => $request->summary['rs_no'],
            'tdate' => $request->summary['date'],
            'source' => $request->summary['source'],
            'destination' => $request->summary['destination'],
            'rs_type' => $request->summary['rs_type'],
            'discount' => $request->summary['discount'],
            'terms' => $request->summary['terms'],
            'address' => $request->summary['address'],
            'buyer_code' => $request->summary['buyer_code'],
            'customer_name' => $request->summary['customer_name'],
            'coor' => $request->summary['coor'],
            'reference' => $request->summary['reference'],
            'rs_status' => 'For Approval',
            'prepared_by' => Auth::id()
        ]);
    }

    public function check_bundle(Request $request)
    {
        $mcode = $request->mcode;
        $qty = $request->qty;
        $branch = $request->branch;

        $is_bundled = BillPTMP::where('prod_c', $mcode)->first();

        if (!$is_bundled) {
            return response()->json([
                'status' => false,
                'message' => 'Product code not found.'
            ], 404);
        }

        if ($is_bundled->bundled == "True") {

            $queue = [];
            $components = [];

            for ($i = 1; $i <= 6; $i++) {
                $skuField = "sku{$i}";
                $qtyField = "sku{$i}q";

                $sku = $is_bundled->$skuField;

                if (empty($sku)) {
                    continue;
                }

                $unitQty = $is_bundled->$qtyField;
                $skuQty  = $unitQty * $qty;

                $queue[] = ['sku' => $sku, 'qty' => $skuQty];
            }

            $visited = [];

            while (!empty($queue)) {
                $current = array_shift($queue);
                $currentSku = $current['sku'];
                $currentQty = $current['qty'];

                $record = BillPTMP::where('prod_c', $currentSku)->first();

                if (!$record || $record->bundled == "False") {
                    $components[] = [
                        'sku'        => $currentSku,
                        'needed_qty' => $currentQty,
                        'mname'      => $record ? $record->prod_n : null,
                        'serial'     => $record ? $record->serial : null,
                    ];
                    continue;
                }

                if (in_array($currentSku, $visited)) {
                    continue;
                }
                $visited[] = $currentSku;

                for ($i = 1; $i <= 6; $i++) {
                    $skuField = "sku{$i}";
                    $qtyField = "sku{$i}q";

                    $childSku = $record->$skuField;

                    if (empty($childSku)) {
                        continue;
                    }

                    $childUnitQty = $record->$qtyField;
                    $childQty = $childUnitQty * $currentQty;

                    $queue[] = ['sku' => $childSku, 'qty' => $childQty];
                }
            }

            $serialized_items = [];
            foreach ($components as $component) {
                $mcode = $component['sku'];
                $serial_numbers = Serialized::where('branch', $branch)
                    ->where('mcode', $mcode)
                    ->pluck('serial_no'); // returns a Collection of serial_no values

                $serialized_items[] = [
                    'mcode' => $mcode,
                    'serial_no' => $serial_numbers->toArray(), // or ->values()->all()
                ];
            }

            return response()->json([
                'status'     => true,
                'bundled'    => true,
                'components' => $components,

            ]);
        } else {
            $serial_numbers = Serialized::where('branch', $branch)
                ->where('mcode', $mcode)
                ->pluck('serial_no'); // returns a Collection of serial_no values

            $serialized_items[] = [
                'mcode' => $mcode,
                'serial_no' => $serial_numbers->toArray(), // or ->values()->all()
            ];
            return response()->json([
                'status'     => true,
                'bundled'    => false,
                'components' => [
                    [
                        'sku'        => $mcode,
                        'needed_qty' => $qty,
                        'mname'      => $is_bundled->prod_n,
                        'serial'     => $is_bundled->serial,
                        'serial_no'  => $serial_numbers->toArray(),
                    ]
                ],
            ]);
        }
    }


    // public function check_bundle(Request $request)
    // {
    //     $mcode = $request->mcode;
    //     $qty = $request->qty;

    //     $is_bundled = BillPTMP::where('prod_c', $mcode)->first();

    //     if ($is_bundled->bundled == "True") {
    //         $components = [];
    //         for ($i = 1; $i <= 6; $i++) {
    //             $skuField  = "sku{$i}";
    //             $qtyField  = "sku{$i}q";

    //             $sku = $is_bundled->$skuField;

    //             // skip empty slots
    //             if (empty($sku)) {
    //                 continue;
    //             }

    //             $unitQty  = $is_bundled->$qtyField;
    //             $skuQty = $unitQty * $qty;

    //             $components[] = [
    //                 'sku'        => $sku,
    //                 'needed_qty' => $skuQty,
    //             ];
    //         }
    //         dd($components);
    //     }
    //     else{
    //         $components = [];
    //         $components = [
    //             "mcode" => $mcode,
    //             "qty" => $qty,
    //         ];

    //         dd($components);
    //     }
    // }
}
