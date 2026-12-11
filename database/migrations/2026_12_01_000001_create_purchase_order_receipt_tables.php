<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_receipts', function (Blueprint $table) {
            $table->id();
            $table->date('receipt_date');
            $table->string('branch');
            $table->string('po_ref');
            $table->string('doc_id')->nullable();
            $table->string('doc_ref')->nullable();
            $table->text('remarks')->nullable();
            $table->string('prepared_by');
            $table->string('received_by');
            $table->string('checked_by')->nullable();
            $table->foreignId('recorded_by_user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('purchase_order_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')
                ->constrained('purchase_order_receipts')->cascadeOnDelete();
            $table->foreignId('purchase_order_id')
                ->constrained('purchase_orders')->restrictOnDelete();
            $table->unsignedInteger('received_qty');
            $table->unsignedInteger('balance_before');
            $table->unsignedInteger('balance_after');
            $table->timestamps();
        }); 
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_receipt_items');
        Schema::dropIfExists('purchase_order_receipts');
    }
};
