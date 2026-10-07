<?php

namespace App\Http\Controllers;

use App\Models\PriceList;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PriceListController extends Controller
{
    //
    public function show_pricelist()
    {
        return view('lists.price_list');
    }

    public function upload_pricelist(Request $request)
    {
        $request->validate([
            'pricelist_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $file = $request->file('pricelist_file');

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getSheet(0); // <-- index-based, not getSheetByName

        $lastRow = $sheet->getHighestRow();

        $columnMap = [
            'A' => 'code',
            'B' => 'lcdp',
            'C' => 'prod_brand',
            'D' => 'prod_n',
            'E' => 'prod_d',
            'F' => 'v_item_d',
            'G' => 'free',
            'H' => 'regular',
            'I' => 'srp',
            'J' => 'lsrp',
            'K' => 'srp+gsa',
            'L' => 'lc',
            'M' => 'lc+auth_gsa',
            'N' => 'final_auth',
            'O' => 'unit',
            'P' => 'rate',
            'Q' => 'avail',
            'R' => 'term',
            'S' => 'termper',
            'T' => 'appv_net',
            'U' => 'prod_cn',
            'W' => 'prod_cr',
            'X' => 'cate_n',
            'Y' => 'sprd',
            'Z' => 'act',
            'AA' => 'po',
            'AB' => 'statrem',
            'AC' => 'attn',
            'AD' => 'inv_lv',
            'AE' => 'pi_imp_lv',
            'AF' => 'pc_ii',
            'AG' => 'compat',
            'AH' => 'pc_pn',
            'AI' => 'avail_ncr',
            'AJ' => 'avail_lv',
            'AK' => 'avail_min',
            'AL' => 'wa',
            'AM' => 'wq'

        ];

        $pricelist_values = [];

        for ($row = 8; $row <= $lastRow; $row++) {
            $rowData = [];

            foreach ($columnMap as $col => $field) {
                $rowData[$field] = $sheet->getCell($col . $row)->getValue();
            }

            if (empty(array_filter($rowData))) {
                continue;
            }

            $rowData['created_at'] = now();
            $rowData['updated_at'] = now();

            $pricelist_values[] = $rowData;
        }

        $check_num_of_rows = PriceList::count();
        if ($check_num_of_rows > 0) {
            PriceList::truncate();
        }

        // Insert in batches of 500 rows instead of all at once
        foreach (array_chunk($pricelist_values, 500) as $chunk) {
            PriceList::insert($chunk);
        }
    }
}
