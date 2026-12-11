<?php

namespace App\Http\Controllers;

use App\Models\POB;
use App\Models\Branches;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yajra\DataTables\Facades\DataTables;

class POBController extends Controller
{
    public function index()
    {
        return view('pob', [
            'branches' => Branches::where('status', 'Open')->orderBy('branch_name')->get(['branch_name', 'branch_desc']),
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'pob_file' => ['required', 'file', 'mimes:xlsx,xls', 'max:20480'],
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('pob_file')->getPathname());
            $rows = [];
            $sheetCounts = [];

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
                'T' => 'ufob_orig',
            ];

            DB::beginTransaction();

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
                                    // Keep the source value if it is not a date Laravel can parse.
                                }
                            }
                        }

                        $rowData[$field] = $value === '' ? null : $value;
                    }

                    if (!array_filter($rowData, fn($value) => $value !== null && $value !== '')) {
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

            DB::commit();

            $totalRows = array_sum($sheetCounts);

            if ($totalRows === 0) {
                return back()->withErrors(['pob_file' => 'No data rows were found in the workbook.']);
            }

            return back()->with('pob_upload', [
                'total' => $totalRows,
                'sheets' => $sheetCounts,
            ]);
        } catch (\Throwable $exception) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            report($exception);

            return back()->withErrors(['pob_file' => 'The workbook could not be read. Check that it is a valid Excel file using the expected POB layout.']);
        }
    }

    public function receive(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please sign in before recording a receipt.'], 401);
        }

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'branch' => ['required', 'string', 'max:255'],
            'po_ref' => ['required', 'string', 'max:255'],
            'doc_id' => ['nullable', 'string', 'max:255'],
            'doc_ref' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'prepared_by' => ['required', 'string', 'max:255'],
            'received_by' => ['required', 'string', 'max:255'],
            'checked_by' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_id' => ['required', 'integer', 'distinct', 'exists:purchase_orders,id'],
            'items.*.received_qty' => ['required', 'integer', 'min:1'],
        ]);

        $user = Auth::user();
        $userBranch = strtoupper(trim((string) $user->branch));
        $receiptBranch = trim($validated['branch']);

        if ($userBranch !== 'WH1' && strtoupper($receiptBranch) !== $userBranch) {
            return response()->json(['message' => 'You can only receive purchase orders for your own branch.'], 403);
        }

        try {
            $receiptId = DB::transaction(function () use ($validated, $user, $receiptBranch) {
                $receiptId = DB::table('purchase_order_receipts')->insertGetId([
                    'receipt_date' => $validated['date'],
                    'branch' => $receiptBranch,
                    'po_ref' => trim($validated['po_ref']),
                    'doc_id' => $validated['doc_id'] ?? null,
                    'doc_ref' => $validated['doc_ref'] ?? null,
                    'remarks' => $validated['remarks'] ?? null,
                    'prepared_by' => trim($validated['prepared_by']),
                    'received_by' => trim($validated['received_by']),
                    'checked_by' => $validated['checked_by'] ?? null,
                    'recorded_by_user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $receiptItems = [];

                foreach ($validated['items'] as $item) {
                    $purchaseOrder = DB::table('purchase_orders')
                        ->where('id', $item['purchase_order_id'])
                        ->lockForUpdate()
                        ->first();

                    if (!$purchaseOrder) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => 'A selected purchase order row no longer exists.',
                        ]);
                    }

                    if (trim((string) $purchaseOrder->arrv) !== $receiptBranch) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => 'A selected row does not belong to the chosen branch.',
                        ]);
                    }

                    if (trim((string) $purchaseOrder->{'po#'}) !== trim($validated['po_ref'])) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => 'Selected rows must match the PO Ref entered above.',
                        ]);
                    }

                    $receivedTotal = (int) ($purchaseOrder->rcvg_qty ?? 0);
                    if ($purchaseOrder->rcvg_eb !== null && $purchaseOrder->rcvg_eb !== '') {
                        $balanceBefore = max(0, (int) $purchaseOrder->rcvg_eb);
                    } else {
                        $startingBalance = (int) ($purchaseOrder->rcvg_bb ?? $purchaseOrder->poq ?? 0);
                        $balanceBefore = max(0, $startingBalance - $receivedTotal);
                    }

                    $receivedNow = (int) $item['received_qty'];

                    if ($receivedNow > $balanceBefore) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => "Received quantity for item {$purchaseOrder->mcode} exceeds its remaining balance ({$balanceBefore}).",
                        ]);
                    }

                    $balanceAfter = $balanceBefore - $receivedNow;

                    DB::table('purchase_orders')
                        ->where('id', $purchaseOrder->id)
                        ->update([
                            'rcvg_qty' => $receivedTotal + $receivedNow,
                            'rcvg_eb' => $balanceAfter,
                            'back' => $balanceAfter,
                            'updated_at' => now(),
                        ]);

                    $receiptItems[] = [
                        'receipt_id' => $receiptId,
                        'purchase_order_id' => $purchaseOrder->id,
                        'pob_id' => $purchaseOrder->id,
                        'mcode' => trim((string) $purchaseOrder->mcode),
                        'received_qty' => $receivedNow,
                        'balance_before' => $balanceBefore,
                        'balance_after' => $balanceAfter,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                DB::table('purchase_order_receipt_items')->insert($receiptItems);

                return $receiptId;
            });

            return response()->json([
                'message' => 'Receipt saved successfully.',
                'receipt_id' => $receiptId,
            ]);
        } catch (\Throwable $exception) {
            if ($exception instanceof \Illuminate\Validation\ValidationException) {
                throw $exception;
            }

            report($exception);

            return response()->json(['message' => 'Unable to save the receipt. Please try again.'], 500);
        }
    }

    public function data(Request $request)
    {
        $query = POB::query()->select([
            'id',
            'des',
            'arrv',
            'supp',
            'mcode',
            'mname',
            'rem',
            'po#',
            'po_date',
            'poq',
            'cfrm',
            'rcvg_bb',
            'rcvg_qty',
            'rcvg_eb',
            'back',
        ])->where('status', '1');

        $branch = Auth::user()?->branch;

        if ($branch === null || trim($branch) === '') {
            $query->whereRaw('1 = 0');
        } elseif (strtoupper(trim($branch)) !== 'WH1') {
            $query->where('arrv', trim($branch));
        }

        return DataTables::eloquent($query)
            ->filter(function ($query) use ($request) {
                $term = trim((string) $request->input('search.value', ''));
                if ($term !== '') {
                    $query->where(function ($search) use ($term) {
                        $search->where('mcode', 'like', "%{$term}%")
                            ->orWhere('mname', 'like', "%{$term}%")
                            ->orWhere('supp', 'like', "%{$term}%")
                            ->orWhere('po#', 'like', "%{$term}%");
                    });
                }
            })
            ->addColumn('remaining', function ($row) {
                if ($row->rcvg_eb !== null) {
                    return max(0, (int) $row->rcvg_eb);
                }

                $startingBalance = (int) ($row->rcvg_bb ?? $row->poq ?? 0);

                return max(0, $startingBalance - (int) ($row->rcvg_qty ?? 0));
            })
            ->addColumn('balance', fn($row) => (int) ($row->poq ?? 0) - (int) ($row->rcvg_qty ?? 0))
            ->toJson();
    }
}
