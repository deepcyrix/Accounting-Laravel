<?php

use App\Http\Controllers\Portal\CompanyController;
use App\Http\Controllers\Portal\HomeController;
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

    Route::group(['prefix'=>'company', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'.'], function () {
        
    });
});

// Categories Tagging
Route::view('index/tagging', 'portal.inflows.tagging')->name('index.tagging');
Route::view('tags-playground', 'portal.inflows.tag-playground')->name('tag.playground');
Route::view('prf-print', 'portal.outflows.payment-requests.print')->name('prf.print');