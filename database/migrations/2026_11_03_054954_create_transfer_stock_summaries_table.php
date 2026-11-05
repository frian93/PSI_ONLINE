<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transfer_stock_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('rs_id');
            $table->string('rs_no');
            $table->string('ts_no');
            $table->timestamp('date_process');
            $table->string('ship_from');
            $table->string('ship_to');
            $table->string('doc_id');
            $table->string('doc_ref');

            $table->string('approved_by');
            $table->string('prepared_by');
            $table->string('picked_by');
            $table->string('packed_by');
            $table->string('checked_by');
            $table->string('released_by');
            $table->string('delivered_by');
            $table->string('received_by');
            $table->string('ts_status');
            $table->string('status')->default(1);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_stock_summaries');
    }
};
