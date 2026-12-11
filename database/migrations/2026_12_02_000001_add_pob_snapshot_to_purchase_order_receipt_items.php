<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_order_receipt_items', function (Blueprint $table) {
            $table->foreignId('pob_id')->nullable()->after('purchase_order_id')
                ->constrained('purchase_orders')->nullOnDelete();
            $table->string('mcode')->nullable()->after('pob_id');
        });

        // Preserve the source POB row and item code for receipts already saved.
        DB::table('purchase_order_receipt_items')->orderBy('id')->chunkById(500, function ($items) {
            $purchaseOrders = DB::table('purchase_orders')
                ->whereIn('id', $items->pluck('purchase_order_id')->unique())
                ->get(['id', 'mcode'])
                ->keyBy('id');

            foreach ($items as $item) {
                $purchaseOrder = $purchaseOrders->get($item->purchase_order_id);
                if ($purchaseOrder) {
                    DB::table('purchase_order_receipt_items')
                        ->where('id', $item->id)
                        ->update([
                            'pob_id' => $purchaseOrder->id,
                            'mcode' => $purchaseOrder->mcode,
                        ]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('purchase_order_receipt_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pob_id');
            $table->dropColumn('mcode');
        });
    }
};
