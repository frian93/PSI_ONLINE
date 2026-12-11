<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\IOFactory;

class POController extends Controller
{
    //
    public function show_po_page()
    {
        return view('lists.purchase_order', [
            'branches' => Branches::where('status', 'Open')->orderBy('branch_name')->get(['branch_name', 'branch_desc']),
        ]);
    }

    public function upload_po_file(Request $request)
    {
        $request->validate([
            'po_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $columnMap = [
            'A' => 'des',
            'B' => 'arrv',
            'C' => 'supp',
            'D' => 'mcode',
            'E' => 'mname',
            'F' => 'rem',
            'G' => 'po#',
            'H' => 'po_date',
            'I' => 'freebie_guide',
            'J' => 'plfob',
            'K' => 'lastfob',
            'L' => 'last_cost',
            'M' => 'poq',
            'N' => 'cfrm',
            'O' => 'rcvg_bb',
            'P' => 'rcvg_qty',
            'Q' => 'rcvg_eb',
            'R' => 'back',
            'T' => 'ufob_orig'
        ];

        try {
            $spreadsheet = IOFactory::load($request->file('po_file')->getPathname());
            $sheetCounts = [];

            DB::transaction(function () use ($spreadsheet, $columnMap, &$sheetCounts) {
                $rows = [];

                foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
                    $sheetName = trim($sheet->getTitle());
                    $sheetRows = 0;

                    for ($row = 2, $lastRow = $sheet->getHighestDataRow(); $row <= $lastRow; $row++) {
                        $rowData = [];

                        foreach ($columnMap as $column => $field) {
                            $cell = $sheet->getCell($column . $row);
                            $value = $cell->getCalculatedValue();

                            if ($field === 'po_date' && $value !== null && $value !== '') {
                                if (ExcelDate::isDateTime($cell) && is_numeric($value)) {
                                    $value = ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
                                } else {
                                    try {
                                        $value = \Carbon\Carbon::parse($value)->format('Y-m-d');
                                    } catch (\Throwable $exception) {
                                        // Keep the original cell value if it cannot be parsed as a date.
                                    }
                                }
                            }

                            $rowData[$field] = $value === '' ? null : $value;
                        }

                        if (!array_filter($rowData, fn ($value) => $value !== null && $value !== '')) {
                            continue;
                        }

                        $rowData['po_under'] = $sheetName;
                        $rowData['created_at'] = now();
                        $rowData['updated_at'] = now();
                        $rows[] = $rowData;
                        $sheetRows++;

                        if (count($rows) >= 500) {
                            DB::table('purchase_orders')->insert($rows);
                            $rows = [];
                        }
                    }

                    $sheetCounts[$sheetName] = $sheetRows;
                }

                if ($rows !== []) {
                    DB::table('purchase_orders')->insert($rows);
                }
            });

            return response()->json([
                'message' => 'PO workbook imported successfully.',
                'total' => array_sum($sheetCounts),
                'sheets' => $sheetCounts,
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'The PO workbook could not be imported. Check that it uses the expected layout.',
            ], 422);
        }
    }
}
