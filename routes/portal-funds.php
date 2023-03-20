<?php

use App\Http\Controllers\Portal\Funds\CustodianController;
use App\Http\Controllers\Portal\Funds\FundAccountController;
use App\Http\Controllers\Portal\Funds\FundTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/funds', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {

    Route::controller(CustodianController::class)->prefix('custodians')
    ->name('custodians.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
    });
    Route::resource('custodians', CustodianController::class);

    Route::controller(FundAccountController::class)->prefix('fund-accounts')
    ->name('fund-accounts.')->group(function () {
        Route::get('{id}/balance-today','fetchBalance')->name('fetchBalance');
        Route::get('{id}/balance/{day}', 'fetchDateBalance')->name('fetchDateBalance');
        Route::get('{id}/statement/{day}', 'fetchStatement')->name('fetchStatement');
        Route::post('update-beginning', 'updateBeginning')->name('updateBeginning');
        Route::post('fund-transactions-confirm', 'confirm')->name('confirm');
        Route::post('fund-transactions-unconfirm', 'unconfirm')->name('unconfirm');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
    });
    
    Route::resource('fund-accounts', FundAccountController::class);

    Route::controller(FundTransactionController::class)->prefix('fund-transactions')
    ->name('fund-transactions.')->group(function () {
        Route::post('upload/multiple/{id}',  'multipleUpload')->name('multipleUpload');
        Route::post('upload/{id}', 'uploadStatement')->name('uploadStatement');
        Route::post('fetch/statement', 'fetchFundStatement')->name('fetchFundStatement');
        Route::post('table/fetch', 'fetch')->name('fetch');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
    });
    
    Route::resource('fund-transactions', FundTransactionController::class);
});
