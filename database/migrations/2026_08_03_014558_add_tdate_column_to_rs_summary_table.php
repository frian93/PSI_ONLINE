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
        Schema::table('rs_summary', function (Blueprint $table) {
            $table->string('tdate')->after('rs_no')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rs_summary', function (Blueprint $table) {
            //
            Schema::dropIfExists('tdate');
            
        });
    }
};
