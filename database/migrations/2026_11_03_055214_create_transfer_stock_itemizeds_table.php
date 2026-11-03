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
            // $table->string('rs_no');
            // $table->string('ts_no');
            // $table->timestamp('date_itemized') ;
            // $table->timestamps();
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
