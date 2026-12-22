<?php

namespace App\Http\Controllers;

use App\Models\BillPTMP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BillPTmpController extends Controller
{
    public function show_billptmp_page()
    {
        $columns = array_values(array_diff(
            Schema::getColumnListing('billp_tmp'),
            ['id', 'created_at', 'updated_at']
        ));

        return view('lists.billp_tmp', compact('columns'));
    }

    public function masterlist_data(Request $request)
    {
        $columns = array_values(array_diff(
            Schema::getColumnListing('billp_tmp'),
            ['id', 'created_at', 'updated_at']
        ));
        $total = BillPTMP::count();
        $start = max(0, (int) $request->input('start', 0));
        $length = min(100, max(1, (int) $request->input('length', 25)));
        $query = BillPTMP::query();
        $search = trim((string) $request->input('search.value', ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($columns, $search) {
                foreach ($columns as $column) {
                    $builder->orWhere($column, 'like', '%' . $search . '%');
                }
            });
        }

        $filtered = (clone $query)->count();
        $orderIndex = (int) $request->input('order.0.column', 0);
        $orderColumn = $columns[$orderIndex] ?? null;
        $orderDirection = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc'
            ? 'desc'
            : 'asc';

        if ($orderColumn !== null) {
            $query->orderBy($orderColumn, $orderDirection);
        }

        $rows = $query->select($columns)
            ->offset($start)
            ->limit($length)
            ->get();

        return response()->json([
            'draw' => (int) $request->input('draw', 0),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $rows,
        ]);
    }

    public function search_mcode_products(Request $request)
    {
        $validated = $request->validate(['q' => 'nullable|string|max:100']);
        $columns = BillPTMP::mcodePickerColumns();
        $fields = array_values(array_unique(array_merge(
            array_column($columns, 'field'),
            ['serial']
        )));
        $term = trim($validated['q'] ?? '');
        $products = BillPTMP::query()
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($search) use ($term) {
                    $search->where('prod_c', 'like', "%{$term}%")
                        ->orWhere('prod_cn', 'like', "%{$term}%")
                        ->orWhere('prod_n', 'like', "%{$term}%");
                });
            })
            ->orderBy('prod_c')
            ->limit(25)
            ->get($fields);

        return response()->json(['columns' => $columns, 'data' => $products]);
    }

    public function upload_masterlist(Request $request)
    {
        try {
            ini_set('memory_limit', '2048M');
            ini_set('max_execution_time', 300);
            set_time_limit(300);

            $request->validate([
                'masterlist_file' => 'required|file|mimes:xlsx,xls,csv',
            ]);

            $file = $request->file('masterlist_file');
            // NOTE: no IOFactory::load() here — moved into the else branch below

            $columnMap = [
                'A' => 'fshow',
                'B' => 'fshow1',
                'C' => 'fshow2',
                'D' => 'fshow3',
                'E' => 'fshow4',
                'F' => 'fshow5',
                'G' => 'fshow6',
                'H' => 'fshow7',
                'I' => 'fshow8',
                'J' => 'fshow9',
                'K' => 'termper',
                'L' => 'warrmo',
                'M' => 'statrem',
                'N' => 'p_vendorc',
                'O' => 'prod_brc',
                'P' => 'prod_cn',
                'Q' => 'prod_c',
                'R' => 'prod_cr',
                'S' => 'sprd',
                'T' => 'act',
                'U' => 'billptmp_status',
                'V' => 'pp',
                'W' => 'feat_i',
                'X' => 'inv_lvl',
                'Y' => 'pi_imp_lv',
                'Z' => 'pc_ii',
                'AA' => 'prod_r',
                'AB' => 'prn_ctrl',
                'AC' => 'prod_chl',
                'AD' => 'prod_brand',
                'AE' => 'prodbrandn',
                'AF' => 'prod_n',
                'AG' => 'prod_d',
                'AH' => 'free',
                'AI' => 'bi_purch',
                'AJ' => 'serial',
                'AK' => 'bundled',
                'AL' => 'sku1',
                'AM' => 'sku1q',
                'AN' => 'sku1c',
                'AO' => 'sku2',
                'AP' => 'sku2q',
                'AQ' => 'sku2c',
                'AR' => 'sku3',
                'AS' => 'sku3q',
                'AT' => 'sku3c',
                'AU' => 'sku4',
                'AV' => 'sku4q',
                'AW' => 'sku4c',
                'AX' => 'sku5',
                'AY' => 'sku5q',
                'AZ' => 'sku5c',
                'BA' => 'sku6',
                'BB' => 'sku6q',
                'BC' => 'sku6c',
                'BD' => 'pc_fc',
                'BE' => 'pc_nc',
                'BF' => 'pc_c',
                'BG' => 'pc_pf',
                'BH' => 'pc_lp',
                'BI' => 'pc_pa',
                'BJ' => 'pc_lc',
                'BK' => 'pc_pg',
                'BL' => 'pc_ph',
                'BM' => 'pc_pb',
                'BN' => 'pc_pd',
                'BO' => 'pc_pc',
                'BP' => 'pc_pn',
                'BQ' => 'sly_q',
                'BR' => 'sly_a',
                'BS' => 'ly_cg',
                'BT' => 'pi_byear',
                'BU' => 'pi_yqs',
                'BV' => 'pc_ysa',
                'BW' => 'pi_mqs',
                'BX' => 'pc_msa',
                'BY' => 'pc_ycs',
                'BZ' => 'pc_mcs',
                'CA' => 'pi_yqa',
                'CB' => 'pi_boh',
                'CC' => 'pi_tq',
                'CD' => 'pi_uq',
                'CE' => 'extra',
                'CF' => 'nwf',
                'CG' => 'nwfr',
                'CH' => 'ly_purc',
                'CI' => 'pi_yqr',
                'CJ' => 'prod_incr',
                'CK' => 'prod_uinc',
                'CL' => 'term',
                'CM' => 'pterm',
                'CN' => 'sr_amt',
                'CO' => 'pr1_r',
                'CP' => 'pr1_a',
                'CQ' => 'pr2_r',
                'CR' => 'pr2_a',
                'CS' => 'pr3_r',
                'CT' => 'pr3_a',
                'CU' => 'pr4_r',
                'CV' => 'pr4_a',
                'CW' => 'cate_n',
                'CX' => 'cs1',
                'CY' => 'cs2',
                'CZ' => 'cs3',
                'DA' => 'cs4',
                'DB' => 'tag_sel',
                'DC' => 'tag_sel1',
                'DD' => 'tag_sel2',
                'DE' => 'tag_sel3',
                'DF' => 'tag_sel4',
                'DG' => 'prod_ra1c',
                'DH' => 'prod_ra1',
                'DI' => 'prod_ra2c',
                'DJ' => 'prod_ra2',
                'DK' => 'prod_ra3c',
                'DL' => 'prod_ra3',
                'DM' => 'prod_ra4c',
                'DN' => 'prod_ra4',
                'DO' => 'img_ctrl',
                'DP' => 'prod_pre',
                'DQ' => 'theme_m',
                'DR' => 'theme_1',
                'DS' => 'feat_m',
                'DT' => 'feat_1',
                'DU' => 'feat_1n',
                'DV' => 'feat_1v',
                'DW' => 'feat_2',
                'DX' => 'feat_2n',
                'DY' => 'feat_2v',
                'DZ' => 'feat_3',
                'EA' => 'feat_3n',
                'EB' => 'feat_3v',
                'EC' => 'feat_4',
                'ED' => 'feat_4n',
                'EE' => 'feat_4v',
                'EF' => 'feat_5',
                'EG' => 'feat_6',
                'EH' => 'feat_7',
                'EI' => 'feat_8',
                'EJ' => 'feat_9',
                'EK' => 'feat_10',
                'EL' => 'feat_11',
                'EM' => 'feat_12',
                'EN' => 'feat_13',
                'EO' => 'feat_14',
                'EP' => 'feat_15',
                'EQ' => 'coni_m',
                'ER' => 'coni_1',
                'ES' => 'coni_2',
                'ET' => 'coni_3',
                'EU' => 'freec1',
                'EV' => 'free_m',
                'EW' => 'freec2',
                'EX' => 'free_1',
                'EY' => 'freec3',
                'EZ' => 'free_2',
                'FA' => 'freec4',
                'FB' => 'free_3',
                'FC' => 't_color',
                'FD' => 'cap_m',
                'FE' => 'cap_1',
                'FF' => 'cap_2',
                'FG' => 'cap_3',
                'FH' => 'cap_4',
                'FI' => 'pc_pfl',
                'FJ' => 'pc_rp',
                'FK' => 'pc_ppa2lp',
                'FL' => 'pc_ppa2wb',
                'FM' => 'pc_wb',
                'FN' => 'pc_ppa2lc',
                'FO' => 'pc_ppa2pg',
                'FP' => 'pc_ppa2ph',
                'FQ' => 'pc_ppa2pb',
                'FR' => 'pc_ppa2pd',
                'FS' => 'pc_ppa2pc',
                'FT' => 'prod_nt',
                'FU' => 'fpo',
                'FV' => 'tpo',
                'FW' => 'tpo1',
                'FX' => 'tpo2',
                'FY' => 'pi_rl',
                'FZ' => 'pi_rq',
                'GA' => 'lpp_amt',
                'GB' => 'lpp_ref',
                'GC' => 'prn_ctrla',
                'GD' => 'attn',
                'GE' => 'p_freec1',
                'GF' => 'p_freec2',
                'GG' => 'p_freec3',
                'GH' => 'p_freec4',
                'GI' => 'p_freec5',
                'GJ' => 'p_freeq1',
                'GK' => 'p_freeq2',
                'GL' => 'p_freeq3',
                'GM' => 'p_freeq4',
                'GN' => 'p_freeq5',
                'GO' => 's_freeq1',
                'GP' => 's_freeq2',
                'GQ' => 's_freeq3',
                'GR' => 's_freeq4',
                'GS' => 's_freeq5',
                'GT' => 'freec5',
                'GU' => 'vatr',
                'GV' => 'plfob',
                'GW' => 'v_item_d',
                'GX' => 'pc_lsrp',
                'GY' => 'pc_plsrp',
                'GZ' => 'pc_wc',
                'HA' => 'pc_ppa2wc',
                'HB' => 'img_grp',
                'HC' => 'pi_fib',
                'HD' => 'pc_ecwv',
                'HE' => 'pc_cur_c',
                'HF' => 'prod_ct',
                'HG' => 'prod_tf',
                'HH' => 'pc_wa',
                'HI' => 'pc_ppa2wa',
                'HJ' => 'pi_nwt',
                'HK' => 'pi_nvol',
                'HL' => 'pi_measur1',
                'HM' => 'pi_measur2',
                'HN' => 'pi_measur3',
                'HO' => 'pi_freight',
                'HP' => 'gp1',
                'HQ' => 'gp2',
                'HR' => 'gp3',
                'HS' => 'tmpp',
                'HT' => 'inv2adj',
                'HU' => 'sr1_dt',
                'HV' => 'sr1a_dt',
                'HW' => 'pr1_dt',
                'HX' => 'pr2_dt',
                'HY' => 'pr3_dt',
                'HZ' => 'pr4_dt',
                'IA' => 'pr1a_dt',
                'IB' => 'pr2a_dt',
                'IC' => 'pr3a_dt',
                'ID' => 'pr4a_dt',
            ];

            $masterlist_values = [];
            $extension = strtolower($file->getClientOriginalExtension());

            if ($extension === 'csv') {
                $handle = fopen($file->getPathname(), 'r');
                $rowIndex = 0;
                $columnLetters = array_keys($columnMap);

                while (($row = fgetcsv($handle)) !== false) {
                    $rowIndex++;
                    if ($rowIndex == 1) continue;

                    $rowData = [];
                    foreach ($columnLetters as $i => $col) {
                        $field = $columnMap[$col];
                        $rowData[$field] = $row[$i] ?? null;
                    }

                    // Convert empty strings to null so numeric/date columns don't choke
                    $rowData = array_map(function ($value) {
                        return ($value === '' ? null : $value);
                    }, $rowData);

                    if (empty(array_filter($rowData))) continue;

                    $rowData['created_at'] = now();
                    $rowData['updated_at'] = now();
                    $masterlist_values[] = $rowData;
                }
                fclose($handle);
            } else {
                $spreadsheet = IOFactory::load($file->getPathname());
                $sheet = $spreadsheet->getSheet(0);
                $allRows = $sheet->toArray(null, true, true, true);

                foreach ($allRows as $rowIndex => $row) {
                    if ($rowIndex == 1) continue;

                    $rowData = [];
                    foreach ($columnMap as $col => $field) {
                        $rowData[$field] = $row[$col] ?? null;
                    }

                    if (empty(array_filter($rowData))) continue;

                    $rowData['created_at'] = now();
                    $rowData['updated_at'] = now();
                    $masterlist_values[] = $rowData;
                }
            }

            $check_num_of_rows = BillPTMP::count();
            if ($check_num_of_rows > 0) {
                BillPTMP::truncate();
            }

            foreach (array_chunk($masterlist_values, 150) as $chunk) {
                BillPTMP::insert($chunk);
            }

            return response()->json([
                'message' => 'Upload successful',
                'rows_inserted' => count($masterlist_values),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function upload_masterlist(Request $request)
    // {


    //     try {
    //         // ... your existing code ...
    //         ini_set('memory_limit', '2048M');
    //         ini_set('max_execution_time', 300); // 5 minutes, just for testing
    //         set_time_limit(300);
    //         $request->validate([
    //             'masterlist_file' => 'required|file|mimes:xlsx,xls,csv',
    //         ]);

    //         $file = $request->file('masterlist_file');

    //         $spreadsheet = IOFactory::load($file->getPathname());
    //         $sheet = $spreadsheet->getSheet(0); // <-- index-based, not getSheetByName

    //         $lastRow = $sheet->getHighestRow();

    //         $columnMap = [
    //             'A' => 'fshow',
    //             'B' => 'fshow1',
    //             'C' => 'fshow2',
    //             'D' => 'fshow3',
    //             'E' => 'fshow4',
    //             'F' => 'fshow5',
    //             'G' => 'fshow6',
    //             'H' => 'fshow7',
    //             'I' => 'fshow8',
    //             'J' => 'fshow9',
    //             'K' => 'termper',
    //             'L' => 'warrmo',
    //             'M' => 'statrem',
    //             'N' => 'p_vendorc',
    //             'O' => 'prod_brc',
    //             'P' => 'prod_cn',
    //             'Q' => 'prod_c',
    //             'R' => 'prod_cr',
    //             'S' => 'sprd',
    //             'T' => 'act',
    //             'U' => 'status',
    //             'V' => 'pp',
    //             'W' => 'feat_i',
    //             'X' => 'inv_lvl',
    //             'Y' => 'pi_imp_lv',
    //             'Z' => 'pc_ii',
    //             'AA' => 'prod_r',
    //             'AB' => 'prn_ctrl',
    //             'AC' => 'prod_chl',
    //             'AD' => 'prod_brand',
    //             'AE' => 'prodbrandn',
    //             'AF' => 'prod_n',
    //             'AG' => 'prod_d',
    //             'AH' => 'free',
    //             'AI' => 'bi_purch',
    //             'AJ' => 'serial',
    //             'AK' => 'bundled',

    //             'AL' => 'sku1',
    //             'AM' => 'sku1q',
    //             'AN' => 'sku1c',

    //             'AO' => 'sku2',
    //             'AP' => 'sku2q',
    //             'AQ' => 'sku2c',

    //             'AR' => 'sku3',
    //             'AS' => 'sku3q',
    //             'AT' => 'sku3c',

    //             'AU' => 'sku4',
    //             'AV' => 'sku4q',
    //             'AW' => 'sku4c',

    //             'AX' => 'sku5',
    //             'AY' => 'sku5q',
    //             'AZ' => 'sku5c',

    //             'BA' => 'sku6',
    //             'BB' => 'sku6q',
    //             'BC' => 'sku6c',

    //             'BD' => 'pc_fc',
    //             'BE' => 'pc_nc',
    //             'BF' => 'pc_c',
    //             'BG' => 'pc_pf',
    //             'BH' => 'pc_lp',
    //             'BI' => 'pc_pa',
    //             'BJ' => 'pc_lc',
    //             'BK' => 'pc_pg',
    //             'BL' => 'pc_ph',
    //             'BM' => 'pc_pb',
    //             'BN' => 'pc_pd',
    //             'BO' => 'pc_pc',
    //             'BP' => 'pc_pn',
    //             'BQ' => 'sly_q',
    //             'BR' => 'sly_a',
    //             'BS' => 'ly_cg',
    //             'BT' => 'pi_byear',
    //             'BU' => 'pi_yqs',
    //             'BV' => 'pc_ysa',
    //             'BW' => 'pi_mqs',
    //             'BX' => 'pc_msa',
    //             'BY' => 'pc_ycs',
    //             'BZ' => 'pc_mcs',
    //             'CA' => 'pi_yqa',
    //             'CB' => 'pi_boh',
    //             'CC' => 'pi_tq',
    //             'CD' => 'pi_uq',
    //             'CE' => 'extra',
    //             'CF' => 'nwf',
    //             'CG' => 'nwfr',
    //             'CH' => 'ly_purc',
    //             'CI' => 'pi_yqr',
    //             'CJ' => 'prod_incr',
    //             'CK' => 'prod_uinc',
    //             'CL' => 'term',
    //             'CM' => 'pterm',
    //             'CN' => 'sr_amt',
    //             'CO' => 'pr1_r',
    //             'CP' => 'pr1_a',
    //             'CQ' => 'pr2_r',
    //             'CR' => 'pr2_a',
    //             'CS' => 'pr3_r',
    //             'CT' => 'pr3_a',
    //             'CU' => 'pr4_r',
    //             'CV' => 'pr4_a',
    //             'CW' => 'cate_n',
    //             'CX' => 'cs1',
    //             'CY' => 'cs2',
    //             'CZ' => 'cs3',
    //             'DA' => 'cs4',
    //             'DB' => 'tag_sel',
    //             'DC' => 'tag_sel1',
    //             'DD' => 'tag_sel2',
    //             'DE' => 'tag_sel3',
    //             'DF' => 'tag_sel4',
    //             'DG' => 'prod_ra1c',
    //             'DH' => 'prod_ra1',
    //             'DI' => 'prod_ra2c',
    //             'DJ' => 'prod_ra2',
    //             'DK' => 'prod_ra3c',
    //             'DL' => 'prod_ra3',
    //             'DM' => 'prod_ra4c',
    //             'DN' => 'prod_ra4',
    //             'DO' => 'img_ctrl',
    //             'DP' => 'prod_pre',
    //             'DQ' => 'theme_m',
    //             'DR' => 'theme_1',
    //             'DS' => 'feat_m',
    //             'DT' => 'feat_1',
    //             'DU' => 'feat_1n',
    //             'DV' => 'feat_1v',
    //             'DW' => 'feat_2',
    //             'DX' => 'feat_2n',
    //             'DY' => 'feat_2v',
    //             'DZ' => 'feat_3',
    //             'EA' => 'feat_3n',
    //             'EB' => 'feat_3v',
    //             'EC' => 'feat_4',
    //             'ED' => 'feat_4n',
    //             'EE' => 'feat_4v',
    //             'EF' => 'feat_5',
    //             'EG' => 'feat_6',
    //             'EH' => 'feat_7',
    //             'EI' => 'feat_8',
    //             'EJ' => 'feat_9',
    //             'EK' => 'feat_10',
    //             'EL' => 'feat_11',
    //             'EM' => 'feat_12',
    //             'EN' => 'feat_13',
    //             'EO' => 'feat_14',
    //             'EP' => 'feat_15',
    //             'EQ' => 'coni_m',
    //             'ER' => 'coni_1',
    //             'ES' => 'coni_2',
    //             'ET' => 'coni_3',
    //             'EU' => 'freec1',
    //             'EV' => 'free_m',
    //             'EW' => 'freec2',
    //             'EX' => 'free_1',
    //             'EY' => 'freec3',
    //             'EZ' => 'free_2',
    //             'FA' => 'freec4',
    //             'FB' => 'free_3',
    //             'FC' => 't_color',
    //             'FD' => 'cap_m',
    //             'FE' => 'cap_1',
    //             'FF' => 'cap_2',
    //             'FG' => 'cap_3',
    //             'FH' => 'cap_4',
    //             'FI' => 'pc_pfl',
    //             'FJ' => 'pc_rp',
    //             'FK' => 'pc_ppa2lp',
    //             'FL' => 'pc_ppa2wb',
    //             'FM' => 'pc_wb',
    //             'FN' => 'pc_ppa2lc',
    //             'FO' => 'pc_ppa2pg',
    //             'FP' => 'pc_ppa2ph',
    //             'FQ' => 'pc_ppa2pb',
    //             'FR' => 'pc_ppa2pd',
    //             'FS' => 'pc_ppa2pc',
    //             'FT' => 'prod_nt',
    //             'FU' => 'fpo',
    //             'FV' => 'tpo',
    //             'FW' => 'tpo1',
    //             'FX' => 'tpo2',
    //             'FY' => 'pi_rl',
    //             'FZ' => 'pi_rq',
    //             'GA' => 'lpp_amt',
    //             'GB' => 'lpp_ref',
    //             'GC' => 'prn_ctrla',
    //             'GD' => 'attn',
    //             'GE' => 'p_freec1',
    //             'GF' => 'p_freec2',
    //             'GG' => 'p_freec3',
    //             'GH' => 'p_freec4',
    //             'GI' => 'p_freec5',
    //             'GJ' => 'p_freeq1',
    //             'GK' => 'p_freeq2',
    //             'GL' => 'p_freeq3',
    //             'GM' => 'p_freeq4',
    //             'GN' => 'p_freeq5',
    //             'GO' => 's_freeq1',
    //             'GP' => 's_freeq2',
    //             'GQ' => 's_freeq3',
    //             'GR' => 's_freeq4',
    //             'GS' => 's_freeq5',
    //             'GT' => 'freec5',
    //             'GU' => 'vatr',
    //             'GV' => 'plfob',
    //             'GW' => 'v_item_d',
    //             'GX' => 'pc_lsrp',
    //             'GY' => 'pc_plsrp',
    //             'GZ' => 'pc_wc',
    //             'HA' => 'pc_ppa2wc',
    //             'HB' => 'img_grp',
    //             'HC' => 'pi_fib',
    //             'HD' => 'pc_ecwv',
    //             'HE' => 'pc_cur_c',
    //             'HF' => 'prod_ct',
    //             'HG' => 'prod_tf',
    //             'HH' => 'pc_wa',
    //             'HI' => 'pc_ppa2wa',
    //             'HJ' => 'pi_nwt',
    //             'HK' => 'pi_nvol',
    //             'HL' => 'pi_measur1',
    //             'HM' => 'pi_measur2',
    //             'HN' => 'pi_measur3',
    //             'HO' => 'pi_freight',
    //             'HP' => 'gp1',
    //             'HQ' => 'gp2',
    //             'HR' => 'gp3',
    //             'HS' => 'tmpp',
    //             'HT' => 'inv2adj',
    //             'HU' => 'sr1_dt',
    //             'HV' => 'sr1a_dt',
    //             'HW' => 'pr1_dt',
    //             'HX' => 'pr2_dt',
    //             'HY' => 'pr3_dt',
    //             'HZ' => 'pr4_dt',
    //             'IA' => 'pr1a_dt',
    //             'IB' => 'pr2a_dt',
    //             'IC' => 'pr3a_dt',
    //             'ID' => 'pr4a_dt',
    //         ];

    //         $masterlist_values = [];
    //         $extension = strtolower($file->getClientOriginalExtension());

    //         if ($extension === 'csv') {
    //             // Native CSV reading — much faster than PhpSpreadsheet for plain CSV
    //             $handle = fopen($file->getPathname(), 'r');
    //             $rowIndex = 0;
    //             $columnLetters = array_keys($columnMap); // ['A', 'B', 'C', ...] in order

    //             while (($row = fgetcsv($handle)) !== false) {
    //                 $rowIndex++;
    //                 if ($rowIndex == 1) {
    //                     continue; // skip header
    //                 }

    //                 $rowData = [];
    //                 foreach ($columnLetters as $i => $col) {
    //                     $field = $columnMap[$col];
    //                     $rowData[$field] = $row[$i] ?? null;
    //                 }

    //                 if (empty(array_filter($rowData))) {
    //                     continue;
    //                 }

    //                 $rowData['created_at'] = now();
    //                 $rowData['updated_at'] = now();
    //                 $masterlist_values[] = $rowData;
    //             }
    //             fclose($handle);
    //         } else {
    //             // xlsx / xls — use toArray() instead of per-cell getCell()
    //             $spreadsheet = IOFactory::load($file->getPathname());
    //             $sheet = $spreadsheet->getSheet(0);
    //             $allRows = $sheet->toArray(null, true, true, true);

    //             foreach ($allRows as $rowIndex => $row) {
    //                 if ($rowIndex == 1) {
    //                     continue;
    //                 }

    //                 $rowData = [];
    //                 foreach ($columnMap as $col => $field) {
    //                     $rowData[$field] = $row[$col] ?? null;
    //                 }

    //                 if (empty(array_filter($rowData))) {
    //                     continue;
    //                 }

    //                 $rowData['created_at'] = now();
    //                 $rowData['updated_at'] = now();
    //                 $masterlist_values[] = $rowData;
    //             }
    //         }
    //     } catch (\Throwable $e) {
    //         return response()->json([
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }
}
