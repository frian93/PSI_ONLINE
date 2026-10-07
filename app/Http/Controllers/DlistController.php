<?php

namespace App\Http\Controllers;

use App\Models\Dlist;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yajra\DataTables\Facades\DataTables;

class DlistController extends Controller
{


    public function show_dlist_uploader()
    {
        return view('lists.dlist_uploader');
    }
    

    public function get_dlist_data()
    {
        $data = Dlist::all();
        return DataTables::of($data)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('code', function ($row) {
                return $row->code;
            })
            ->addColumn('newcode', function ($row) {
                return $row->newcode;
            })
            ->addColumn('brand', function ($row) {
                return $row->brand;
            })
            ->addColumn('model_name', function ($row) {
                return $row->model_name;
            })
            ->addColumn('free_guide', function ($row) {
                return $row->free_guide;
            })
            ->addColumn('rp', function ($row) {
                return $row->rp;
            })
            ->addColumn('srp', function ($row) {
                return $row->srp;
            })
            ->addColumn('lc', function ($row) {
                return $row->lc;
            })
            ->addColumn('wa', function ($row) {
                return $row->wa;
            })
            ->addColumn('ap', function ($row) {
                return $row->ap;
            })
            ->addColumn('plfob', function ($row) {
                return $row->plfob;
            })
            ->addColumn('plfobvat', function ($row) {
                return $row->plfobvat;
            })
            ->addColumn('dp', function ($row) {
                return $row->dp;
            })
            ->addColumn('ps', function ($row) {
                return $row->ps;
            })
            ->addColumn('po', function ($row) {
                return $row->po;
            })
            ->addColumn('lv', function ($row) {
                return $row->lv;
            })
            ->addColumn('wh', function ($row) {
                return $row->wh;
            })
            ->addColumn('ply', function ($row) {
                return $row->ply;
            })
            ->addColumn('sly', function ($row) {
                return $row->sly;
            })
            ->addColumn('boh_ly', function ($row) {
                return $row->boh_ly;
            })
            ->addColumn('aff_ly', function ($row) {
                return $row->aff_ly;
            })
            ->addColumn('prod_d', function ($row) {
                return $row->prod_d;
            })
            ->addColumn('bundle', function ($row) {
                return $row->bundle;
            })
            ->addColumn('purch_free', function ($row) {
                return $row->purch_free;
            })
            ->addColumn('sku1', function ($row) {
                return $row->sku1;
            })
            ->addColumn('q1', function ($row) {
                return $row->q1;
            })
            ->addColumn('sku2', function ($row) {
                return $row->sku2;
            })
            ->addColumn('q2', function ($row) {
                return $row->q2;
            })
            ->addColumn('sku3', function ($row) {
                return $row->sku3;
            })
            ->addColumn('q3', function ($row) {
                return $row->q3;
            })
            ->addColumn('sku4', function ($row) {
                return $row->sku4;
            })
            ->addColumn('q4', function ($row) {
                return $row->q4;
            })
            ->addColumn('sku5', function ($row) {
                return $row->sku5;
            })
            ->addColumn('q5', function ($row) {
                return $row->q5;
            })
            ->addColumn('sku6', function ($row) {
                return $row->sku6;
            })
            ->addColumn('q6', function ($row) {
                return $row->q6;
            })
            ->addColumn('v_item_d', function ($row) {
                return $row->v_item_d;
            })
            ->addColumn('p_vendor_c', function ($row) {
                return $row->p_vendor_c;
            })
            ->addColumn('ave_se', function ($row) {
                return $row->ave_se;
            })
            ->addColumn('ave_ch', function ($row) {
                return $row->ave_ch;
            })
            ->addColumn('pc1', function ($row) {
                return $row->pc1;
            })
            ->addColumn('pc2', function ($row) {
                return $row->pc2;
            })
            ->addColumn('new', function ($row) {
                return $row->new;
            })
            ->addColumn('wa2', function ($row) {
                return $row->wa2;
            })
            ->addColumn('wb', function ($row) {
                return $row->wb;
            })
            ->addColumn('wc', function ($row) {
                return $row->wc;
            })
            ->make(true);
    }
    public function upload_dlist(Request $request)
    {
        $request->validate([
            'dlist_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $file = $request->file('dlist_file');

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getSheet(0); // <-- index-based, not getSheetByName

        $lastRow = $sheet->getHighestRow();

        $columnMap = [
            'A' => 'code',
            'B' => 'newcode',
            'C' => 'brand',
            'D' => 'model_name',
            'E' => 'free_guide',
            'F' => 'rp',
            'G' => 'srp',
            'H' => 'lc',
            'I' => 'wa',
            'J' => 'ap',
            'K' => 'plfob',
            'L' => 'plfobvat',
            'M' => 'dp',
            'N' => 'ps',
            'O' => 'po',
            'P' => 'lv',
            'Q' => 'wh',
            'R' => 'ply',
            'S' => 'sly',
            'T' => 'boh_ly',
            'V' => 'aff_ly',
            'W' => 'prod_d',
            'X' => 'bundle',
            'Y' => 'purch_free',
            'Z' => 'sku1',
            'AA' => 'q1',
            'AB' => 'sku2',
            'AC' => 'q2',
            'AD' => 'sku3',
            'AE' => 'q3',
            'AF' => 'sku4',
            'AG' => 'q4',
            'AH' => 'sku5',
            'AI' => 'q5',
            'AJ' => 'sku6',
            'AK' => 'q6',
            'AQ' => 'v_item_d',
            'AR' => 'p_vendor_c',
            'AS' => 'ave_se',
            'AT' => 'ave_ch',
            'AU' => 'pc1',
            'AV' => 'pc2',
            'AW' => 'new',
            'AX' => 'wa2',
            'AY' => 'wb',
            'AZ' => 'wc',
        ];

        $dlist_values = [];

        for ($row = 2; $row <= $lastRow; $row++) {
            $rowData = [];

            foreach ($columnMap as $col => $field) {
                $rowData[$field] = $sheet->getCell($col . $row)->getValue();
            }

            if (empty(array_filter($rowData))) {
                continue;
            }

            $rowData['created_at'] = now();
            $rowData['updated_at'] = now();

            $dlist_values[] = $rowData;
        }

        $check_num_of_rows = Dlist::count();
        if ($check_num_of_rows > 0) {
            Dlist::truncate();
        }

        // Insert in batches of 500 rows instead of all at once
        foreach (array_chunk($dlist_values, 500) as $chunk) {
            Dlist::insert($chunk);
        }
    }
}
