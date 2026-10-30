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
        Schema::create('rs_summary', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('rs_no')->unique();
            $table->string('source')->nullable();
            $table->string('destination')->nullable();
            $table->string('rs_type')->nullable();
            $table->string('discount')->nullable();
            $table->string('terms')->nullable();
            $table->string('address')->nullable();
            $table->string('buyer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('coor')->nullable();
            $table->string('reference')->nullable();
            $table->string('rs_status')->nullable();
            $table->string('prepared_by')->nullable();
            // $table->string('approved_by')->nullable();
            // $table->string('cnc_approved_by')->nullable();
            // $table->string('picked_by')->nullable();
            // $table->string('checked_by')->nullable();
            // $table->string('released_by')->nullable();
            // $table->string('deliver_by')->nullable();
            // $table->string('received_by')->nullable(); //sineperate ko ng table para may lookup at process ng approver history
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rs_summary');
    }
};
