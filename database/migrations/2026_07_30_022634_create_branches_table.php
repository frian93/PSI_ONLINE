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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('branch_code')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('branch_desc')->nullable();
            $table->string('branch_address')->nullable();
            $table->string('company_code')->nullable();
            $table->integer('psi_vieworder')->nullable();
            $table->integer('LV')->nullable();
            $table->string('region')->nullable();
            $table->string('warehouse_code')->nullable();
            $table->string('warehouse_name')->nullable();
            $table->string('purchase_branch')->nullable();
            $table->string('purchase_bill_to')->nullable();
            $table->string('purchase_prefix')->nullable();
            $table->string('purchase_suffix')->nullable();
            $table->string('sub_branch')->nullable();
            $table->string('main_branch')->nullable();
            $table->string('is_affiliates')->nullable(); //1 for true 0 for false
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
