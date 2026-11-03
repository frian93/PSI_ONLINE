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
        Schema::create('rs_itemized', function (Blueprint $table) {
            $table->id();
            $table->string('rs_id')->nullable();
            $table->integer('rs_no')->nullable();
            $table->string('mcode')->nullable();
            $table->string('model_name')->nullable();
            $table->string('free_guide')->nullable();
            $table->string('qty')->nullable();
            $table->string('final_qty')->nullable();
            $table->double('srp')->nullable();
            $table->double('lc')->nullable();
            $table->double('wa')->nullable();
            $table->double('ap')->nullable();
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rs_itemized');
    }
};
