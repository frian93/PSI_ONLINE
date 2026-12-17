<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ApproverLookup;
use App\Models\ApproverProcess;
use App\Models\Branches;
use App\Models\RS_Itemized;
use App\Models\RS_Serialized;
use App\Models\RS_Summary;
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
        $rs_no = RS_Summary::select('rs_no')
            ->where('status', '1')
            ->whereIn('rs_status', ['For TS'])
            ->where('coor', Auth::id())
            ->orderByDesc('rs_no')
            ->get();
        $warehouse_emp = User::where('status', '1')
            ->where('role', '4')
            ->get();
        $emp = User::where('status', '1')
            ->where('role', '!=', '4')
            ->get();
        // return view('ts_form', [
        //     'rs_no' => $rs_no,
        // ]);

        // dd($rs_no);


        return view('ts_form', compact(['rs_no', 'warehouse_emp', 'emp']));
    }

    public function show_ts_monitoring()
    {

        return view('ts_monitoring');
    }


    public function get_rs_data(Request $request)
    {
        $validated = $request->validate([
            'rs_no' => 'required|integer|exists:rs_summary,rs_no',
        ]);
        $rs_no = $validated['rs_no'];
        $rs_summary = RS_Summary::where('rs_no', $rs_no)
            ->where('status', '1')
            ->where('rs_status', 'For TS')
            ->where('coor', Auth::id())
            ->first();

        if (!$rs_summary) {
            return response()->json([
                'message' => 'This RS is not available for TS processing.',
            ], 404);
        }

        $rs_itemized = RS_Itemized::where('rs_no', $rs_no)
            ->where('status', '1')
            ->orderBy('id')
            ->get();

        // dd($rs_summary->id);
        // $prep_id = $rs_summary->prepared_by;
        // $prep_by = User::where('id', $prep_id)->first();
        // dd($rs_summary->prepared_by);
        // $approved_id = $rs_summary->approved_by;
        // $approved_by = User::where('id', $approved_id)->first();



        $picker_id = $rs_summary->picked_by;
        $picked_by = User::where('id', $picker_id)->first();
        // dd($approved_by);
        $prepared_by_details = User::where('status', '1')
            ->where('id', Auth::id())
            ->first();

        $approver = ApproverProcess::where('status', '1')
            ->where('approver_status', 'approved')
            ->where('request_id', $rs_summary->id)
            ->where('request_type', $rs_summary->rs_type)
            ->orderByRaw('CAST(approver_sequence AS UNSIGNED) DESC')
            ->first();

        $approver_details = $approver
            ? User::where('id', $approver->approver_id)->first()
            : null;

        return response()->json([
            'rs_data' => $rs_summary,
            'rs_itemized' => $rs_itemized,
            // 'prep_by' => $prep_by,
            'approved_by' =>  $approver_details->name ?? '',
            'picked_by' =>  $picked_by,
            'prepared_by_details' => $prepared_by_details,
            'approver_details' => $approver_details

        ]);
    }

    public function print_ts(Request $request)
    {
        $ts_no = $request->ts_no;
        $rs_no = $request->rs_no;
        $tdate = Carbon::parse($request->tdate)->format('n/j/Y');

        $items = RS_Itemized::with('serial_item')->where('rs_no', $rs_no)->get();
        $summary = RS_Summary::where('rs_no', $rs_no)->first();
        $serialized = RS_Serialized::where('rs_no', $rs_no)->get();

        $branch = Branches::where('branch_name', $summary->destination)->first();


        $inputPath = storage_path('app/public/ts_template.xlsx');
        $destinationDir = storage_path('app/public/transfer_stock');
        $destinationPath = $destinationDir . DIRECTORY_SEPARATOR . 'TS_' . $ts_no . '.xlsx';

        if (!File::isDirectory($destinationDir)) {
            File::makeDirectory($destinationDir, 0755, true);
        }

        File::copy($inputPath, $destinationPath);

        $spreadsheet = IOFactory::load($destinationPath);
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('H3', $ts_no);
        $sheet->setCellValue('H38', $ts_no);

        $sheet->setCellValue('H4', $tdate);
        $sheet->setCellValue('H39', $tdate);

        $sheet->setCellValue('A3', $summary->destination . "/" . Str::upper($branch->branch_desc));
        $sheet->setCellValue('A38', $summary->destination . "/" .  Str::upper($branch->branch_desc));

        $sheet->setCellValue('D3', $branch->branch_code);
        $sheet->setCellValue('D38', $branch->branch_code);


        $start = 8;

        // foreach ($items as $item) {
        //     $sheet->setCellValue('A' . $start, $item->final_qty);
        //     $sheet->setCellValue('B' . $start, $item->mcode);
        //     $sheet->setCellValue('C' . $start, $item->model_name);
        //     $sheet->setCellValue('F' . $start, $item->serial_item->serial_number);
        //     if ($item->final_qty >= 0) {
        //         $sheet->setCellValue('G' . $start, 'STS');
        //     } else if ($item->final_qty < 0) {
        //         $sheet->setCellValue('G' . $start, 'PULL OUT');
        //     }
        //     $start++;
        // }

        foreach ($items as $item) {
            $sheet->setCellValue('A' . $start, $item->final_qty);
            $sheet->setCellValue('B' . $start, $item->mcode);
            $sheet->setCellValue('C' . $start, $item->model_name);

            // Get all serial numbers
            $serialNumbers = $item->serial_item
                ->pluck('serial_number')
                ->implode(', ');

            $sheet->setCellValue('F' . $start, $serialNumbers);

            if ($item->final_qty >= 0) {
                $sheet->setCellValue('G' . $start, 'STS');
            } else {
                $sheet->setCellValue('G' . $start, 'PULL OUT');
            }

            $start++;
        }

        // foreach ($serialized as $serialized_rs) {
        //     $sheet->setCellValue('F' . $start, $serialized_rs->serial_number);
        //     $start++;
        // }


        $start2 = 43;
        // foreach ($items as $item) {
        //     $sheet->setCellValue('A' . $start2, $item->final_qty);
        //     $sheet->setCellValue('B' . $start2, $item->mcode);
        //     $sheet->setCellValue('C' . $start2, $item->model_name);
        //     if ($item->final_qty >= 0) {
        //         $sheet->setCellValue('G' . $start2, 'STS');
        //     } else if ($item->final_qty < 0) {
        //         $sheet->setCellValue('G' . $start2, 'PULL OUT');
        //     }
        //     $start2++;
        // }
        foreach ($items as $item) {
            $sheet->setCellValue('A' . $start2, $item->final_qty);
            $sheet->setCellValue('B' . $start2, $item->mcode);
            $sheet->setCellValue('C' . $start2, $item->model_name);

            // Get all serial numbers
            $serialNumbers = $item->serial_item
                ->pluck('serial_number')
                ->implode(', ');

            $sheet->setCellValue('F' . $start2, $serialNumbers);

            if ($item->final_qty >= 0) {
                $sheet->setCellValue('G' . $start2, 'STS');
            } else {
                $sheet->setCellValue('G' . $start2, 'PULL OUT');
            }

            $start2++;
        }

        $sheet->setCellValue('G26', 'RS#' . $rs_no);
        $sheet->setCellValue('G61', 'RS#' . $rs_no);

        $sheet->setCellValue('G25', $summary->source);
        $sheet->setCellValue('G60', $summary->source);

        $sheet->setCellValue('B28', $request->picked_by);
        $sheet->setCellValue('B63', $request->picked_by);


        $sheet->setCellValue('B30', $request->prepared_by);
        $sheet->setCellValue('B65', $request->prepared_by);

        $sheet->setCellValue('B32', $request->approved_by);
        $sheet->setCellValue('B67', $request->approved_by);

        $sheet->setCellValue('E28', $request->released_by);
        $sheet->setCellValue('E63', $request->released_by);

        $sheet->setCellValue('E32', $request->checked_by);
        $sheet->setCellValue('E67', $request->checked_by);

        $sheet->setCellValue('H28', $request->delivered_by);
        $sheet->setCellValue('H63', $request->delivered_by);

        $sheet->setCellValue('H32', $request->received_by);
        $sheet->setCellValue('H67', $request->received_by);

        $sheet->getStyle(
            $sheet->calculateWorksheetDimension()
        )->getFont()->setName('Arial Narrow');

        $sheet->getPageSetup()->setHorizontalCentered(true);

        $sheet->getPageMargins()
            ->setTop(0.25)      // in inches
            ->setRight(0.5)
            ->setBottom(0.5)
            ->setLeft(0.35);
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($destinationPath);

        $filename = 'TS_' . $ts_no . '.pdf';
        $outputDir = storage_path('app/public');
        $outputPath = $outputDir . DIRECTORY_SEPARATOR . $filename;

        $sofficePath = '"C:\Program Files\LibreOffice\program\soffice.exe"';

        $command = $sofficePath . ' --headless --convert-to pdf --outdir '
            . escapeshellarg($outputDir) . ' '
            . escapeshellarg($destinationPath);

        exec($command . ' 2>&1', $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($outputPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Conversion failed.',
                'debug' => $output,
            ], 500);
        }

        rename($outputPath, $outputPath);

        return response()->json([
            'success' => true,
            'message' => 'PDF generated successfully.',
            'url' => asset('storage/' . $filename),
        ]);
    }


    public function display_serialized_items(Request $request)
    {
        $serialized_items = RS_Serialized::where('rs_id', $request->rs_id1)
            ->where('rs_no', $request->rs_no1)
            ->where('mcode', $request->mcode)
            ->where('status', '1')
            ->get();

        return response()->json([
            'data' => $serialized_items
        ]);
    }

    // public function save_intransit_ts(Request $request)
    // {
    //     // dd($request->all());

    //     $ts_sum = TransferStockSummary::create([
    //         'rs_id'  => $request->rs_id,
    //         'rs_no'  => $request->rs_no,
    //         'date_process'  => $request->tdate,
    //         'ship_from'  => $request->tdate,
    //         'ship_to'  => $request->tdate,
    //         'doc_id'  => $request->tdate,
    //         'doc_ref'  => $request->tdate,
    //         'prepared_by'  => $request->tdate,
    //         'picked_by'  => $request->tdate,
    //         'packed_by'  => $request->tdate,
    //         'checked_by'  => $request->tdate,
    //         'released_by'  => $request->tdate,
    //         'delivered_by'  => $request->tdate,
    //         'received_by'  => $request->tdate,
    //         'ts_status'  => $request->tdate,
    //     ]);

    //     if ($ts_sum) {
    //         foreach ($rs_itemized as $rs_item) {
    //             $ts_item = TransferStockItemized::create([
    //                 'rs_id'  => $rs_item->rs_id,
    //                 'rs_no'  => $rs_item->rs_no,
    //                 'mcode'  => $rs_item->mcode,
    //                 'mname'  => $rs_item->model_name,
    //                 'free_guide'  => $rs_item->free_guide,
    //                 'qty'  => $rs_item->qty,
    //                 'final_qty'  => $rs_item->final_qty,
    //                 'unit_price'  => $rs_item->unit_price,
    //                 'srp'  => $rs_item->srp,
    //                 'lc'  => $rs_item->lc,
    //                 'wa'  => $rs_item->wa,
    //                 'ap'  => $rs_item->ap,
    //             ]);
    //         }
    //     }
    // }



    public function save_intransit_ts(Request $request)
    {
        $request->validate([
            'rs_id'            => 'required',
            'rs_no'            => 'required',
            'ts_no'            => 'required',
            'rs_itemized'      => 'required|array|min:1',
            'rs_itemized_data' => 'required|array|min:1',
        ]);

        // Source rows keyed by mcode, and the mcodes that were actually filled in
        $dataByMcode = collect($request->rs_itemized_data)->keyBy('mcode');
        $savedMcodes = collect($request->rs_itemized)->pluck('mcode')->all();

        $rs_serialize = RS_Serialized::where('status', '1')
            ->where('rs_id', $request->rs_id)
            ->where('rs_no', $request->rs_no)
            ->whereIn('mcode', $savedMcodes)
            ->get();

        DB::beginTransaction();

        try {

            $ts_sum = TransferStockSummary::create([
                'rs_id'        => $request->rs_id,
                'rs_no'        => $request->rs_no,
                'ts_no'        => $request->ts_no,
                'date_process' => $request->tdate,
                'ship_from'    => $request->source,
                'ship_to'      => $request->destination,
                'doc_id'       => $request->ts_no,
                'doc_ref'      => $request->doc_ref,
                'prepared_by'  => $request->prepared_by_id,
                'approved_by'  => $request->approved_by_id,
                'picked_by'    => $request->picked_by,
                'packed_by'    => $request->packed_by,
                'checked_by'   => $request->checked_by,
                'released_by'  => $request->released_by,
                'delivered_by' => $request->delivered_by,
                'received_by'  => $request->received_by,
                'remarks'      => $request->remarks,
                'ts_status'    => 'In Transit',
            ]);

            RS_Summary::where('status', '1')
                ->where('rs_type', 'TS')
                ->where('id', $request->rs_id)
                ->where('rs_no', $request->rs_no)
                ->update([
                    'rs_status' => 'Done TS',
                ]);

            foreach ($request->rs_itemized as $form) {

                $rs_item = $dataByMcode->get($form['mcode']);

                if (!$rs_item) {
                    continue; // no matching source row
                }

                // Skip blank final qty (server-side safety net)
                if (!isset($form['final_qty']) || trim($form['final_qty']) === '') {
                    continue;
                }

                TransferStockItemized::create([
                    'ts_id'      => $ts_sum->id,
                    'ts_no'      => $ts_sum->ts_no,
                    'rs_id'      => $rs_item['rs_id'],
                    'rs_no'      => $rs_item['rs_no'],
                    'mcode'      => $rs_item['mcode'],
                    'mname'      => $rs_item['model_name'],
                    'box_no'     => $form['box_no'] ?? null,
                    'free_guide' => $form['free_guide'] ?? $rs_item['free_guide'],
                    'qty'        => $form['qty'] ?? $rs_item['qty'],
                    'final_qty'  => $form['final_qty'],
                    'unit_price' => $form['unit_price'] ?? $rs_item['unit_price'],
                    'srp'        => $rs_item['srp'],
                    'lc'         => $rs_item['lc'],
                    'wa'         => $rs_item['wa'],
                    'ap'         => $rs_item['ap'],
                ]);
            }

            foreach ($rs_serialize as $serialized_rs) {
                TransferStockSerialized::create([
                    'ts_id'         => $ts_sum->id,
                    'ts_no'         => $ts_sum->ts_no,
                    'rs_no'         => $request->rs_no,
                    'rs_id'         => $request->rs_id,
                    'mcode'         => $serialized_rs['mcode'],
                    'serial_number' => $serialized_rs['serial_number'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transfer Stock successfully saved!'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function save_serialized(Request $request)
    {

        // dd($request->all());
        // return;
        $request->validate([
            'serialized_items' => 'required|array|min:1',
            'serialized_items.*.id' => 'nullable|integer',
            'serialized_items.*.rs_id' => 'required',
            'serialized_items.*.rs_no' => 'required',
            'serialized_items.*.mcode' => 'required',
            'serialized_items.*.final_qty' => 'required|integer|min:0',
            'serialized_items.*.serial_number' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            $items = $request->serialized_items;
            $firstItem = $items[0];

            // Update final quantity
            RS_Itemized::where('status', '1')
                ->where('rs_id', $firstItem['rs_id'])
                ->where('rs_no', $firstItem['rs_no'])
                ->where('mcode', $firstItem['mcode'])
                ->update([
                    'final_qty' => $firstItem['final_qty'],
                    'box_no' => $firstItem['box_no'],
                ]);

            // Deactivate all existing serialized records
            RS_Serialized::where('rs_id', $firstItem['rs_id'])
                ->where('rs_no', $firstItem['rs_no'])
                ->where('mcode', $firstItem['mcode'])
                ->where('status', '1')
                ->update([
                    'status' => '0',
                ]);

            // Save submitted serialized records
            foreach ($items as $item) {

                if (!empty($item['id'])) {

                    // Reactivate and update existing record
                    RS_Serialized::where('id', $item['id'])
                        ->where('rs_id', $item['rs_id'])
                        ->where('rs_no', $item['rs_no'])
                        ->where('mcode', $item['mcode'])
                        ->update([
                            'serial_number' => $item['serial_number'],
                            'status' => '1',
                        ]);
                } else {

                    // Insert new serialized record
                    RS_Serialized::create([
                        'rs_id' => $item['rs_id'],
                        'rs_no' => $item['rs_no'],
                        'mcode' => $item['mcode'],
                        'serial_number' => $item['serial_number'],
                        'status' => '1',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Serial numbers successfully saved!',
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to save serial numbers.',
                'error' => $e->getMessage()
            ], 500);
        }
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
            ->whereHas('itemSerialized', function ($query) {
                $query->where('status', '1')
                    ->whereColumn('transfer_stock_serializeds.mcode', 'transfer_stock_itemizeds.mcode');
            })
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
