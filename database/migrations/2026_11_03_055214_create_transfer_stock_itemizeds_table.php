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
            $table->string('rs_id');
            $table->string('rs_no');
            $table->string('ts_id');
            $table->string('ts_no');
            $table->string('box_no');
            $table->string('mcode');
            $table->string('mname');
            $table->string('free_guide');
            $table->string('qty');
            $table->string('final_qty');
            $table->string('unit_price');
            $table->string('srp');
            $table->string('lc'); //lesscash
            $table->string('wa'); //online price
            $table->string('ap'); // approval price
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
