<?php

use App\Http\Controllers\Banking\BalanceController;
use App\Http\Controllers\Banking\BankAccountController;
use App\Http\Controllers\Banking\BankTransactionController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/banking',
    'middleware' => ['type:clientend', 'auth', 'verified', 'comingsoon'],
    'as' => 'portal.',
], function () {
    Route::controller(BankAccountController::class)
        ->prefix('bank-accounts')
        ->name('bank-accounts.')
        ->group(function () {
            //Deletion
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            //JSON
            Route::get('{id}/statement/{day}', 'fetchStatement')->name('fetchStatement');
            //Status change
            Route::patch('{cipher}/activate', 'activate')->name('activate');
            Route::patch('{cipher}/deactivate', 'deactivate')->name('deactivate');
            Route::patch('{cipher}/close', 'close')->name('close');
            //Import/Export
            Route::post('export', 'export')->name('export');
        });
    Route::resource('bank-accounts', BankAccountController::class)->except(['create', 'show']);

    // Route::controller(BalanceController::class)
    //     ->prefix('bank-balances')
    //     ->name('bank-balances.')
    //     ->group(function () {
    //         Route::get('{cipher}/balance-history', 'index')->name('index');
    //         Route::get('{id}', 'show')->name('show');
    //         Route::patch('{id}/balance-history', 'update')->name('update');
    //         Route::post('{cipher}/balance-sync', 'sync')->name('sync');
    //     });

    Route::controller(BankTransactionController::class)
        ->prefix('bank-transactions')
        ->name('bank-transactions.')
        ->group(function () {
            Route::get('/{cipher?}', 'index')->name('index');
            Route::get('confirm/{account}/fetch/{date}/daytransactions', 'fetchDayTransactions')->name('fetchDayTransactions');
            Route::post('import', 'import')->name('import');
            Route::post('exports', 'export')->name('export');
            Route::post('upload/multiple/{id}', 'multipleUpload')->name('multipleUpload');
            Route::post('upload/{id}', 'uploadStatement')->name('uploadStatement');
            Route::post('upload/fetch/statement', 'fetchBankStatement')->name('fetchBankStatement');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('statements/{id}', 'bankStatementDestroy')->name('bankStatementDestroy');
        });
    Route::resource('bank-transactions', BankTransactionController::class)->except(['index', 'create']);
    Route::view('new-bank', 'banking.transactions.new')->name('new-bank');
        
});
