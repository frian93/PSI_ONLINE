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
        Schema::table('rs_itemized', function (Blueprint $table) {
            //
            $table->double('unit_price')->after('final_qty')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rs_itemized', function (Blueprint $table) {
            //
            Schema::dropIfExists('unit_price');
        });
    }
};
