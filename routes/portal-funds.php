<?php

use App\Http\Controllers\Funding\BalanceController;
use App\Http\Controllers\Funding\CustodianController;
use App\Http\Controllers\Funding\FundAccountController;
use App\Http\Controllers\Funding\FundTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'portal/funds', 'middleware' => ['type:clientend',
    'auth', 'verified'], 'as' => 'portal.'], function () {
        Route::controller(CustodianController::class)->prefix('custodians')
            ->name('custodians.')->group(function () {
                Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            });
        Route::resource('custodians', CustodianController::class)->except(['create', 'show']);

        Route::controller(FundAccountController::class)->prefix('fund-accounts')
            ->name('fund-accounts.')->group(function () {
                Route::post('batch-delete', 'batchDelete')->name('batchDelete');
                Route::post('update-beginning', 'updateBeginning')->name('updateBeginning');
                Route::post('confirm', 'confirm')->name('confirm');
                Route::post('unconfirm', 'unconfirm')->name('unconfirm');
                Route::get('{id}/balance-today', 'fetchBalance')->name('fetchBalance');
            });

        Route::controller(BalanceController::class)->prefix('fund-balances')
            ->name('fund-balances.')->group(function () {
                Route::get('{cipher}/balance-history', 'index')->name('index');
                Route::get('{id}', 'show')->name('show');
                Route::patch('{id}/balance-history', 'update')->name('update');
                Route::post('{cipher}/balance-sync', 'sync')->name('sync');
            });

        Route::post('fund-transactions/fetch/balance-history', [FundTransactionController::class, 'fetchBalanceHistory'])->name('fund-transactions.fetchBalanceHistory');

        Route::post('fund-transactions-upload/multiple/{id}', [FundTransactionController::class, 'multipleUpload'])->name('fund-transactions.multipleUpload');

        Route::resource('fund-accounts', FundAccountController::class)->except(['create', 'show']);

        Route::controller(FundTransactionController::class)->prefix('fund-transactions')
            ->name('fund-transactions.')->group(function () {
                Route::get('/{cipher?}', 'index')->name('index');
                // Route::post('upload/multiple/{id}', 'multipleUpload')->name('multipleUpload');
                Route::post('import', 'import')->name('import');
                Route::post('upload/{id}', 'uploadStatement')->name('uploadStatement');
                Route::post('fetch/statement', 'fetchFundStatement')->name('fetchFundStatement');
                Route::post('table/fetch', 'fetch')->name('fetch');
                Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            });

        Route::resource('fund-transactions', FundTransactionController::class)->except(['index', 'create', 'show']);
    });
