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
        Schema::create('serializeds', function (Blueprint $table) {
            $table->id();
            $table->string('branch')->nullable();
            $table->string('mcode')->nullable();
            $table->string('brand')->nullable();
            $table->string('mname')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serializeds');
    }
};
