<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillPTMP extends Model
{
    use HasFactory;

    protected $table = 'billp_tmp';
    protected $guarded = [];

    public static function mcodePickerColumns(): array
    {
        return [
            ['label' => 'CODE', 'field' => 'prod_c'],
            ['label' => 'NEWCODE', 'field' => 'prod_cn'],
            ['label' => 'BRAND', 'field' => 'prodbrandn'],
            ['label' => 'MODEL NAME', 'field' => 'prod_n'],
            ['label' => 'FREE', 'field' => 'free'],
            ['label' => 'RP', 'field' => 'pc_rp'],
            ['label' => 'SRP', 'field' => 'pc_pa'],
            ['label' => 'LC', 'field' => 'pc_lc'],
            ['label' => 'WA', 'field' => 'pc_wa'],
            ['label' => 'AP', 'field' => 'pc_pd'],
            ['label' => 'PLFOB', 'field' => 'pc_fc'],
            ['label' => 'PLFOBVAT', 'field' => 'nwf'],
            ['label' => 'DP', 'field' => 'pc_pd'],
            ['label' => 'PS', 'field' => 'sprd'],
            ['label' => 'PO', 'field' => 'billptmp_status'],
            ['label' => 'LV', 'field' => 'pi_imp_lv'],
            ['label' => 'WH', 'field' => 'act'],
            ['label' => 'PLY', 'field' => 'ly_purc'],
            ['label' => 'SLY', 'field' => 'sly_q'],
            ['label' => 'BOH_LY', 'field' => 'pi_byear'],
            ['label' => '', 'field' => 'pi_yqa'],
            ['label' => 'AFF_LY', 'field' => 'pi_uq'],
            ['label' => 'PROD_D', 'field' => 'prod_d'],
            ['label' => 'BUNDLE', 'field' => 'bundled'],
            ['label' => 'PURCH_FREE', 'field' => 'free'],
            ['label' => 'SKU1', 'field' => 'sku1'],
            ['label' => 'Q1', 'field' => 'sku1q'],
            ['label' => 'SKU2', 'field' => 'sku2'],
            ['label' => 'Q2', 'field' => 'sku2q'],
            ['label' => 'SKU3', 'field' => 'sku3'],
            ['label' => 'Q3', 'field' => 'sku3q'],
            ['label' => 'SKU4', 'field' => 'sku4'],
            ['label' => 'Q4', 'field' => 'sku4q'],
            ['label' => 'SKU5', 'field' => 'sku5'],
            ['label' => 'Q5', 'field' => 'sku5q'],
            ['label' => 'SKU6', 'field' => 'sku6'],
            ['label' => 'Q6', 'field' => 'sku6q'],
        ];
    }
}
