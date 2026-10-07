<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrders;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class POController extends Controller
{
    //
    public function show_po_page()
    {
        return view('lists.purchase_order');
    }

    public function upload_po_file(Request $request)
    {
        $request->validate([
            'po_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $file = $request->file('po_file');


        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getSheet(0); // <-- index-based, not getSheetByName

        $lastRow = $sheet->getHighestRow();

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

        $po_values = [];

        for ($row = 2; $row <= $lastRow; $row++) {
            $rowData = [];

            foreach ($columnMap as $col => $field) {
                $value = $sheet->getCell($col . $row)->getCalculatedValue();

                if ($field === 'po_date' && !empty($value)) {
                    $value = \Carbon\Carbon::parse($value)->format('Y-m-d');
                }

                $rowData[$field] = $value;
            }

            if (empty(array_filter($rowData))) {
                continue;
            }

            $rowData['created_at'] = now();
            $rowData['updated_at'] = now();

            $po_values[] = $rowData;
        }

        // Insert in batches of 500 rows instead of all at once
        PurchaseOrder::insert($po_values);
    }
}
