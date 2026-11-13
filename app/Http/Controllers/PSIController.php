<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PSIController extends Controller
{
    //

    // public function psiReport()
    // {
    //     return view('psi_report');
    // }

    public function index()
    {
        return view('psi_report'); // change to your blade file name
    }

    public function data()
    {
        $query = DB::table('billp_tmp')->select([
            'id',
            'prod_c',
            'prod_cn',
            'prodbrandn',
            'prod_n',
            'free',
            'pc_rp',
            'pc_pa',
            'pc_lc',
            'pc_wa',
            'pc_pd',
            'pc_fc',
            'nwf',
            'sprd',
            'billptmp_status',
            'pi_imp_lv',
            'act',
            'ly_purc',
            'sly_q',
            'pi_byear',
            'pi_yqa',
            'pi_uq',
        ]);

        return DataTables::of($query)->make(true);
    }
}
