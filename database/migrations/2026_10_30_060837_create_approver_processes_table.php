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
        Schema::create('approver_processes', function (Blueprint $table) {
            $table->id();
            $table->string('approver_id')->nullable();
            $table->string('approver_status')->nullable();
            $table->string('request_id')->nullable();
            $table->string('request_type')->nullable();
            $table->timestamp('date_process')->nullable();
            $table->string('approver_sequence');
            $table->string('requestor_id');
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approver_processes');
    }
};
