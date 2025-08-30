<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\PinController;
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ChequeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\LookupController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TransferController;
use App\Http\Controllers\Admin\BeneficiaryController;
use App\Http\Controllers\Admin\CollectionStationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/', function () {
//    return view('welcome');
//})->middleware('restrict_registration', 'redirect_if_no_user');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return Inertia\Inertia::render('Dashboard');
})->name('dashboard');

Route::middleware(['auth:sanctum', 'verified', 'inertia_request', 'checkUserPassword'])->group(function () {

    Route::get('suppliers/export', [SupplierController::class, 'export'])->name('supplier-export');
    Route::get('customers/search/', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('customers/filter/', [CustomerController::class, 'filter'])->name('customers.filter');
    Route::get('customers/sort/', [CustomerController::class, 'sort'])->name('customers.sort');
    Route::get('export/{id}', [RateController::class, 'export'])->name('export-supplier-rate');
    Route::get('export/station/{id}', [RateController::class, 'exportStation'])->name('export-supplier-station');

    Route::get('imports', [ImportController::class, 'index'])->name('imports.index');
    Route::post('imports/store', [ImportController::class, 'store'])->name('imports.store');
    Route::get('reports', [ReportController::class, 'index'])->name('report.index');
    Route::get('report/export', [ReportController::class, 'export'])->name('report.export');
    Route::get('report/export/pdf', [ReportController::class, 'exportPdf'])->name('report.export.pdf');
    Route::resource('customers', CustomerController::class);
    Route::get('add/customer/transaction/{id}', [CustomerController::class, 'addCustomerTransaction'])->name('customer.transaction');

    Route::get('add/transaction/{id}', [CustomerController::class, 'Transaction'])->name('transaction');

    Route::get('export/transfer/{id}', [CustomerController::class, 'exportCustomerTransfer'])->name('export-customer-transfer');
    Route::get('export/payment/{id}', [CustomerController::class, 'exportCustomerPayment'])->name('export-customer-payment');
    Route::resource('suppliers', SupplierController::class);
    Route::resource('transfers', TransferController::class);
    Route::resource('lookups', LookupController::class);

    Route::resource('cheques', ChequeController::class);
    Route::resource('stations', CollectionStationController::class);
    Route::get('collections', [CollectionStationController::class, 'collectionStation'])->name('collections');;

    Route::resource('payments', PaymentController::class);
    Route::resource('pins', PinController::class);
    Route::resource('users', UserController::class);
    Route::resource('settings', SettingController::class);
    Route::resource('rates', RateController::class);
    Route::get('rate/edit/{id}', [RateController::class, 'rateEdit'])->name('rateEdit');
    Route::resource('beneficiaries', BeneficiaryController::class);
    Route::get('add/beneficiary/{id}', [BeneficiaryController::class, 'addBeneficiary'])->name('add-beneficiary');
    Route::get('/search', [TransferController::class, 'searchCustomer'])->name('search');
    Route::patch('/update/customer/{id}', [TransferController::class, 'updateCustomer']);
    Route::get('/customer/payment/search/{id}', [CustomerController::class, 'transactionSearch'])->name('customer-payment-search');
    Route::get('/search/supplier', [TransferController::class, 'searchSupplier'])->name('search-supplier');
    Route::get('/search/rate', [TransferController::class, 'searchRate'])->name('search-rate');
    Route::get('/search/bank', [TransferController::class, 'searchBank'])->name('search-bank');
    Route::get('search-receiver', [TransferController::class, 'searchReceiver'])->name('search-receiver');
    Route::get('/search-beneficiary-account', [TransferController::class, 'searchBeneficiaryAccount'])->name('search-beneficiary-account');

});

Route::get('create/password', [UserController::class, 'createPassword'])->name('create-password');
Route::post('update/password', [UserController::class, 'updatePassword'])->name('update-password');
