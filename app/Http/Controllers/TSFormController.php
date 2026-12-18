<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Branches;
use App\Models\BillPTMP;
use App\Models\TransferStockItemized;
use App\Models\TransferStockSerialized;
use App\Models\TransferStockSummary;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Html as HtmlWriter;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf as PdfWriter;
use Yajra\DataTables\Facades\DataTables;

class TSFormController extends Controller
{
    //
    public function show_tsform()
    {
        $branches = Branches::where('status', 'Open')->orderBy('branch_name')->get(['branch_name']);
        $warehouse_emp = User::where('status', '1')
            ->where('role', '4')
            ->get();
        $emp = User::where('status', '1')
            ->where('role', '!=', '4')
            ->get();
        return view('ts_form', compact(['branches', 'warehouse_emp', 'emp']));
    }

    public function search_ts_products(Request $request)
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
        ]);
        $term = trim($validated['q'] ?? '');

        $products = BillPTMP::query()
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($search) use ($term) {
                    $search->where('prod_c', 'like', "%{$term}%")
                        ->orWhere('prod_n', 'like', "%{$term}%")
                        ->orWhere('prod_cn', 'like', "%{$term}%");
                });
            })
            ->orderBy('prod_c')
            ->limit(100)
            ->get([
                'prod_c', 'prod_cn', 'prodbrandn', 'prod_n', 'free',
                'pc_rp', 'pc_pa', 'pc_lc', 'pc_wa', 'pc_pd', 'pc_fc', 'nwf',
                'sprd', 'billptmp_status', 'pi_imp_lv', 'act', 'ly_purc', 'sly_q',
                'pi_byear', 'pi_yqa', 'pi_uq', 'prod_d', 'bundled', 'serial',
                'sku1', 'sku1q', 'sku2', 'sku2q', 'sku3', 'sku3q',
                'sku4', 'sku4q', 'sku5', 'sku5q', 'sku6', 'sku6q',
            ]);

        return response()->json(['data' => $products]);
    }

    public function show_ts_monitoring()
    {

        return view('ts_monitoring');
    }


    public function print_ts(Request $request)
    {
        $validated = $request->validate([
            'ts_no' => 'required|string|max:100',
            'tdate' => 'required|date',
            'source' => 'required|string|max:255',
            'destination' => 'required|string|exists:branches,branch_name',
            'picked_by' => 'nullable|integer|exists:users,id',
            'packed_by' => 'nullable|integer|exists:users,id',
            'checked_by' => 'nullable|integer|exists:users,id',
            'released_by' => 'nullable|integer|exists:users,id',
            'delivered_by' => 'nullable|integer|exists:users,id',
            'received_by' => 'nullable|integer|exists:users,id',
            'items' => 'required|array|min:1|max:500',
            'items.*.mcode' => 'required|string|exists:billp_tmp,prod_c',
            'items.*.model_name' => 'nullable|string|max:255',
            'items.*.final_qty' => 'required|numeric|gt:0',
            'items.*.serial_numbers' => 'nullable|array',
            'items.*.serial_numbers.*.mcode' => 'required|string|exists:billp_tmp,prod_c',
            'items.*.serial_numbers.*.serial_number' => 'required|string|max:255',
        ]);

        $branch = Branches::where('branch_name', $validated['destination'])->first();
        $inputPath = storage_path('app/public/ts_template.xlsx');
        abort_unless(File::exists($inputPath), 500, 'The Transfer Stock print template is missing.');
        $destinationDir = storage_path('app/public/transfer_stock');
        File::ensureDirectoryExists($destinationDir);
        $destinationPath = $destinationDir . DIRECTORY_SEPARATOR . 'TS_' . Str::slug($validated['ts_no']) . '.xlsx';
        File::copy($inputPath, $destinationPath);

        $spreadsheet = IOFactory::load($destinationPath);
        $sheet = $spreadsheet->getActiveSheet();
        $date = Carbon::parse($validated['tdate'])->format('n/j/Y');
        $destinationLabel = $validated['destination'] . ($branch?->branch_desc ? '/' . Str::upper($branch->branch_desc) : '');
        foreach ([3, 38] as $row) {
            $sheet->setCellValue('H' . $row, $validated['ts_no']);
            $sheet->setCellValue('A' . $row, $destinationLabel);
            $sheet->setCellValue('D' . $row, $branch?->branch_code ?? '');
        }
        foreach ([4, 39] as $row) $sheet->setCellValue('H' . $row, $date);

        foreach ([8, 43] as $start) {
            foreach ($validated['items'] as $index => $item) {
                $row = $start + $index;
                $sheet->setCellValue('A' . $row, $item['final_qty']);
                $sheet->setCellValue('B' . $row, $item['mcode']);
                $sheet->setCellValue('C' . $row, $item['model_name'] ?? '');
                $sheet->setCellValue('F' . $row, collect($item['serial_numbers'] ?? [])->pluck('serial_number')->filter()->implode(', '));
                $sheet->setCellValue('G' . $row, 'STS');
            }
        }

        $sheet->setCellValue('G26', 'DOC#' . $validated['ts_no']);
        $sheet->setCellValue('G61', 'DOC#' . $validated['ts_no']);
        $sheet->setCellValue('G25', $validated['source']);
        $sheet->setCellValue('G60', $validated['source']);
        foreach ([['picked_by', 'B28', 'B63'], ['prepared_by', 'B30', 'B65'], ['approved_by', 'B32', 'B67'], ['released_by', 'E28', 'E63'], ['checked_by', 'E32', 'E67'], ['delivered_by', 'H28', 'H63'], ['received_by', 'H32', 'H67']] as [$field, $cell1, $cell2]) {
            $name = $field === 'prepared_by'
                ? Auth::user()?->name
                : (isset($validated[$field]) ? User::whereKey($validated[$field])->value('name') : '');
            $sheet->setCellValue($cell1, $name ?? '');
            $sheet->setCellValue($cell2, $name ?? '');
        }

        $sheet->getStyle($sheet->calculateWorksheetDimension())->getFont()->setName('Arial Narrow');
        $sheet->getPageSetup()->setHorizontalCentered(true);
        $sheet->getPageMargins()->setTop(0.25)->setRight(0.5)->setBottom(0.5)->setLeft(0.35);
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($destinationPath);

        $filename = 'TS_' . Str::slug($validated['ts_no']) . '.pdf';
        $outputDir = storage_path('app/public');
        $outputPath = $outputDir . DIRECTORY_SEPARATOR . $filename;
        $sofficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';
        $command = $sofficePath . ' --headless --convert-to pdf --outdir ' . escapeshellarg($outputDir) . ' ' . escapeshellarg($destinationPath);
        exec($command . ' 2>&1', $output, $returnCode);
        if ($returnCode !== 0 || !file_exists($outputPath)) {
            return response()->json(['success' => false, 'message' => 'Conversion failed.', 'debug' => $output], 500);
        }

        return response()->json(['success' => true, 'message' => 'PDF generated successfully.', 'url' => asset('storage/' . $filename)]);
    }

    public function save_intransit_ts(Request $request)
    {
        $items = $request->input('items', []);
        foreach ($items as &$item) {
            foreach (['unit_price', 'srp', 'lc', 'wa', 'ap'] as $priceField) {
                if (isset($item[$priceField])) {
                    $item[$priceField] = str_replace(',', '', trim((string) $item[$priceField]));
                }
            }
        }
        unset($item);
        $request->merge(['items' => $items]);

        $validated = $request->validate([
            'ts_no' => 'required|string|max:100|unique:transfer_stock_summaries,ts_no',
            'tdate' => 'required|date',
            'source' => 'required|string|max:255',
            'destination' => 'required|string|exists:branches,branch_name',
            'doc_ref' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:1000',
            'picked_by' => 'required_if:ts_status,In Transit|nullable|integer|exists:users,id',
            'packed_by' => 'required_if:ts_status,In Transit|nullable|integer|exists:users,id',
            'checked_by' => 'required_if:ts_status,In Transit|nullable|integer|exists:users,id',
            'released_by' => 'required_if:ts_status,In Transit|nullable|integer|exists:users,id',
            'delivered_by' => 'required_if:ts_status,In Transit|nullable|integer|exists:users,id',
            'received_by' => 'required_if:ts_status,In Transit|nullable|integer|exists:users,id',
            'ts_status' => 'required|in:Draft,In Transit',
            'items' => 'required|array|min:1|max:500',
            'items.*.mcode' => 'required|string|exists:billp_tmp,prod_c',
            'items.*.model_name' => 'nullable|string|max:255',
            'items.*.free_guide' => 'nullable|string|max:255',
            'items.*.box_no' => 'nullable|string|max:100',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.final_qty' => 'required|numeric|gt:0',
            'items.*.unit_price' => 'nullable|numeric|gte:0',
            'items.*.srp' => 'nullable|numeric|gte:0',
            'items.*.lc' => 'nullable|numeric|gte:0',
            'items.*.wa' => 'nullable|numeric|gte:0',
            'items.*.ap' => 'nullable|numeric|gte:0',
            'items.*.serial_numbers' => 'nullable|array',
            'items.*.serial_numbers.*.mcode' => 'required|string|exists:billp_tmp,prod_c',
            'items.*.serial_numbers.*.serial_number' => 'required|string|max:255',
        ]);

        foreach ($validated['items'] as $index => $item) {
            if ((float) $item['final_qty'] > (float) $item['qty']) {
                return response()->json([
                    'message' => 'Final Qty cannot exceed Qty for item row ' . ($index + 1) . '.',
                    'errors' => ['items.' . $index . '.final_qty' => ['Final Qty cannot exceed Qty.']],
                ], 422);
            }
        }

        $summary = DB::transaction(function () use ($validated) {
            $summary = TransferStockSummary::create([
                'rs_id' => null,
                'rs_no' => null,
                'ts_no' => $validated['ts_no'],
                'date_process' => $validated['tdate'],
                'ship_from' => $validated['source'],
                'ship_to' => $validated['destination'],
                'doc_id' => $validated['ts_no'],
                'doc_ref' => $validated['doc_ref'] ?? null,
                'prepared_by' => Auth::id(),
                'approved_by' => null,
                'picked_by' => $validated['picked_by'] ?? null,
                'packed_by' => $validated['packed_by'] ?? null,
                'checked_by' => $validated['checked_by'] ?? null,
                'released_by' => $validated['released_by'] ?? null,
                'delivered_by' => $validated['delivered_by'] ?? null,
                'received_by' => $validated['received_by'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'ts_status' => $validated['ts_status'],
            ]);

            foreach ($validated['items'] as $item) {
                $product = BillPTMP::where('prod_c', $item['mcode'])->first();
                $tsItem = TransferStockItemized::create([
                    'ts_id' => $summary->id,
                    'ts_no' => $summary->ts_no,
                    'mcode' => $item['mcode'],
                    'mname' => $item['model_name'] ?? $product?->prod_n,
                    'box_no' => $item['box_no'] ?? null,
                    'free_guide' => $item['free_guide'] ?? $product?->free,
                    'qty' => $item['qty'],
                    'final_qty' => $item['final_qty'],
                    'unit_price' => $item['unit_price'] ?? 0,
                    'srp' => $item['srp'] ?? $product?->pc_pa,
                    'lc' => $item['lc'] ?? $product?->pc_lc,
                    'wa' => $item['wa'] ?? $product?->pc_wa,
                    'ap' => $item['ap'] ?? 0,
                ]);

                foreach ($item['serial_numbers'] ?? [] as $serial) {
                    $serialNumber = trim((string) ($serial['serial_number'] ?? ''));
                    if ($serialNumber === '' || $serialNumber === 'Not applicable') {
                        continue;
                    }
                    TransferStockSerialized::create([
                        'ts_id' => $summary->id,
                        'ts_no' => $summary->ts_no,
                        'mcode' => $serial['mcode'] ?? $tsItem->mcode,
                        'serial_number' => $serialNumber,
                    ]);
                }
            }

            return $summary;
        }, 3);

        return response()->json([
            'success' => true,
            'message' => 'Transfer Stock ' . strtolower($summary->ts_status) . ' successfully saved.',
            'ts_id' => $summary->id,
            'ts_no' => $summary->ts_no,
        ]);
    }

    public function display_ts_monitoring(Request $request)
    {

        $data = TransferStockSummary::where('status', '1')->get();

        // dd($data);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addcolumn('action', function ($row) {
                return '<button type="button" class="btn btn-outline-secondary btn-sm btn_view_ts" 
                data-ts-id="' . $row->id . '" data-ts-no="' . $row->ts_no . '" data-rs-id="' . $row->rs_id . '" data-rs-no="' . $row->rs_no . '" >
                View</button> '

                    . ' <button type="button" class="btn btn-outline-secondary btn-sm btn_print_ts">Print</button>';
            })
            ->addcolumn('status', function ($row) {
                return $row->ts_status;
            })

            ->addColumn('no', function ($row) {
                static $count = 0;
                return ++$count;
            })
            ->addColumn('prepared_by', function ($row) {
                // return $row->prepared_by;
                $prep_by = User::where('status', '1')->where('id', $row->prepared_by)->first();
                return $prep_by->name;
            })

            ->addColumn('date_process', function ($row) {
                return \Carbon\Carbon::parse($row->date_process)->format('m-d-y');
            })



            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function get_ts_details(Request $request)
    {
        // dd($request->all());

        // $data = TransferStockItemized::with('itemSerialized')->where('status', '1')
        //     ->whereHas('itemSerialized', function ($query) {
        //         $query->where('status', '1');
        //     })->get();

        $data = TransferStockItemized::where('status', '1')
            ->where('ts_id', $request->ts_id)
            ->with([
                'itemSerialized' => function ($query) {
                    $query->where('status', '1');
                },
                'summarizeTsItems'
            ])
            ->get();

        // dd($data);
        // return;

        $first = $data->first();

        return DataTables::of($data)
            ->addIndexColumn()

            ->addColumn('no', function ($row) {
                static $count = 0;
                return ++$count;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('mname', function ($row) {
                return $row->mname;
            })
            ->addColumn('serial_number', function ($row) {
                return $row->itemSerialized
                    ->filter(fn($s) => trim($s->mcode) === trim($row->mcode))
                    ->pluck('serial_number')
                    ->implode(', ');
            })
            ->addColumn('free_guide', function ($row) {
                return $row->free_guide;
            })
            ->addColumn('qty', function ($row) {
                return $row->qty;
            })
            ->addColumn('mname', function ($row) {
                return $row->mname;
            })
            ->addColumn('srp', function ($row) {
                return $row->srp;
            })

            ->addColumn('received', function ($row) {

                if ($row->received_qty == NULL) {
                    $r = '<input type="number" 
                class="form-control received-input"
                name="received[]"
                data-id="' . $row->id . '"   data-ts-id="' . $row->ts_id . '" data-ts-no="' . $row->ts_no . '" data-mcode="' . $row->mcode . '"
                placeholder="Enter received quantity">';
                } else {
                    // $r = $row->received_qty;

                    $r = '<input type="number" 
                class="form-control received-input"
                name="received[]"
                data-id="' . $row->id . '"   data-ts-id="' . $row->ts_id . '" data-ts-no="' . $row->ts_no . '" data-mcode="' . $row->mcode . '"
                placeholder="Enter received quantity" value="' . $row->received_qty . '">';
                }

                return $r;
            })

            ->rawColumns(['received'])


            ->with([
                'date_process' => $first && $first->summarizeTsItems && $first->summarizeTsItems->date_process
                    ? \Carbon\Carbon::parse($first->summarizeTsItems->date_process)->format('Y-m-d')
                    : null,

                'source' => $first->summarizeTsItems->ship_from,
                'destination' => $first->summarizeTsItems->ship_to,
                'doc_id' => $first->summarizeTsItems->doc_id,
                'doc_ref' => $first->summarizeTsItems->doc_ref,
                'remarks' => $first->summarizeTsItems->remarks,
                'prepared_by' => User::where('id', $first->summarizeTsItems->prepared_by)->pluck('name')->first(),
                'delivered_by' => User::where('id', $first->summarizeTsItems->delivered_by)->pluck('name')->first(),
                'received_by' => User::where('id',  $first->summarizeTsItems->received_by)->pluck('name')->first(),
                'received_by_id' => $first->summarizeTsItems->received_by,


            ])
            ->make(true);
    }

    public function save_received_qty(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.ts_id' => 'required',
            'items.*.ts_no' => 'required',
            'items.*.mcode' => 'required',
            'items.*.received_qty' => 'required|integer|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->items as $item) {
                    $row = TransferStockItemized::where('status', '1')
                        ->where('id', $item['id'])
                        ->where('ts_id', $item['ts_id'])
                        ->where('ts_no', $item['ts_no'])
                        ->where('mcode', $item['mcode'])
                        ->firstOrFail();

                    if ($item['received_qty'] > $row->qty) {
                        throw new \Exception("Received qty for {$row->mcode} cannot exceed {$row->qty}.");
                    }

                    $row->update(['received_qty' => $item['received_qty']]);
                }
            });

            return response()->json(['message' => 'Received quantities saved.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'One of the items was not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    // public function received_ts(Request $request)
    // {
    //     $request->validate([
    //         'ts_id'  => 'required',
    //         'ts_no'  => 'required',
    //         'rs_id'  => 'required',
    //         'rs_no'  => 'required',
    //         'status' => 'required|string',
    //     ]);

    //     $updated = TransferStockSummary::where('status', '1')
    //         ->where('id', $request->ts_id)
    //         ->where('ts_no', $request->ts_no)
    //         ->where('rs_id', $request->rs_id)
    //         ->where('rs_no', $request->rs_no)
    //         ->update([
    //             'ts_status' => $request->status,
    //             'received_date' => now('Asia/Manila'),
    //         ]);

    //     if (!$updated) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Transfer stock not found, or it is already marked as received.',
    //         ], 404);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Transfer stock marked as received.',
    //     ]);
    // }


    public function received_ts(Request $request)
    {
        $request->validate([
            'ts_id'                       => 'required',
            'received_items'              => 'required|array|min:1',
            'received_items.*.id'         => 'required',
            'received_items.*.received_qty' => 'required|numeric|min:0',
        ]);


        // dd($request->all());

        DB::beginTransaction();

        try {
            foreach ($request->received_items as $item) {
                TransferStockItemized::where('id', $item['id'])
                    ->where('ts_id', $request->ts_id)
                    ->update(['received_qty' => $item['received_qty']]);
            }

            TransferStockSummary::where('id', $request->ts_id)
                ->update([
                    'ts_status' => $request->status,
                    'receiver_date_process' => now('Asia/Manila'),
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transfer Stock received!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function return_ts(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'ts_id' => 'required',
        ]);

        try {
            $updated = TransferStockSummary::where('id', $request->ts_id)
                ->update([
                    'ts_status'             => 'Returned TS',
                    'receiver_date_process' => now('Asia/Manila'),
                ]);

            if (!$updated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transfer Stock not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Transfer Stock returned to source.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
}
