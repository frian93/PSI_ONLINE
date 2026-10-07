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
        Schema::create('dscrr_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('doc_type')->nullable();
            $table->string('doc_no')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('qty')->nullable();
            $table->string('auth')->nullable();
            $table->string('final')->nullable();
            $table->string('approval')->nullable();
            $table->string('vat_r')->nullable();
            $table->string('vat')->nullable();
            $table->string('inv_amt')->nullable();
            $table->string('cash')->nullable();
            $table->string('cheque')->nullable();
            $table->string('credit')->nullable();
            $table->string('ttl_pay')->nullable();
            $table->string('unsettled')->nullable();
            $table->string('sur_charge')->nullable();
            $table->string('claimable')->nullable();
            $table->string('net')->nullable();
            $table->string('vas')->nullable();
            $table->string('vai')->nullable();
            $table->string('u_inc')->nullable();
            $table->string('inc_r')->nullable();
            $table->string('ttl_inc')->nullable();
            $table->string('coor')->nullable();
            $table->date('transaction_date')->nullable();
            $table->text('column_AR')->nullable();
            $table->text('column_AS')->nullable();
            $table->text('column_AT')->nullable();
            $table->text('column_AU')->nullable();
            $table->text('column_AV')->nullable();
            $table->text('column_AW')->nullable();
            $table->text('column_AX')->nullable();
            $table->text('column_AY')->nullable();
            $table->text('column_AZ')->nullable();
            $table->string('status')->default('1')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dscrr_transactions');
    }
};
