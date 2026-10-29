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
        Schema::create('adjust_summaries', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date')->nullable();
            $table->string('branch')->nullable();
            $table->integer('doc_id')->nullable();
            $table->string('doc_ref')->nullable();
            $table->string('remarks')->nullable();
            $table->string('prepared_by')->nullable();
            $table->string('approved_by')->nullable();
            $table->string('released_by')->nullable();
            $table->string('adjust_status')->nullable();
            $table->string('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjust_summaries');
    }
};
