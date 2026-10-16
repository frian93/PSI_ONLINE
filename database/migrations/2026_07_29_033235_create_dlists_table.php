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
        Schema::create('dlists', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('newcode')->nullable();
            $table->string('brand')->nullable();
            $table->string('model_name')->nullable();
            $table->string('free_guide')->nullable();

            // Monetary fields - up to ~3.2M with decimals in the data
            $table->double('rp')->nullable();
            $table->double('srp')->nullable();
            $table->double('lc')->nullable();
            $table->double('wa')->nullable();
            $table->double('ap')->nullable();
            $table->double('plfob')->nullable();
            $table->double('plfobvat')->nullable();
            $table->double('dp')->nullable();

            $table->integer('ps')->nullable();
            $table->integer('po')->nullable();
            $table->integer('lv')->nullable();
            $table->integer('wh')->nullable();
            $table->integer('ply')->nullable();
            $table->integer('sly')->nullable(); // has negative values (-2)
            $table->integer('boh_ly')->nullable();
            $table->integer('aff_ly')->nullable(); // has negative values (-17)

            $table->string('prod_d')->nullable();
            $table->string('bundle')->nullable();
            $table->string('purch_free')->nullable();

            $table->string('sku1')->nullable();
            $table->integer('q1')->nullable();
            $table->string('sku2')->nullable();
            $table->integer('q2')->nullable();
            $table->string('sku3')->nullable();
            $table->integer('q3')->nullable();
            $table->string('sku4')->nullable();
            $table->integer('q4')->nullable();
            $table->string('sku5')->nullable();
            $table->integer('q5')->nullable();
            $table->string('sku6')->nullable();
            $table->integer('q6')->nullable();

            $table->string('v_item_d')->nullable();
            $table->string('p_vendor_c')->nullable();

            $table->double('ave_se')->nullable(); // has negative values
            $table->double('ave_ch')->nullable(); // has negative values

            $table->string('pc1')->nullable();
            $table->string('pc2')->nullable();
            $table->string('new')->nullable(); // has negative + non-numeric values

            $table->double('wa2')->nullable();
            $table->double('wb')->nullable();
            $table->double('wc')->nullable();
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dlists');
    }
};
