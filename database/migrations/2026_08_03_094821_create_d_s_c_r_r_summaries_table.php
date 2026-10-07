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
        Schema::create('dscrr_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('doc_type')->nullable();
            $table->string('doc_no')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('buyer_code')->nullable();
            $table->string('remarks')->nullable();
            $table->string('branch')->nullable();
            $table->string('reference')->nullable();
            $table->date('transaction_date')->nullable();
            $table->string('type')->nullable();
            $table->string('source_file')->nullable();
            $table->string('status')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dscrr_summaries');
    }
};
