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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('des')->nullable();
            $table->string('arrv')->nullable();
            $table->string('supp')->nullable();
            $table->string('mcode')->nullable();
            $table->string('mname')->nullable();
            $table->string('rem')->nullable();
            $table->string('po#')->nullable();
            $table->string('po_date')->nullable();
            $table->string('freebie_guide')->nullable();
            $table->string('plfob')->nullable();
            $table->string('lastfob')->nullable();
            $table->string('last_cost')->nullable();
            $table->integer('poq')->nullable();
            $table->integer('cfrm')->nullable();
            $table->integer('rcvg_bb')->nullable();
            $table->integer('rcvg_qty')->nullable();
            $table->integer('rcvg_eb')->nullable();
            $table->integer('back')->nullable();
            $table->integer('ufob_orig')->nullable();
            $table->integer('status')->default(1);
            $table->string('po_under')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
