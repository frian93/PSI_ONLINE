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
        Schema::create('transfer_stock_itemizeds', function (Blueprint $table) {
            $table->id();
            $table->string('rs_id')->nullable();
            $table->string('rs_no')->nullable();
            $table->string('ts_id')->nullable();
            $table->string('ts_no')->nullable();
            $table->string('box_no')->nullable();
            $table->string('mcode')->nullable();
            $table->string('mname')->nullable();
            $table->string('free_guide')->nullable();
            $table->string('qty')->nullable();
            $table->string('final_qty')->nullable();
            $table->string('received_qty')->nullable(); //for receiver
            $table->string('unit_price')->nullable();
            $table->string('srp')->nullable();
            $table->string('lc')->nullable(); //lesscash
            $table->string('wa')->nullable(); //online price
            $table->string('ap')->nullable(); // approval price
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_stock_itemizeds');
    }
};
