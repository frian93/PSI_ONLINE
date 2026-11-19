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
        Schema::create('dscrr_itemized', function (Blueprint $table) {
            $table->id();
            $table->string('doc_type')->nullable();
            $table->string('doc_no')->nullable();
            $table->string('reference')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('remarks')->nullable();
            $table->string('qty')->nullable();
            $table->string('model_name')->nullable();
            $table->string('bundle_guide')->nullable();
            $table->string('srp')->nullable();
            $table->string('auth')->nullable();
            $table->string('final')->nullable();
            $table->string('up')->nullable();
            $table->string('inv_amount')->nullable();
            $table->string('claimable')->nullable();
            $table->string('terms')->nullable(); //if cash, credit etc.
            $table->string('mcode')->nullable();
            $table->string('u_inc')->nullable();
            $table->string('inc_r')->nullable();
            $table->string('prep_by')->nullable(); //
            $table->string('coor')->nullable(); // kung san galing like FB, shopee, online, store etc.
            $table->text('column_AT')->nullable();
            $table->text('column_AU')->nullable();
            $table->text('column_AV')->nullable();
            $table->text('column_AW')->nullable();
            $table->text('column_AX')->nullable();
            $table->text('column_AY')->nullable();
            $table->text('column_AZ')->nullable();

            // $table->string('doc_type')->nullable();
            // $table->string('doc_no')->nullable();
            // $table->string('m_code')->nullable();
            // $table->string('qty')->nullable();
            // $table->string('m_name')->nullable();
            // $table->string('free_guide')->nullable();
            // $table->string('remarks')->nullable();
            // $table->string('source_file')->nullable();
            $table->string('status')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dscrr_itemized');
    }
};
