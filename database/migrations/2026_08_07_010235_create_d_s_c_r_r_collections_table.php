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
        Schema::create('dscrr_collections', function (Blueprint $table) {
            $table->id();
            $table->string('doc_type')->nullable();
            $table->string('doc_no')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('charge_to')->nullable();
            $table->string('remarks')->nullable();
            $table->string('terms')->nullable();
            $table->string('cash')->nullable();
            $table->string('cheque')->nullable();
            $table->string('credit')->nullable();
            $table->string('ttl_pay')->nullable();
            $table->string('sur_charge')->nullable();
            $table->string('f')->nullable();
            $table->string('net_dm')->nullable();
            $table->string('remarks1')->nullable();
            $table->date('collection_date')->nullable();
            $table->text('column_AR')->nullable();
            $table->text('column_AS')->nullable();
            $table->text('column_AT')->nullable();
            $table->text('column_AU')->nullable();
            $table->text('column_AV')->nullable();
            $table->text('column_AW')->nullable();
            $table->text('column_AX')->nullable();
            $table->text('column_AY')->nullable();
            $table->text('column_AZ')->nullable();
            $table->string('status')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dscrr_collections');
    }
};
