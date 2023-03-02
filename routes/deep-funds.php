<?php

use App\Http\Controllers\Deep\Funds\CustodianController;
use App\Http\Controllers\Deep\Funds\FundAccountController;
use App\Http\Controllers\Deep\Funds\FundTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/funds', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {

    Route::controller(CustodianController::class)->prefix('custodians')
    ->name('custodians.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
    });
    Route::resource('custodians', CustodianController::class);

    Route::controller(FundAccountController::class)->prefix('fund-accounts')
    ->name('fund-accounts.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
    });
    
    Route::resource('fund-accounts', FundAccountController::class);

    Route::controller(FundTransactionController::class)->prefix('fund-transactions')
    ->name('fund-transactions.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
    });
    
    Route::resource('fund-transactions', FundTransactionController::class);
});
