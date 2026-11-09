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
            $table->string('ts_id')->nullable();
            $table->string('ts_no')->nullable();
            $table->string('rs_no')->nullable();
            $table->string('rs_id')->nullable();
            $table->string('mcode')->nullable();
            $table->string('serial_number')->nullable();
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
