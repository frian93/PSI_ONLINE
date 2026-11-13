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
            $table->string('rs_id')->nullable();
            $table->string('rs_no')->nullable();
            $table->string('ts_no')->nullable();
            $table->timestamp('date_process')->nullable();
            $table->string('ship_from')->nullable();
            $table->string('ship_to')->nullable();
            $table->string('doc_id');
            $table->string('doc_ref')->nullable();
            $table->string('remarks')->nullable();

            $table->string('approved_by')->nullable();
            // $table->timestamp('approved_date')->nullable(); //nasa approver_process to
            $table->string('prepared_by')->nullable();
            $table->string('picked_by')->nullable();
            $table->string('packed_by')->nullable();
            $table->string('checked_by')->nullable();
            $table->string('released_by')->nullable();
            $table->string('delivered_by')->nullable();
            $table->string('received_by')->nullable();
            $table->timestamp('receiver_date_process')->nullable();
            $table->string('ts_status')->nullable();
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
