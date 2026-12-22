<?php

use App\Http\Controllers\AdjustController;
use App\Http\Controllers\ArrivalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillPTmpController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BreakController;
use App\Http\Controllers\DlistController;
use App\Http\Controllers\DsccrController;
use App\Http\Controllers\DscrrImportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\PickingController;
use App\Http\Controllers\POController;
use App\Http\Controllers\POBController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\PSIController;
use App\Http\Controllers\ReleasingController;
use App\Http\Controllers\RSFormController;
use App\Http\Controllers\RSSummaryController;
use App\Http\Controllers\TSFormController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
});

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/show_users_page', [UserController::class, 'show_users_page'])->name('show_users_page');
Route::get('/display_users', [UserController::class, 'display_users'])->name('display_users');
Route::get('/display_user_approvers', [UserController::class, 'display_user_approvers'])->name('display_user_approvers');
Route::post('/save_user_approver', [UserController::class, 'save_user_approver'])->name('save_user_approver');
Route::post('/addUserFormdata', [UserController::class, 'addUserFormdata'])->name('addUserFormdata');
Route::post('/updateUserDetails', [UserController::class, 'updateUserDetails'])->name('updateUserDetails');

Route::get('/show_inventory', [InventoryController::class, 'show_inventory'])->name('show_inventory');
Route::post('/upload_psi_summary_file', [InventoryController::class, 'upload_psi_summary_file'])->name('upload_psi_summary_file');
Route::get('/get_inventory_data', [InventoryController::class, 'get_inventory_data'])->name('get_inventory_data');
Route::post('/serialized_item', [InventoryController::class, 'serialized_item'])->name('serialized_item');
Route::get('/get_serialized_data', [InventoryController::class, 'get_serialized_data'])->name('get_serialized_data');
Route::post('/add_serialized_items', [InventoryController::class, 'add_serialized_items'])->name('add_serialized_items');

Route::get('/show_adjust_page', [AdjustController::class, 'show_adjust_page'])->name('show_adjust_page');
Route::get('/get_next_doc_id', [AdjustController::class, 'get_next_doc_id'])->name('get_next_doc_id');
Route::post('/save_adjust_data', [AdjustController::class, 'save_adjust_data'])->name('save_adjust_data');
Route::get('/show_adjust_monitoring', [AdjustController::class, 'show_adjust_monitoring'])->name('show_adjust_monitoring');
Route::get('/display_adjust_data', [AdjustController::class, 'display_adjust_data'])->name('display_adjust_data');
Route::post('/approved_adjust', [AdjustController::class, 'approved_adjust'])->name('approved_adjust');
Route::get('/display_adjust_items/{doc_id}', [AdjustController::class, 'display_adjust_items'])->name('display_adjust_items');
Route::get('/display_adjust_serials/{doc_id}', [AdjustController::class, 'display_adjust_serials'])->name('display_adjust_serials');

Route::get('/show_break_page', [BreakController::class, 'show_break_page'])->name('show_break_page');
Route::get('/get_brk_next_doc_id', [BreakController::class, 'get_brk_next_doc_id'])->name('get_brk_next_doc_id');
Route::post('/save_break_data', [BreakController::class, 'save_break_data'])->name('save_break_data');
Route::get('/show_break_monitoring', [BreakController::class, 'show_break_monitoring'])->name('show_break_monitoring');
Route::get('/display_break_data', [BreakController::class, 'display_break_data'])->name('display_break_data');
Route::post('/approved_break', [BreakController::class, 'approved_break'])->name('approved_break');
Route::get('/display_break_items/{doc_id}', [BreakController::class, 'display_break_items'])->name('display_break_items');
Route::get('/display_break_serials/{doc_id}', [BreakController::class, 'display_break_serials'])->name('display_break_serials');


Route::get('show_po_page', [POController::class, 'show_po_page'])->name('show_po_page');
Route::post('upload_po_file', [POController::class, 'upload_po_file'])->name('upload_po_file');

Route::get('/show_pricelist', [PriceListController::class, 'show_pricelist'])->name('show_pricelist');
Route::post('/upload_pricelist', [PriceListController::class, 'upload_pricelist'])->name('upload_pricelist');

Route::get('/show_billptmp_page', [BillPTmpController::class, 'show_billptmp_page'])->name('show_billptmp_page');
Route::get('/search_mcode_products', [BillPTmpController::class, 'search_mcode_products'])->name('search_mcode_products');
Route::get('/masterlist_data', [BillPTmpController::class, 'masterlist_data'])->name('masterlist_data');
Route::post('/upload_masterlist', [BillPTmpController::class, 'upload_masterlist'])->name('upload_masterlist');

Route::get('/get_dlist_data', [DlistController::class, 'get_dlist_data'])->name('get_dlist_data');
Route::get('/show_dlist_uploader', [DlistController::class, 'show_dlist_uploader'])->name('show_dlist_uploader');
Route::post('/upload_dlist', [DlistController::class, 'upload_dlist'])->name('upload_dlist');

Route::get('/show_branches', [BranchController::class, 'show_branches'])->name('show_branches');
Route::get('/display_branches', [BranchController::class, 'display_branches'])->name('display_branches');
Route::post('/add_branch_data', [BranchController::class, 'add_branch_data'])->name('add_branch_data');
Route::post('/update_branch_data', [BranchController::class, 'update_branch_data'])->name('update_branch_data');
Route::post('/delete_branch_data', [BranchController::class, 'delete_branch_data'])->name('delete_branch_data');

Route::get('/show_rsform', [RSFormController::class, 'show_rsform'])->name('show_rsform');
Route::get('/api/dlist/search', [RSFormController::class, 'search']);
Route::post('/save_rs_data', [RSFormController::class, 'save_rs_data'])->name('save_rs_data');
Route::get('/get_next_rs_no', [RSFormController::class, 'get_next_rs_no'])->name('get_next_rs_no');
Route::post('/check_bundle', [RSFormController::class, 'check_bundle'])->name('check_bundle');
Route::post('/get_address', [RSFormController::class, 'get_address'])->name('get_address');

Route::get('/show_rssummary', [RSSummaryController::class, 'show_rssummary'])->name('show_rssummary');
Route::get('/display_rs_summary', [RSSummaryController::class, 'display_rs_summary'])->name('display_rs_summary');
Route::get('/display_rs_items/{rs_no}', [RSSummaryController::class, 'display_rs_items'])->name('display_rs_items');
Route::post('/approve_rs', [RSSummaryController::class, 'approve_rs'])->name('approve_rs');
Route::post('/reject_rs', [RSSummaryController::class, 'reject_rs'])->name('reject_rs');
Route::post('/check-approver', [RSSummaryController::class, 'check_approver'])
    ->name('check_approver');

Route::get('/show_tsform', [TSFormController::class, 'show_tsform'])->name('show_tsform');
Route::get('/api/ts/products', [TSFormController::class, 'search_ts_products'])->name('search_ts_products');
Route::post('/print_ts', [TSFormController::class, 'print_ts'])->name('print_ts');
Route::post('/save_intransit_ts', [TSFormController::class, 'save_intransit_ts'])->name('save_intransit_ts');
Route::get('/show_ts_monitoring', [TSFormController::class, 'show_ts_monitoring'])->name('show_ts_monitoring');
Route::get('/display_ts_monitoring', [TSFormController::class, 'display_ts_monitoring'])->name('display_ts_monitoring');
Route::post('/get_ts_details', [TSFormController::class, 'get_ts_details'])->name('get_ts_details');
Route::post('/save_received_qty', [TSFormController::class, 'save_received_qty'])->name('save_received_qty');
Route::post('/received_ts', [TSFormController::class, 'received_ts'])->name('received_ts');
Route::post('/return_ts', [TSFormController::class, 'return_ts'])->name('return_ts');


Route::get('/show_picker_form_page', [PickingController::class, 'show_picker_form_page'])->name('show_picker_form_page');
Route::post('/get_rs_data_for_picking', [PickingController::class, 'get_rs_data_for_picking'])->name('get_rs_data_for_picking');
Route::get('/display_for_picking', [PickingController::class, 'display_for_picking'])->name('display_for_picking');
Route::get('/display_picking_items/{rs_no}', [PickingController::class, 'display_picking_items'])->name('display_picking_items');
Route::post('/save_rs_serialized_data', [PickingController::class, 'save_rs_serialized_data'])->name('save_rs_serialized_data');
Route::post('/save_final_qty', [PickingController::class, 'save_final_qty'])->name('save_final_qty');

// Route::get('/dsccPage', [DsccrController::class, 'dsccPage'])->name('dsccPage');
// Route::post('/dscrr/upload', [DsccrController::class, 'store'])->name('dscrr.upload');
Route::get('/dsccPage', [DsccrController::class, 'dsccPage'])->name('dsccPage');
Route::get('/dscrrMonitoring', [DsccrController::class, 'dscrrMonitoring'])->name('dscrrMonitoring');
Route::get('/dscrrMonitoringPage', [DsccrController::class, 'dscrrMonitoringPage'])->name('dscrrMonitoringPage');
Route::post('/dscrr/upload', [DscrrImportController::class, 'upload'])->name('dscrr.upload');
Route::post('/insert_dscrr_data', [DscrrImportController::class, 'insert_dscrr_data'])->name('insert_dscrr_data');

Route::get('/show_releasing_form_page', [ReleasingController::class, 'show_releasing_form_page'])->name('show_releasing_form_page');
Route::post('/get_rs_data_for_releasing', [ReleasingController::class, 'get_rs_data_for_releasing'])->name('get_rs_data_for_releasing');
Route::get('/get_serialized_items/{rs_no}', [ReleasingController::class, 'get_serialized_items'])->name('get_serialized_items');

Route::get('/show_arrival_page', [ArrivalController::class, 'show_arrival_page'])->name('show_arrival_page');
Route::post('/get_po_data', [ArrivalController::class, 'get_po_data'])->name('get_po_data');

// Route::post('/psiReport', [PSIController::class, 'psiReport'])->name('psiReport');
Route::get('/psi-report', [PSIController::class, 'index'])->name('psi_report');
Route::get('/psi-report/data', [PSIController::class, 'data'])->name('psi_report_data');
Route::get('/psi-report/export', [PSIController::class, 'export'])->name('psi_report_export');

Route::get('/pob', [POBController::class, 'index'])->name('pob');
Route::post('/pob/upload', [POBController::class, 'upload'])->name('pob.upload');
Route::post('/pob/receive', [POBController::class, 'receive'])->name('pob.receive');
Route::get('/pob/data', [POBController::class, 'data'])->name('pob.data');


Route::get('/test', [PSIController::class, 'test'])->name('test');
