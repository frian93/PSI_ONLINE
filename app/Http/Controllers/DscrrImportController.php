<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use App\Models\DSCRRCollection;
use App\Models\DSCRRItemized;
use App\Models\DSCRRSummary;
use App\Models\DSCRRTransaction;
use App\Models\UploadedBranch1;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DscrrImportController extends Controller
{
    public function upload(Request $request)
    {
        $is_valid_dscrr_file = true;
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        $spreadsheet = IOFactory::load($request->file('file')->getRealPath());

        $sheet = null;
        foreach ($spreadsheet->getSheetNames() as $name) {
            if (str_starts_with(strtoupper($name), 'DSCRR')) {
                $sheet = $spreadsheet->getSheetByName($name);
                break;
            }
        }

        if (!$sheet) {
            $is_valid_dscrr_file = false;
            return back()->withErrors(['file' => 'Could not find a DSCRR sheet in this file.']);
        }
        $get_branch_code = $sheet->getCell("AR5")->getFormattedValue();

        $get_branch = Branches::where('branch_code', $get_branch_code)->first();


        $dscrr_date = $sheet->getCell("AT5")->getFormattedValue();
        $transaction_date = Carbon::createFromFormat('m/d/Y', $dscrr_date)
            ->format('Y-m-d');
        $uploaded_by = Auth::user()->name;

        $check_uploaded_branch = UploadedBranch1::where([
            'transaction_date' => $transaction_date,
            'branch' => $get_branch->branch_name
        ])->get();

        $is_dscrr_exists = $check_uploaded_branch->count() > 0;

        // if ($is_dscrr_exists) {
        //     UploadedBranch1::where([
        //         'transaction_date' => $transaction_date,
        //         'branch' => $get_branch->branch_name
        //     ])->delete();
        // }

        if ($is_dscrr_exists) {
            UploadedBranch1::where([
                'transaction_date' => $transaction_date,
                'branch' => $get_branch->branch_name
            ])->update([
                'status' => '0'
            ]);
        }
        UploadedBranch1::create([
            'transaction_date' =>  $transaction_date,
            'branch' => $get_branch->branch_name,
            'uploaded_by' => $uploaded_by,
        ]);

        return response()->json([
            'success' => true,
            'is_dscrr_exists' => $is_dscrr_exists
        ]);

        // $highestRow = $sheet->getHighestDataRow();
        // $now        = \Carbon\Carbon::now('Asia/Manila'); // computed once, not per row
        // $itemRows        = [];
        // $transactionRows = [];
        // $collectionRows = [];

        // // Only needed for AS=5 (FREE rows inherit doc_type/doc_no from the SI row above them)
        // $currentDocType = null;
        // $currentDocNo   = null;




        // for ($row = 1; $row <= $highestRow; $row++) {
        //     $flag = (int) $sheet->getCell("AS{$row}")->getCalculatedValue(); // cast to int!

        //     if ($flag === 5) {
        //         $docType   = $sheet->getCell("A{$row}")->getCalculatedValue();
        //         $docNo     = $sheet->getCell("B{$row}")->getCalculatedValue();
        //         $modelName = $sheet->getCell("P{$row}")->getCalculatedValue();

        //         if (filled($docType) || filled($docNo)) {
        //             $currentDocType = $docType;
        //             $currentDocNo   = $docNo;
        //         }

        //         if (blank($modelName) || (blank($currentDocType) && blank($currentDocNo))) {
        //             continue;
        //         }

        //         $itemRows[] = [
        //             'doc_type'      => $currentDocType,
        //             'doc_no'        => $currentDocNo,
        //             'reference'     => $sheet->getCell("C{$row}")->getCalculatedValue(),
        //             'customer_name' => $sheet->getCell("I{$row}")->getCalculatedValue(),
        //             'remarks'       => $sheet->getCell("L{$row}")->getCalculatedValue(),
        //             'qty'           => $sheet->getCell("N{$row}")->getCalculatedValue(),
        //             'model_name'    => $modelName,
        //             'bundle_guide'  => $sheet->getCell("V{$row}")->getCalculatedValue(),
        //             'srp'           => $sheet->getCell("Z{$row}")->getCalculatedValue(),
        //             'auth'          => $sheet->getCell("AC{$row}")->getCalculatedValue(),
        //             'final'         => $sheet->getCell("AF{$row}")->getCalculatedValue(),
        //             'up'            => $sheet->getCell("AG{$row}")->getCalculatedValue(),
        //             'inv_amount'    => $sheet->getCell("AH{$row}")->getCalculatedValue(),
        //             'claimable'     => $sheet->getCell("AI{$row}")->getCalculatedValue(),
        //             'terms'         => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
        //             'u_inc'         => $sheet->getCell("AM{$row}")->getCalculatedValue(),
        //             'inc_r'         => $sheet->getCell("AN{$row}")->getCalculatedValue(),
        //             'prep_by'       => $sheet->getCell("AO{$row}")->getCalculatedValue(),
        //             'coor'          => $sheet->getCell("AP{$row}")->getCalculatedValue(),
        //             'column_AT'     => $sheet->getCell("AT{$row}")->getCalculatedValue(),
        //             'column_AU'     => $sheet->getCell("AU{$row}")->getCalculatedValue(),
        //             'column_AV'     => $sheet->getCell("AV{$row}")->getCalculatedValue(),
        //             'column_AW'     => $sheet->getCell("AW{$row}")->getCalculatedValue(),
        //             'column_AX'     => $sheet->getCell("AX{$row}")->getCalculatedValue(),
        //             'column_AY'     => $sheet->getCell("AY{$row}")->getCalculatedValue(),
        //             'column_AZ'     => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
        //             'status'        => '1',
        //             'created_at'    => $now,
        //             'updated_at'    => $now,
        //         ];

        //         continue;
        //     }

        //     if ($flag === 3) {
        //         $docType   = $sheet->getCell("A{$row}")->getCalculatedValue();
        //         $docNo     = $sheet->getCell("B{$row}")->getCalculatedValue();

        //         // checker if has SI
        //         if (filled($docType) || filled($docNo)) {
        //             $currentDocType = $docType;
        //             $currentDocNo   = $docNo;
        //         }
        //         // Only real SI rows count — rejects the "DOC.#" totals row and anything else
        //         if (strtoupper(trim((string) $docType)) !== 'SI' || blank($docNo)) {
        //             continue;
        //         }
        //         // No carry-forward needed — every AS=3 row is complete on its own.
        //         // Read doc_type/doc_no locally, don't touch $currentDocType/$currentDocNo.
        //         $rawDate = $sheet->getCell("AQ{$row}")->getCalculatedValue();

        //         $transactionRows[] = [
        //             'doc_type'         => $sheet->getCell("A{$row}")->getCalculatedValue(),
        //             'doc_no'           => $sheet->getCell("B{$row}")->getCalculatedValue(),
        //             'customer_name'    => $sheet->getCell("C{$row}")->getCalculatedValue(),
        //             'qty'              => $sheet->getCell("G{$row}")->getCalculatedValue(),
        //             'auth'             => $sheet->getCell("I{$row}")->getCalculatedValue(),
        //             'final'            => $sheet->getCell("K{$row}")->getCalculatedValue(), // was L — fixed
        //             'approval'         => $sheet->getCell("N{$row}")->getCalculatedValue(),
        //             'vat_r'            => $sheet->getCell("Q{$row}")->getCalculatedValue(),
        //             'vat'              => $sheet->getCell("R{$row}")->getCalculatedValue(),
        //             'inv_amt'          => $sheet->getCell("T{$row}")->getCalculatedValue(),
        //             'cash'             => $sheet->getCell("W{$row}")->getCalculatedValue(),
        //             'cheque'           => $sheet->getCell("Y{$row}")->getCalculatedValue(),
        //             'credit'           => $sheet->getCell("AA{$row}")->getCalculatedValue(),
        //             'ttl_pay'          => $sheet->getCell("AF{$row}")->getCalculatedValue(),
        //             'unsettled'        => $sheet->getCell("AG{$row}")->getCalculatedValue(),
        //             'sur_charge'       => $sheet->getCell("AH{$row}")->getCalculatedValue(),
        //             'claimable'        => $sheet->getCell("AI{$row}")->getCalculatedValue(),
        //             'net'              => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
        //             'vas'              => $sheet->getCell("AK{$row}")->getCalculatedValue(),
        //             'vai'              => $sheet->getCell("AL{$row}")->getCalculatedValue(),
        //             'u_inc'            => $sheet->getCell("AM{$row}")->getCalculatedValue(),
        //             'inc_r'            => $sheet->getCell("AN{$row}")->getCalculatedValue(),
        //             'ttl_inc'          => $sheet->getCell("AO{$row}")->getCalculatedValue(),
        //             'coor'             => $sheet->getCell("AP{$row}")->getCalculatedValue(),
        //             'transaction_date' => $rawDate
        //                 ? \Carbon\Carbon::createFromFormat('m/d/Y', $rawDate)->format('Y-m-d')
        //                 : null,
        //             'column_AR'        => $sheet->getCell("AR{$row}")->getCalculatedValue(),
        //             'column_AS'        => $sheet->getCell("AS{$row}")->getCalculatedValue(),
        //             'column_AT'        => $sheet->getCell("AT{$row}")->getCalculatedValue(),
        //             'column_AU'        => $sheet->getCell("AU{$row}")->getCalculatedValue(),
        //             'column_AV'        => $sheet->getCell("AV{$row}")->getCalculatedValue(),
        //             'column_AW'        => $sheet->getCell("AW{$row}")->getCalculatedValue(),
        //             'column_AX'        => $sheet->getCell("AX{$row}")->getCalculatedValue(),
        //             'column_AY'        => $sheet->getCell("AY{$row}")->getCalculatedValue(),
        //             'column_AZ'        => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
        //             'status'           => '1',
        //             'created_at'       => $now,
        //             'updated_at'       => $now,
        //         ];

        //         continue;
        //     }

        //     if ($flag === 4) {
        //         $docType = $sheet->getCell("A{$row}")->getCalculatedValue();
        //         $docNo   = $sheet->getCell("B{$row}")->getCalculatedValue();

        //         // Same safety net as the transaction section — only real SI rows count
        //         if (strtoupper(trim((string) $docType)) !== 'SI' || blank($docNo)) {
        //             continue;
        //         }

        //         $rawDate = $sheet->getCell("AQ{$row}")->getCalculatedValue();

        //         $collectionRows[] = [
        //             'doc_type'         => $docType,
        //             'doc_no'           => $docNo,
        //             'customer_name'    => $sheet->getCell("C{$row}")->getCalculatedValue(),
        //             'charge_to'        => $sheet->getCell("H{$row}")->getCalculatedValue(),
        //             'remarks'          => $sheet->getCell("L{$row}")->getCalculatedValue(),
        //             'terms'            => $sheet->getCell("T{$row}")->getCalculatedValue(),
        //             'cash'             => $sheet->getCell("W{$row}")->getCalculatedValue(),
        //             'cheque'           => $sheet->getCell("Y{$row}")->getCalculatedValue(),
        //             'credit'           => $sheet->getCell("AA{$row}")->getCalculatedValue(),
        //             'ttl_pay'          => $sheet->getCell("AF{$row}")->getCalculatedValue(),
        //             'sur_charge'       => $sheet->getCell("AH{$row}")->getCalculatedValue(),
        //             'f'                => $sheet->getCell("AI{$row}")->getCalculatedValue(),
        //             'net_dm'           => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
        //             'remarks1'         => $sheet->getCell("AK{$row}")->getCalculatedValue(),
        //             'collection_date'  => $rawDate
        //                 ? \Carbon\Carbon::createFromFormat('m/d/Y', $rawDate)->format('Y-m-d')
        //                 : null,
        //             'column_AR'        => $sheet->getCell("AR{$row}")->getCalculatedValue(),
        //             'column_AS'        => $sheet->getCell("AS{$row}")->getCalculatedValue(),
        //             'column_AT'        => $sheet->getCell("AT{$row}")->getCalculatedValue(),
        //             'column_AU'        => $sheet->getCell("AU{$row}")->getCalculatedValue(),
        //             'column_AV'        => $sheet->getCell("AV{$row}")->getCalculatedValue(),
        //             'column_AW'        => $sheet->getCell("AW{$row}")->getCalculatedValue(),
        //             'column_AX'        => $sheet->getCell("AX{$row}")->getCalculatedValue(),
        //             'column_AY'        => $sheet->getCell("AY{$row}")->getCalculatedValue(),
        //             'column_AZ'        => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
        //             'status'           => '1',
        //             'created_at'       => $now,
        //             'updated_at'       => $now,
        //         ];

        //         continue;
        //     }
        // }



        // // if (empty($itemRows) && empty($transactionRows) && empty($collectionRows)) {
        // //     return back()->withErrors(['file' => 'No itemized, transaction, or collection rows found in this file.']);
        // // }

        // foreach (array_chunk($itemRows, 500) as $chunk) {
        //     DSCRRItemized::insert($chunk);
        // }

        // foreach (array_chunk($transactionRows, 500) as $chunk) {
        //     DSCRRTransaction::insert($chunk);
        // }

        // foreach (array_chunk($collectionRows, 500) as $chunk) {
        //     DSCRRCollection::insert($chunk);
        // }

        // // return back()->with(
        // //     'success',
        // //     count($itemRows) . ' itemized rows, ' . count($transactionRows) . ' transaction rows, and ' . count($collectionRows) . ' collection rows uploaded.'
        // // );
        // if ($is_valid_dscrr_file) {
        //     return response()->json([
        //         'success' => true,
        //         'message' => 'File uploaded successfully!'
        //     ]);
        // } else {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Invalid DSCRR file!'
        //     ]);
        // }
    }

    public function insert_dscrr_data(Request $request)
    {
        $is_valid_dscrr_file = true;
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        $spreadsheet = IOFactory::load($request->file('file')->getRealPath());

        $sheet = null;
        foreach ($spreadsheet->getSheetNames() as $name) {
            if (str_starts_with(strtoupper($name), 'DSCRR')) {
                $sheet = $spreadsheet->getSheetByName($name);
                break;
            }
        }

        if (!$sheet) {
            $is_valid_dscrr_file = false;
            return back()->withErrors(['file' => 'Could not find a DSCRR sheet in this file.']);
        }
        $get_branch_code = $sheet->getCell("AR5")->getFormattedValue();
        $dscrr_date = date('Y-m-d', strtotime($sheet->getCell("AT5")->getFormattedValue()));
        $highestRow = $sheet->getHighestDataRow();
        $now        = \Carbon\Carbon::now('Asia/Manila'); // computed once, not per row
        $itemRows        = [];
        $transactionRows = [];
        $collectionRows = [];

        // Only needed for AS=5 (FREE rows inherit doc_type/doc_no from the SI row above them)
        $currentDocType = null;
        $currentDocNo   = null;




        for ($row = 1; $row <= $highestRow; $row++) {
            $flag = (int) $sheet->getCell("AS{$row}")->getCalculatedValue(); // cast to int!

            if ($flag === 5) {
                $docType   = $sheet->getCell("A{$row}")->getCalculatedValue();
                $docNo     = $sheet->getCell("B{$row}")->getCalculatedValue();
                $modelName = $sheet->getCell("P{$row}")->getCalculatedValue();

                if (filled($docType) || filled($docNo)) {
                    $currentDocType = $docType;
                    $currentDocNo   = $docNo;
                }

                if (blank($modelName) || (blank($currentDocType) && blank($currentDocNo))) {
                    continue;
                }

                $itemRows[] = [
                    'doc_type'      => $currentDocType,
                    'doc_no'        => $currentDocNo,
                    'reference'     => $sheet->getCell("C{$row}")->getCalculatedValue(),
                    'customer_name' => $sheet->getCell("I{$row}")->getCalculatedValue(),
                    'remarks'       => $sheet->getCell("L{$row}")->getCalculatedValue(),
                    'qty'           => $sheet->getCell("N{$row}")->getCalculatedValue(),
                    'model_name'    => $modelName,
                    'bundle_guide'  => $sheet->getCell("V{$row}")->getCalculatedValue(),
                    'srp'           => $sheet->getCell("Z{$row}")->getCalculatedValue(),
                    'auth'          => $sheet->getCell("AC{$row}")->getCalculatedValue(),
                    'final'         => $sheet->getCell("AF{$row}")->getCalculatedValue(),
                    'up'            => $sheet->getCell("AG{$row}")->getCalculatedValue(),
                    'inv_amount'    => $sheet->getCell("AH{$row}")->getCalculatedValue(),
                    'claimable'     => $sheet->getCell("AI{$row}")->getCalculatedValue(),
                    'terms'         => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
                    'mcode'         => $sheet->getCell("AK{$row}")->getCalculatedValue(),
                    'u_inc'         => $sheet->getCell("AM{$row}")->getCalculatedValue(),
                    'inc_r'         => $sheet->getCell("AN{$row}")->getCalculatedValue(),
                    'prep_by'       => $sheet->getCell("AO{$row}")->getCalculatedValue(),
                    'coor'          => $sheet->getCell("AP{$row}")->getCalculatedValue(),
                    'column_AT'     => $sheet->getCell("AT{$row}")->getCalculatedValue(),
                    'column_AU'     => $sheet->getCell("AU{$row}")->getCalculatedValue(),
                    'column_AV'     => $sheet->getCell("AV{$row}")->getCalculatedValue(),
                    'column_AW'     => $sheet->getCell("AW{$row}")->getCalculatedValue(),
                    'column_AX'     => $sheet->getCell("AX{$row}")->getCalculatedValue(),
                    'column_AY'     => $sheet->getCell("AY{$row}")->getCalculatedValue(),
                    'column_AZ'     => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
                    'status'        => '1',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];

                continue;
            }

            if ($flag === 3) {
                $docType   = $sheet->getCell("A{$row}")->getCalculatedValue();
                $docNo     = $sheet->getCell("B{$row}")->getCalculatedValue();

                // checker if has SI
                if (filled($docType) || filled($docNo)) {
                    $currentDocType = $docType;
                    $currentDocNo   = $docNo;
                }
                // Only real SI rows count — rejects the "DOC.#" totals row and anything else
                if (strtoupper(trim((string) $docType)) !== 'SI' || blank($docNo)) {
                    continue;
                }
                // No carry-forward needed — every AS=3 row is complete on its own.
                // Read doc_type/doc_no locally, don't touch $currentDocType/$currentDocNo.
                $rawDate = $sheet->getCell("AQ{$row}")->getCalculatedValue();

                $transactionRows[] = [
                    'doc_type'         => $sheet->getCell("A{$row}")->getCalculatedValue(),
                    'doc_no'           => $sheet->getCell("B{$row}")->getCalculatedValue(),
                    'customer_name'    => $sheet->getCell("C{$row}")->getCalculatedValue(),
                    'qty'              => $sheet->getCell("G{$row}")->getCalculatedValue(),
                    'auth'             => $sheet->getCell("I{$row}")->getCalculatedValue(),
                    'final'            => $sheet->getCell("K{$row}")->getCalculatedValue(), // was L — fixed
                    'approval'         => $sheet->getCell("N{$row}")->getCalculatedValue(),
                    'vat_r'            => $sheet->getCell("Q{$row}")->getCalculatedValue(),
                    'vat'              => $sheet->getCell("R{$row}")->getCalculatedValue(),
                    'inv_amt'          => $sheet->getCell("T{$row}")->getCalculatedValue(),
                    'cash'             => $sheet->getCell("W{$row}")->getCalculatedValue(),
                    'cheque'           => $sheet->getCell("Y{$row}")->getCalculatedValue(),
                    'credit'           => $sheet->getCell("AA{$row}")->getCalculatedValue(),
                    'ttl_pay'          => $sheet->getCell("AF{$row}")->getCalculatedValue(),
                    'unsettled'        => $sheet->getCell("AG{$row}")->getCalculatedValue(),
                    'sur_charge'       => $sheet->getCell("AH{$row}")->getCalculatedValue(),
                    'claimable'        => $sheet->getCell("AI{$row}")->getCalculatedValue(),
                    'net'              => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
                    'vas'              => $sheet->getCell("AK{$row}")->getCalculatedValue(),
                    'vai'              => $sheet->getCell("AL{$row}")->getCalculatedValue(),
                    'u_inc'            => $sheet->getCell("AM{$row}")->getCalculatedValue(),
                    'inc_r'            => $sheet->getCell("AN{$row}")->getCalculatedValue(),
                    'ttl_inc'          => $sheet->getCell("AO{$row}")->getCalculatedValue(),
                    'coor'             => $sheet->getCell("AP{$row}")->getCalculatedValue(),
                    'transaction_date' => $rawDate
                        ? \Carbon\Carbon::createFromFormat('m/d/Y', $rawDate)->format('Y-m-d')
                        : null,
                    'column_AR'        => $sheet->getCell("AR{$row}")->getCalculatedValue(),
                    'column_AS'        => $sheet->getCell("AS{$row}")->getCalculatedValue(),
                    'column_AT'        => $sheet->getCell("AT{$row}")->getCalculatedValue(),
                    'column_AU'        => $sheet->getCell("AU{$row}")->getCalculatedValue(),
                    'column_AV'        => $sheet->getCell("AV{$row}")->getCalculatedValue(),
                    'column_AW'        => $sheet->getCell("AW{$row}")->getCalculatedValue(),
                    'column_AX'        => $sheet->getCell("AX{$row}")->getCalculatedValue(),
                    'column_AY'        => $sheet->getCell("AY{$row}")->getCalculatedValue(),
                    'column_AZ'        => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
                    'status'           => '1',
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];

                continue;
            }

            if ($flag === 4) {
                $docType = $sheet->getCell("A{$row}")->getCalculatedValue();
                $docNo   = $sheet->getCell("B{$row}")->getCalculatedValue();

                // Same safety net as the transaction section — only real SI rows count
                if (strtoupper(trim((string) $docType)) !== 'SI' || blank($docNo)) {
                    continue;
                }

                $rawDate = $sheet->getCell("AQ{$row}")->getCalculatedValue();

                $collectionRows[] = [
                    'doc_type'         => $docType,
                    'doc_no'           => $docNo,
                    'customer_name'    => $sheet->getCell("C{$row}")->getCalculatedValue(),
                    'charge_to'        => $sheet->getCell("H{$row}")->getCalculatedValue(),
                    'remarks'          => $sheet->getCell("L{$row}")->getCalculatedValue(),
                    'terms'            => $sheet->getCell("T{$row}")->getCalculatedValue(),
                    'cash'             => $sheet->getCell("W{$row}")->getCalculatedValue(),
                    'cheque'           => $sheet->getCell("Y{$row}")->getCalculatedValue(),
                    'credit'           => $sheet->getCell("AA{$row}")->getCalculatedValue(),
                    'ttl_pay'          => $sheet->getCell("AF{$row}")->getCalculatedValue(),
                    'sur_charge'       => $sheet->getCell("AH{$row}")->getCalculatedValue(),
                    'f'                => $sheet->getCell("AI{$row}")->getCalculatedValue(),
                    'net_dm'           => $sheet->getCell("AJ{$row}")->getCalculatedValue(),
                    'remarks1'         => $sheet->getCell("AK{$row}")->getCalculatedValue(),
                    'collection_date'  => $rawDate
                        ? \Carbon\Carbon::createFromFormat('m/d/Y', $rawDate)->format('Y-m-d')
                        : null,
                    'column_AR'        => $sheet->getCell("AR{$row}")->getCalculatedValue(),
                    'column_AS'        => $sheet->getCell("AS{$row}")->getCalculatedValue(),
                    'column_AT'        => $sheet->getCell("AT{$row}")->getCalculatedValue(),
                    'column_AU'        => $sheet->getCell("AU{$row}")->getCalculatedValue(),
                    'column_AV'        => $sheet->getCell("AV{$row}")->getCalculatedValue(),
                    'column_AW'        => $sheet->getCell("AW{$row}")->getCalculatedValue(),
                    'column_AX'        => $sheet->getCell("AX{$row}")->getCalculatedValue(),
                    'column_AY'        => $sheet->getCell("AY{$row}")->getCalculatedValue(),
                    'column_AZ'        => $sheet->getCell("AZ{$row}")->getCalculatedValue(),
                    'status'           => '1',
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];

                continue;
            }
        }

        $check_transaction = DSCRRTransaction::where([
            'column_AR' => $get_branch_code,
            'transaction_date' => $dscrr_date,
        ])->get();

        $has_value = $check_transaction->count() > 0;
        if ($has_value) {
            $get_doc_type = $check_transaction->pluck('doc_type', 'doc_no')->toArray();
            $dscrr_items = DSCRRItemized::whereIn('doc_no', array_keys($get_doc_type))
                ->whereIn('doc_type', array_values($get_doc_type))
                ->where('status', 1)
                ->update([
                    'status' => 0
                ]);
        }








        // if (empty($itemRows) && empty($transactionRows) && empty($collectionRows)) {
        //     return back()->withErrors(['file' => 'No itemized, transaction, or collection rows found in this file.']);
        // }

        foreach (array_chunk($itemRows, 500) as $chunk) {
            DSCRRItemized::insert($chunk);
        }

        foreach (array_chunk($transactionRows, 500) as $chunk) {
            DSCRRTransaction::insert($chunk);
        }

        foreach (array_chunk($collectionRows, 500) as $chunk) {
            DSCRRCollection::insert($chunk);
        }

        // return back()->with(
        //     'success',
        //     count($itemRows) . ' itemized rows, ' . count($transactionRows) . ' transaction rows, and ' . count($collectionRows) . ' collection rows uploaded.'
        // );
        if ($is_valid_dscrr_file) {
            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully!'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid DSCRR file!'
            ]);
        }
    }
}
