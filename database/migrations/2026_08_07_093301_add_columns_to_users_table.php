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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->string('actual_pass')->after('email')->nullable();
            $table->string('branch')->nullable();
            $table->string('position')->nullable();
            $table->string('status')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            Schema::dropIfExists('actual_pass');
            Schema::dropIfExists('branch');
            Schema::dropIfExists('position');
            Schema::dropIfExists('status');
        });
    }
};
