<?php

use App\Http\Controllers\Portal\CompanyController;
use App\Http\Controllers\Portal\ExcelController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\MediaController;
use App\Http\Controllers\Portal\PerspectiveController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/company', [CompanyController::class, 'index'])->name('company');
    Route::post('/company/refresh-permissions-cache', [CompanyController::class, 'refresh'])->name('company.refresh');
    Route::get('/company/{cipher}/activate', [CompanyController::class, 'activate'])->name('company.activate');
    Route::get('/company/{uuid}/logo', [CompanyController::class, 'retrieve'])->name('logo.retrieve');
    Route::get('/company/{uuid}/icon', [CompanyController::class, 'retrieveIcon'])->name('icon.retrieve');

    //Settings
    Route::get('/settings/dip-list', [PerspectiveController::class, 'dip_index'])->name('settings.dip-list');
    Route::get('/settings/dip-create', [PerspectiveController::class, 'dip_create'])->name('settings.dip-create');
    Route::get('/settings/dip-edit', [PerspectiveController::class, 'dip_edit'])->name('settings.dip-edit');
    Route::view('settings/cashflow/categories', 'portal.settings.cashflow.categories')->name('cashflow-categories');

    //Excel Report
    Route::get('/reports/sales-xlsx', [ExcelController::class, 'generateSalesOrders'])->name('reports.sales-xlsx');
    Route::get('/reports/invoices-xlsx', [ExcelController::class, 'generateInvoices'])->name('reports.invoices-xlsx');
    Route::get('/reports/receipts-xlsx', [ExcelController::class, 'generateReceipts'])->name('reports.receipts-xlsx');

    //Multiple Upload
    Route::get('/media-files/{folder}/{model}/{id}', [MediaController::class, 'index'])->name('media-files.index');
    Route::post('/media-files/multiple/store/{folder}/{model}/{id}',[MediaController::class, 'multipleStore'])->name('media-files.multipleStore');
    Route::get('/media-files/{uuid}/attachment', [MediaController::class, 'retrieve'])->name('media-files.retrieve');
    Route::get('/media-files/{uuid}/attachment-img', [MediaController::class, 'retrieveImg'])->name('media-files.retrieveImg');

    Route::group(['prefix'=>'company', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'.'], function () {
});
});
