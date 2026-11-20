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
        Schema::create('break_itemizeds', function (Blueprint $table) {
            $table->id();
            $table->integer('break_id')->nullable();
            $table->integer('doc_id')->nullable();
            $table->string('mcode')->nullable();
            $table->string('model_name')->nullable();
            $table->string('free_guide')->nullable();
            $table->integer('qty')->nullable();
            $table->double('srp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('break_itemizeds');
    }
};
