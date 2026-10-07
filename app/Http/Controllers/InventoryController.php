<?php

namespace App\Http\Controllers;

use App\Models\BillPTMP;
use App\Models\Branches;
use App\Models\Inventory;
use App\Models\Serialized;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yajra\DataTables\DataTables;

class InventoryController extends Controller
{
    //
    public function show_inventory()
    {
        return view('inventory');
    }

    public function add_serialized_items(Request $request)
    {
        $mcode = "";
        $branch = "";
        $request->validate([
            'serials' => 'required|array|min:1',
            'serials.*.branch' => 'required|string',
            'serials.*.mcode' => 'required|string',
            'serials.*.brand' => 'required|string',
            'serials.*.mname' => 'required|string',
            'serials.*.serial_number' => 'required|string',
        ]);

        $now = now();

        $rows = collect($request->serials)->map(function ($item) use ($now) {
            return [
                'branch' => $item['branch'],
                'mcode' => $item['mcode'],
                'brand' => $item['brand'],
                'mname' => $item['mname'],
                'serial_no' => $item['serial_number'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->toArray();

        $mcode = $rows[0]['mcode'];
        $branch = $rows[0]['branch'];

        // Count total rows
        $rowCount = count($rows);

        $get_item_row = Inventory::where('branch', $branch)
            ->where('mcode', $mcode)
            ->first();

        $get_item_row->decrement('unsrlzd_qty', $rowCount);
        $get_item_row->increment('srlzd_qty', $rowCount);

        Serialized::insert($rows);

        return response()->json([
            'success' => true,
            'message' => count($rows) . ' serial number(s) saved.',
        ]);
    }

    public function get_serialized_data()
    {
        $serialized_data = Serialized::where('branch', 'WH1')->get();
        return DataTables::of($serialized_data)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('branch', function ($row) {
                return $row->branch;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('brand', function ($row) {
                return $row->brand;
            })
            ->addColumn('mname', function ($row) {
                return $row->mname;
            })
            ->addColumn('serial_no', function ($row) {
                return $row->serial_no;
            })
            ->make(true);
    }
    public function serialized_item(Request $request)
    {
        $mcode = $request->mcode;
        $qty = $request->qty;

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
                        'brand'      => $record ? $record->prod_brand : null,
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
            return response()->json([
                'status'     => true,
                'bundled'    => true,
                'components' => $components,

            ]);
        } else {
            return response()->json([
                'status'     => true,
                'bundled'    => false,
                'components' => [
                    [
                        'sku'        => $mcode,
                        'needed_qty' => $qty,
                        'mname'      => $is_bundled->prod_n,
                        'brand'      => $is_bundled->prod_brand,
                        'serial'     => $is_bundled->serial,
                    ]
                ],
            ]);
        }
    }

    public function get_inventory_data()
    {
        $inventory_data = Inventory::select('id', 'branch', 'mcode', 'brand', 'mname', 'srp', 'srlzd_qty', 'unsrlzd_qty', 'boh_qty')
            ->where('branch', 'WH1')
            ->where('boh_qty', '<>', 0)
            ->whereNotNull('mcode')
            ->orderBy('branch')
            ->orderBy('mcode');
        $i = 1;
        return DataTables::of($inventory_data)
            ->addColumn('id', function ($row) use (&$i) {
                return $i++;
            })
            ->addColumn('branch', function ($row) {
                return $row->branch;
            })
            ->addColumn('mcode', function ($row) {
                return $row->mcode;
            })
            ->addColumn('brand', function ($row) {
                return $row->brand;
            })
            ->addColumn('mname', function ($row) {
                return $row->mname;
            })
            ->addColumn('srp', function ($row) {
                return $row->srp;
            })
            ->addColumn('boh_qty', function ($row) {
                return $row->boh_qty;
            })
            ->addColumn('srlzd_qty', function ($row) {
                return $row->srlzd_qty;
            })
            ->addColumn('unsrlzd_qty', function ($row) {
                return $row->unsrlzd_qty;
            })
            ->addColumn('action', function ($row) {
                return '<button type="button" class="btn btn-dark btn-sm serialized_btn" id="" 
                                data-id="' . $row->id . '"  
                                data-branch="' . $row->branch . '"
                                data-brand="' . $row->brand . '"
                                data-mcode="' . $row->mcode . '"
                                data-mname="' . $row->mname . '"
                                data-qty="' . $row->unsrlzd_qty . '"            
                >Serialized</button>';
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function upload_psi_summary_file(Request $request)
    {

        // try {
        //     set_time_limit(0);
        //     ini_set('max_execution_time', 0);
        //     ini_set('memory_limit', '512M');
        //     $request->validate([
        //         'psi_summary_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        //     ]);
        //     $file = $request->file('psi_summary_file');
        //     $spreadsheet = IOFactory::load($file->getPathname());
        //     $sheet = $spreadsheet->getSheet(0);
        //     $last_column_used = $sheet->getHighestColumn();
        //     $last_row_used = $sheet->getHighestRow();
        //     $last_column_no = Coordinate::columnIndexFromString($last_column_used);
        //     $psi_branches = [];

        //     $psi_data = [];

        //     $branches = Branches::where('status', 'Open')->pluck('branch_name')->toArray();
        //     foreach ($branches as $branch) {
        //         for ($i = 5; $i <= $last_column_no; $i++) {
        //             $cell_adddress = Coordinate::stringFromColumnIndex($i) . '3';
        //             $cell_value = $sheet->getCell($cell_adddress)->getValue();
        //             if ($branch == $cell_value) {
        //                 for ($k = 7; $k <= $last_row_used; $k++) {
        //                     $mcode = $sheet->getCell(
        //                         Coordinate::stringFromColumnIndex(1) . $k
        //                     )->getValue();

        //                     $brand = $sheet->getCell(
        //                         Coordinate::stringFromColumnIndex(2) . $k
        //                     )->getValue();

        //                     $model_name = $sheet->getCell(
        //                         Coordinate::stringFromColumnIndex(3) . $k
        //                     )->getValue();

        //                     $srp = $sheet->getCell(
        //                         Coordinate::stringFromColumnIndex(4) . $k
        //                     )->getValue();

        //                     $boh = $sheet->getCell(
        //                         Coordinate::stringFromColumnIndex($i + 2) . $k
        //                     )->getValue();

        //                     $psi_data[] = [
        //                         'branch' => $branch,
        //                         'mcode' => $mcode,
        //                         'mname' => $model_name,
        //                         'brand' => $brand,
        //                         'srp' => $srp,
        //                         'qty'   => $boh
        //                     ];
        //                 }
        //             }
        //         }
        //     }

        //     return response()->json([
        //         'psi_data' => $psi_data,
        //     ]);
        // } catch (\Throwable $e) {

        //     return response()->json([
        //         'success' => false,
        //         'message' => $e->getMessage(),
        //     ], 500);
        //}
        try {
            set_time_limit(0);
            ini_set('max_execution_time', 0);
            ini_set('memory_limit', '2048M');
            $chunk = [];
            $chunkSize = 500;
            $totalInserted = 0;

            $request->validate([
                'psi_summary_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ]);

            $file = $request->file('psi_summary_file');

            $reader = IOFactory::createReaderForFile($file->getPathname());
            $reader->setReadDataOnly(true); // skip styles/formatting, big speed win
            $spreadsheet = $reader->load($file->getPathname());
            $sheet = $spreadsheet->getSheet(0);

            // Read the whole sheet in one pass instead of thousands of getCell() calls
            $rows = $sheet->toArray(null, true, true, true); // keyed by column letter: A, B, C...
            $last_row_used = $sheet->getHighestRow();

            $branches = Branches::where('status', 'Open')->pluck('branch_name')->toArray();

            // Build branch -> column map once from header row (row 3)
            $headerRow = $rows[3] ?? [];
            $branchColumns = [];
            foreach ($headerRow as $col => $val) {
                if (in_array($val, $branches, true)) {
                    $branchColumns[$col] = $val;
                }
            }

            $psi_data = [];

            foreach ($rows as $k => $row) {
                if ($k < 7 || $k > $last_row_used) {
                    continue;
                }

                $mcode      = $row['A'] ?? null;
                $brand      = $row['B'] ?? null;
                $model_name = $row['C'] ?? null;
                $srp        = $row['D'] ?? null;

                foreach ($branchColumns as $col => $branch) {
                    $qtyCol = Coordinate::stringFromColumnIndex(
                        Coordinate::columnIndexFromString($col) + 2
                    );

                    $chunk[] = [
                        'branch'       => $branch,
                        'mcode'        => $mcode,
                        'brand'        => $brand,
                        'mname'        => $model_name,
                        'srp'          => $srp,
                        'srlzd_qty'    => 0,
                        'unsrlzd_qty'  => $row[$qtyCol] ?? null,
                        'boh_qty'          => $row[$qtyCol] ?? null,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ];

                    if (count($chunk) >= $chunkSize) {
                        Inventory::insert($chunk);
                        $totalInserted += count($chunk);
                        $chunk = [];
                    }
                }
            }

            Inventory::truncate();

            if (!empty($chunk)) {
                Inventory::insert($chunk);
                $totalInserted += count($chunk);
            }

            return response()->json([
                'success' => true,
                'total_inserted' => $totalInserted,
            ]);
        } catch (\Throwable $e) {
            Log::error('PSI summary upload failed', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
