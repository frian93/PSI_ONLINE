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
        Schema::create('billp_tmp', function (Blueprint $table) {
            $table->id();

            $table->text('fshow')->nullable();
            $table->text('fshow1')->nullable();
            $table->text('fshow2')->nullable();
            $table->text('fshow3')->nullable();
            $table->text('fshow4')->nullable();
            $table->text('fshow5')->nullable();
            $table->text('fshow6')->nullable();
            $table->text('fshow7')->nullable();
            $table->text('fshow8')->nullable();
            $table->text('fshow9')->nullable();

            $table->double('termper')->nullable();
            $table->integer('warrmo')->nullable();
            $table->text('statrem')->nullable(); // mixed non-numeric values
            $table->text('p_vendorc')->nullable();
            $table->text('prod_brc')->nullable();
            $table->text('prod_cn')->nullable();
            $table->text('prod_c')->nullable();
            $table->integer('prod_cr')->nullable();
            $table->integer('sprd')->nullable();
            $table->integer('act')->nullable();
            $table->integer('billptmp_status')->nullable();
            $table->text('pp')->nullable(); // e.g. "sale", "06"
            $table->text('feat_i')->nullable(); // date-like codes, kept as string
            $table->integer('inv_lvl')->nullable();
            $table->integer('pi_imp_lv')->nullable();
            $table->integer('pc_ii')->nullable();
            $table->text('prod_r')->nullable();
            $table->text('prn_ctrl')->nullable();
            $table->integer('prod_chl')->nullable();
            $table->text('prod_brand')->nullable();
            $table->text('prodbrandn')->nullable();
            $table->text('prod_n')->nullable();
            $table->text('prod_d')->nullable();
            $table->text('free')->nullable();
            $table->text('bi_purch')->nullable();
            $table->text('serial')->nullable(); // True/False text
            $table->text('bundled')->nullable(); // True/False text

            $table->text('sku1')->nullable();
            $table->integer('sku1q')->nullable();
            $table->double('sku1c')->nullable();
            $table->text('sku2')->nullable();
            $table->integer('sku2q')->nullable();
            $table->double('sku2c')->nullable();
            $table->text('sku3')->nullable();
            $table->integer('sku3q')->nullable();
            $table->double('sku3c')->nullable();
            $table->text('sku4')->nullable();
            $table->integer('sku4q')->nullable();
            $table->double('sku4c')->nullable();
            $table->text('sku5')->nullable();
            $table->integer('sku5q')->nullable();
            $table->double('sku5c')->nullable();
            $table->text('sku6')->nullable();
            $table->integer('sku6q')->nullable();
            $table->double('sku6c')->nullable();

            $table->double('pc_fc')->nullable();
            $table->double('pc_nc')->nullable();
            $table->double('pc_c')->nullable(); // has negative values
            $table->double('pc_pf')->nullable();
            $table->double('pc_lp')->nullable();
            $table->double('pc_pa')->nullable();
            $table->double('pc_lc')->nullable();
            $table->double('pc_pg')->nullable();
            $table->double('pc_ph')->nullable();
            $table->double('pc_pb')->nullable();
            $table->double('pc_pd')->nullable();
            $table->double('pc_pc')->nullable();
            $table->double('pc_pn')->nullable();

            $table->integer('sly_q')->nullable(); // has negative values
            $table->double('sly_a')->nullable(); // has negative values
            $table->double('ly_cg')->nullable(); // has negative values
            $table->integer('pi_byear')->nullable();
            $table->integer('pi_yqs')->nullable(); // has negative values
            $table->double('pc_ysa')->nullable(); // has negative values
            $table->integer('pi_mqs')->nullable(); // has negative values
            $table->double('pc_msa')->nullable(); // has negative values
            $table->double('pc_ycs')->nullable(); // has negative values
            $table->double('pc_mcs')->nullable(); // has negative values
            $table->integer('pi_yqa')->nullable();
            $table->integer('pi_boh')->nullable(); // has negative values
            $table->integer('pi_tq')->nullable();
            $table->integer('pi_uq')->nullable();
            $table->text('extra')->nullable(); // mostly "x", some negative
            $table->double('nwf')->nullable();
            $table->text('nwfr')->nullable(); // mixed date/number strings
            $table->integer('ly_purc')->nullable();
            $table->integer('pi_yqr')->nullable();
            $table->double('prod_incr')->nullable();
            $table->integer('prod_uinc')->nullable();
            $table->integer('term')->nullable();
            $table->double('pterm')->nullable();
            $table->double('sr_amt')->nullable();

            $table->double('pr1_r')->nullable();
            $table->double('pr1_a')->nullable();
            $table->double('pr2_r')->nullable();
            $table->double('pr2_a')->nullable();
            $table->double('pr3_r')->nullable();
            $table->double('pr3_a')->nullable();
            $table->double('pr4_r')->nullable();
            $table->double('pr4_a')->nullable();

            $table->text('cate_n')->nullable();
            $table->text('cs1')->nullable();
            $table->text('cs2')->nullable();
            $table->text('cs3')->nullable();
            $table->text('cs4')->nullable();
            $table->text('tag_sel')->nullable();
            $table->text('tag_sel1')->nullable();
            $table->text('tag_sel2')->nullable();
            $table->text('tag_sel3')->nullable();
            $table->text('tag_sel4')->nullable();

            $table->text('prod_ra1c')->nullable();
            $table->text('prod_ra1')->nullable();
            $table->text('prod_ra2c')->nullable();
            $table->text('prod_ra2')->nullable();
            $table->text('prod_ra3c')->nullable();
            $table->text('prod_ra3')->nullable();
            $table->text('prod_ra4c')->nullable();
            $table->text('prod_ra4')->nullable();

            $table->integer('img_ctrl')->nullable();
            $table->text('prod_pre')->nullable(); // True/False text
            $table->text('theme_m')->nullable();
            $table->text('theme_1')->nullable();
            $table->text('feat_m')->nullable();

            $table->text('feat_1')->nullable();
            $table->double('feat_1n')->nullable();
            $table->double('feat_1v')->nullable();
            $table->text('feat_2')->nullable();
            $table->double('feat_2n')->nullable();
            $table->double('feat_2v')->nullable();
            $table->text('feat_3')->nullable();
            $table->double('feat_3n')->nullable();
            $table->double('feat_3v')->nullable();
            $table->text('feat_4')->nullable();
            $table->double('feat_4n')->nullable();
            $table->double('feat_4v')->nullable();
            $table->text('feat_5')->nullable();
            $table->text('feat_6')->nullable();
            $table->text('feat_7')->nullable();
            $table->text('feat_8')->nullable();
            $table->text('feat_9')->nullable();
            $table->text('feat_10')->nullable();
            $table->text('feat_11')->nullable();
            $table->text('feat_12')->nullable();
            $table->text('feat_13')->nullable();
            $table->text('feat_14')->nullable();
            $table->text('feat_15')->nullable();

            $table->text('coni_m')->nullable();
            $table->text('coni_1')->nullable();
            $table->text('coni_2')->nullable();
            $table->text('coni_3')->nullable();

            $table->text('freec1')->nullable();
            $table->text('free_m')->nullable();
            $table->text('freec2')->nullable();
            $table->text('free_1')->nullable();
            $table->text('freec3')->nullable();
            $table->text('free_2')->nullable();
            $table->text('freec4')->nullable();
            $table->text('free_3')->nullable();

            $table->integer('t_color')->nullable();
            $table->text('cap_m')->nullable();
            $table->text('cap_1')->nullable();
            $table->text('cap_2')->nullable();
            $table->text('cap_3')->nullable();
            $table->text('cap_4')->nullable();

            $table->double('pc_pfl')->nullable();
            $table->double('pc_rp')->nullable();
            $table->double('pc_ppa2lp')->nullable();
            $table->double('pc_ppa2wb')->nullable();
            $table->double('pc_wb')->nullable();
            $table->double('pc_ppa2lc')->nullable();
            $table->double('pc_ppa2pg')->nullable();
            $table->double('pc_ppa2ph')->nullable();
            $table->double('pc_ppa2pb')->nullable();
            $table->double('pc_ppa2pd')->nullable();
            $table->double('pc_ppa2pc')->nullable();

            $table->text('prod_nt')->nullable();
            $table->integer('fpo')->nullable();
            $table->integer('tpo')->nullable(); // has negative values
            $table->integer('tpo1')->nullable(); // has negative values
            $table->integer('tpo2')->nullable(); // has negative values
            $table->integer('pi_rl')->nullable();
            $table->integer('pi_rq')->nullable();
            $table->double('lpp_amt')->nullable();
            $table->text('lpp_ref')->nullable(); // e.g. "no PP"
            $table->text('prn_ctrla')->nullable();
            $table->text('attn')->nullable();

            $table->text('p_freec1')->nullable();
            $table->text('p_freec2')->nullable();
            $table->text('p_freec3')->nullable();
            $table->text('p_freec4')->nullable();
            $table->text('p_freec5')->nullable();
            $table->integer('p_freeq1')->nullable();
            $table->integer('p_freeq2')->nullable();
            $table->integer('p_freeq3')->nullable();
            $table->integer('p_freeq4')->nullable();
            $table->integer('p_freeq5')->nullable();
            $table->integer('s_freeq1')->nullable();
            $table->integer('s_freeq2')->nullable();
            $table->integer('s_freeq3')->nullable();
            $table->integer('s_freeq4')->nullable();
            $table->integer('s_freeq5')->nullable();
            $table->text('freec5')->nullable();

            $table->double('vatr')->nullable();
            $table->double('plfob')->nullable();
            $table->text('v_item_d')->nullable();
            $table->double('pc_lsrp')->nullable();
            $table->double('pc_plsrp')->nullable();
            $table->double('pc_wc')->nullable();
            $table->double('pc_ppa2wc')->nullable();
            $table->text('img_grp')->nullable();
            $table->double('pi_fib')->nullable();
            $table->integer('pc_ecwv')->nullable();
            $table->text('pc_cur_c')->nullable();
            $table->text('prod_ct')->nullable();
            $table->double('prod_tf')->nullable();
            $table->double('pc_wa')->nullable();
            $table->double('pc_ppa2wa')->nullable();
            $table->integer('pi_nwt')->nullable();
            $table->integer('pi_nvol')->nullable();
            $table->integer('pi_measur1')->nullable();
            $table->integer('pi_measur2')->nullable();
            $table->integer('pi_measur3')->nullable();
            $table->double('pi_freight')->nullable();
            $table->double('gp1')->nullable();
            $table->double('gp2')->nullable();
            $table->double('gp3')->nullable();
            $table->text('tmpp')->nullable();
            $table->integer('inv2adj')->nullable(); // has negative values

            $table->text('sr1_dt')->nullable();
            $table->text('sr1a_dt')->nullable();
            $table->text('pr1_dt')->nullable();
            $table->text('pr2_dt')->nullable();
            $table->text('pr3_dt')->nullable();
            $table->text('pr4_dt')->nullable();
            $table->text('pr1a_dt')->nullable();
            $table->text('pr2a_dt')->nullable();
            $table->text('pr3a_dt')->nullable();
            $table->text('pr4a_dt')->nullable();
            $table->string('status')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billp_tmp');
    }
};
