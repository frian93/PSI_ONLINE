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
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('lcdp')->nullable();
            $table->string('prod_brand')->nullable();
            $table->string('prod_n')->nullable();
            $table->string('prod_d')->nullable();
            $table->string('v_item_d')->nullable();
            $table->string('free')->nullable();
            $table->double('regular')->nullable();
            $table->double('srp')->nullable();
            $table->double('lsrp')->nullable();
            $table->double('srp+gsa')->nullable();
            $table->double('lc')->nullable();
            $table->double('lc+auth_gsa')->nullable();
            $table->double('final_auth')->nullable();
            $table->integer('unit')->nullable();
            $table->double('rate')->nullable();
            $table->string('avail')->nullable();
            $table->integer('term')->nullable();
            $table->integer('termper')->nullable();
            $table->double('appv_net')->nullable();
            $table->string('prod_cn')->nullable();
            $table->integer('prod_cr')->nullable();
            $table->string('cate_n')->nullable();
            $table->integer('sprd')->nullable();
            $table->integer('act')->nullable();
            $table->integer('po')->nullable();
            $table->string('statrem')->nullable();
            $table->string('attn')->nullable();
            $table->integer('inv_lv')->nullable();
            $table->integer('pi_imp_lv')->nullable();
            $table->integer('pc_ii')->nullable();
            $table->string('compat')->nullable();
            $table->integer('pc_pn')->nullable();
            $table->string('avail_ncr')->nullable();  // was integer -> contains 'Y'/'N'
            $table->string('avail_lv')->nullable();
            $table->string('avail_min')->nullable();
            $table->double('wa')->nullable();
            $table->integer('wq')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_lists');
    }
};
