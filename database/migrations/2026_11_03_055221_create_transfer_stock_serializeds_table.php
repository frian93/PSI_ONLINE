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
        Schema::create('transfer_stock_serializeds', function (Blueprint $table) {
            $table->id();
            $table->string('ts_id');
            $table->string('ts_no');
            $table->string('rs_no');
            $table->string('rs_id');
            $table->string('mcode');
            $table->string('serial_number');
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_stock_serializeds');
    }
};
