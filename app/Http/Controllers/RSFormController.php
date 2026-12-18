<?php

namespace App\Http\Controllers;

use App\Models\ApproverLookup;
use App\Models\ApproverProcess;
use App\Models\BillPTMP;
use App\Models\Branches;
use App\Models\Dlist;
use App\Models\RS_Itemized;
use App\Models\RS_Summary;
use App\Models\Serialized;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

        // return view('rs_form', [
        //     'branches' => $branches,
        //     // 'rs_no' => $rs_no
        // ]);
        return view('rs_form', compact(['branches']));
    }

    public function get_next_rs_no()
    {
        $last = RS_Summary::max('rs_no');
        $rs_no = $last === null ? 156852 : ((int) $last + 1);

        return response()->json(['rs_no' => str_pad((string) $rs_no, 6, '0', STR_PAD_LEFT)]);
    }

    public function get_address(Request $request)
    {
        $validated = $request->validate([
            'branch' => 'required|string|exists:branches,branch_name',
        ]);
        $address = Branches::where('branch_name', $validated['branch'])->value('branch_address');
        return response()->json([
            'address' => $address ?? '',
        ]);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => 'required|string|min:1|max:100',
        ]);
        $term = trim($validated['q']);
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
        $payload = $request->all();
        if (isset($payload['items']) && is_array($payload['items'])) {
            foreach ($payload['items'] as &$item) {
                foreach (['unit_price', 'srp', 'lc', 'wa'] as $amountField) {
                    if (isset($item[$amountField])) {
                        $item[$amountField] = str_replace(',', '', trim((string) $item[$amountField]));
                    }
                }
                if (isset($item['mcode'])) {
                    $item['mcode'] = trim((string) $item['mcode']);
                }
            }
            unset($item);
        }

        $request->merge($payload);
        $validated = $request->validate([
            'summary' => 'required|array',
            'summary.date' => 'required|date',
            'summary.source' => 'required|string|max:255|exists:branches,branch_name',
            'summary.destination' => 'required|string|max:255|exists:branches,branch_name',
            'summary.rs_type' => 'required|in:SI,TS,SI&TS,Pullout',
            'summary.discount' => 'nullable|string|max:100',
            'summary.terms' => 'nullable|string|max:255',
            'summary.address' => 'nullable|string|max:255',
            'summary.buyer_code' => 'nullable|string|max:100',
            'summary.customer_name' => 'nullable|string|max:255',
            'summary.reference' => 'nullable|string|max:255',
            'items' => 'required|array|min:1|max:500',
            'items.*.box_no' => 'nullable|integer|min:1',
            'items.*.mcode' => 'required|string|max:255|exists:billp_tmp,prod_c',
            'items.*.model_name' => 'nullable|string|max:255',
            'items.*.free_guide' => 'nullable|string|max:255',
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.final_qty' => 'nullable|numeric|gte:0',
            'items.*.unit_price' => 'nullable|numeric|gte:0',
            'items.*.srp' => 'nullable|numeric|gte:0',
            'items.*.lc' => 'nullable|numeric|gte:0',
            'items.*.wa' => 'nullable|numeric|gte:0',
        ]);

        $summaryData = $validated['summary'];
        $items = $validated['items'];
        $rsType = $summaryData['rs_type'];

        $saved = DB::transaction(function () use ($summaryData, $items, $rsType) {
            $approvers = ApproverLookup::where('requestor_id', Auth::id())
                ->where('status', '1')
                ->orderByRaw('CAST(approver_sequence AS UNSIGNED) ASC')
                ->sharedLock()
                ->get();

            if ($approvers->isEmpty()) {
                throw ValidationException::withMessages([
                    'approvers' => 'No approver is configured for your account. Ask an administrator to set up your approval sequence.',
                ]);
            }
            $approverIds = $approvers->pluck('approver_id')->filter()->unique()->values();
            $invalidSequence = $approvers->contains(fn ($approver) =>
                !is_numeric($approver->approver_sequence) || (int) $approver->approver_sequence < 1
            );
            if ($invalidSequence || $approverIds->count() !== $approvers->pluck('approver_id')->count()
                || User::whereIn('id', $approverIds)->count() !== $approverIds->count()) {
                throw ValidationException::withMessages([
                    'approvers' => 'The approval sequence is incomplete or contains an invalid approver. Ask an administrator to review it.',
                ]);
            }

            // Lock the current highest number so concurrent submissions allocate
            // different RS numbers. The unique rs_no index remains the final guard.
            $lastRsNo = RS_Summary::orderByDesc('rs_no')->lockForUpdate()->value('rs_no');
            $rsNo = $lastRsNo === null ? 156852 : ((int) $lastRsNo + 1);
            $now = now('Asia/Manila');

            $rsSummary = RS_Summary::create([
                'rs_no' => $rsNo,
                'tdate' => $summaryData['date'],
                'source' => $summaryData['source'],
                'destination' => $summaryData['destination'],
                'rs_type' => $rsType,
                'discount' => $summaryData['discount'] ?? null,
                'terms' => $summaryData['terms'] ?? null,
                'address' => $summaryData['address'] ?? null,
                'buyer_code' => $summaryData['buyer_code'] ?? null,
                'customer_name' => $summaryData['customer_name'] ?? null,
                'coor' => Auth::id(),
                'prepared_by' => Auth::user()->name,
                'reference' => $summaryData['reference'] ?? null,
                'rs_status' => 'For Approval',
            ]);

            $itemRows = collect($items)->map(fn ($item) => [
                'box_no' => $item['box_no'] ?? null,
                'rs_id' => $rsSummary->id,
                'rs_no' => $rsNo,
                'mcode' => $item['mcode'],
                'model_name' => $item['model_name'] ?? null,
                'free_guide' => $item['free_guide'] ?? null,
                'qty' => $item['qty'],
                'final_qty' => $item['final_qty'] ?? null,
                'unit_price' => $item['unit_price'] ?? 0,
                'srp' => $item['srp'] ?? 0,
                'lc' => $item['lc'] ?? 0,
                'wa' => $item['wa'] ?? 0,
                'ap' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();
            RS_Itemized::insert($itemRows);

            $processRows = $approvers->map(fn ($approver) => [
                'requestor_id' => $approver->requestor_id,
                'approver_id' => $approver->approver_id,
                'approver_sequence' => $approver->approver_sequence,
                'request_id' => $rsSummary->id,
                'request_type' => $rsType,
                'approver_status' => 'pending',
                'date_process' => null,
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();
            ApproverProcess::insert($processRows);

            return ['id' => $rsSummary->id, 'rs_no' => $rsNo];
        }, 5);

        return response()->json([
            'success' => true,
            'message' => 'RS successfully saved.',
            'rs_id' => $saved['id'],
            'rs_no' => str_pad((string) $saved['rs_no'], 6, '0', STR_PAD_LEFT),
        ], 201);
    }


    public function check_bundle(Request $request)
    {
        $validated = $request->validate([
            'mcode' => 'required|string|exists:billp_tmp,prod_c',
            'qty' => 'required|numeric|gt:0',
            'branch' => 'required|string|exists:branches,branch_name',
        ]);
        $mcode = trim($validated['mcode']);
        $qty = (float) $validated['qty'];
        $branch = $validated['branch'];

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
            foreach ($components as &$component) {
                $mcode = $component['sku'];
                $serial_numbers = Serialized::where('branch', $branch)
                    ->where('mcode', $mcode)
                    ->pluck('serial_no'); // returns a Collection of serial_no values
                $component['serial_no'] = $serial_numbers->values()->all();

                $serialized_items[] = [
                    'mcode' => $mcode,
                    'serial_no' => $serial_numbers->toArray(), // or ->values()->all()
                ];
            }
            unset($component);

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
