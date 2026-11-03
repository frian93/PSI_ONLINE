<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ApproverLookup;
use App\Models\ApproverProcess;
use App\Models\Branches;
use App\Models\RS_Itemized;
use App\Models\RS_Serialized;
use App\Models\RS_Summary;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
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
        $rs_no = RS_Summary::select('rs_no')->where('rs_status', 'For TS')->get();
        $warehouse_emp = User::where('status', '1')
            ->where('role', '4')
            ->get();
        // return view('ts_form', [
        //     'rs_no' => $rs_no,
        // ]);

        return view('ts_form', compact(['rs_no', 'warehouse_emp']));
    }

    public function get_rs_data(Request $request)
    {
        $rs_no = $request->rs_no;
        $rs_summary = RS_Summary::where('rs_no', $rs_no)->first();
        $rs_itemized = RS_Itemized::where('rs_no', $rs_no)->get();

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

        $approver_id = ApproverProcess::where('status', '1')
            ->where('approver_status', 'approved')
            ->where('request_id', $rs_summary->id)
            ->where('request_type', 'TS')->first();

        $approver_details = User::where('id', $approver_id->approver_id)->first();

        return response()->json([
            'rs_data' => $rs_summary,
            'rs_itemized' => $rs_itemized,
            // 'prep_by' => $prep_by,
            'approved_by' =>  $approver_details->name,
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
        // $serialized_items = RS_Serialized::where('mcode', $request->mcode)
        //     ->where('rs_no', $request->rs_no)
        //     ->get();

        $serialized_items = RS_Itemized::where('mcode',  $request->mcode)
            ->where('rs_id',  $request->rs_id1)
            ->where('rs_no',  $request->rs_no1)
            ->where('status',  '1')
            ->get();

        // dd($serialized_items);

        return DataTables::of($serialized_items)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('serial_number', function ($row) {
                return $row->serial_number;
            })
            ->make(true);
    }

    // public function print($ts_no)
    // {
    //     $templatePath = storage_path('app/public/ts_template.xlsx');
    //     $outputDir = storage_path('app/public/generated');

    //     if (!file_exists($outputDir)) {
    //         mkdir($outputDir, 0775, true);
    //     }

    //     $pdfPath = $outputDir . '/ts_template.pdf';

    //     if (!file_exists($pdfPath)) {
    //         abort(500, 'PDF conversion failed');
    //     }

    //     return response()->file($pdfPath, [
    //         'Content-Type' => 'application/pdf',
    //         'Content-Disposition' => 'inline; filename="ts_template.pdf"',
    //         'Cache-Control' => 'no-store, no-cache, must-revalidate',
    //     ]);
    // }

    public function save_intransit_ts(Request $request)
    {
        dd($request->all());
    }

    public function save_serialized(Request $request)
    {
        $request->validate([
            'serialized_items' => 'required|array',
            'serialized_items.*.rs_id' => 'required',
            'serialized_items.*.rs_no' => 'required',
            'serialized_items.*.mcode' => 'required',
            'serialized_items.*.serial_number' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            foreach ($request->serialized_items as $item) {

                RS_Serialized::updateOrCreate(
                    [
                        'rs_id' => $item['rs_id'],
                        'rs_no' => $item['rs_no'],
                        'mcode' => $item['mcode'],
                    ],
                    [
                        'serial_number' => $item['serial_number'],
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Serial numbers successfully saved!'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to save serial numbers.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
