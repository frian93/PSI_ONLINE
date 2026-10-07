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
            $table->string('actual_pass')->nullable()->after('email')->change();
            $table->string('branch')->nullable()->after('actual_pass')->change();
            $table->string('position')->nullable()->after('branch')->change();
            $table->string('status')->nullable()->after('position')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('actual_pass')->nullable()->after('email')->change();
            $table->string('branch')->nullable()->change();
            $table->string('position')->nullable()->change();
            $table->string('status')->nullable()->change();
        });
    }
};
