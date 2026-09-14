<?php

// use App\Http\Controllers\Banking\BalanceController;
use App\Http\Controllers\Banking\BankAccountController;
use App\Http\Controllers\Banking\BankReconController;
use App\Http\Controllers\Banking\BankTransactionController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/banking',
    'middleware' => ['type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::controller(BankAccountController::class)
        ->prefix('bank-accounts')
        ->name('bank-accounts.')
        ->middleware('guide:banking/bank-accounts')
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
    Route::resource('bank-accounts', BankAccountController::class)
        ->middleware('guide:banking/bank-accounts')
        ->except(['create', 'show']);

    Route::controller(BankReconController::class)
        ->prefix('bank-recons')
        ->name('bank-recons.')
        ->middleware('guide:banking/bank-recon')
        ->group(function () {
            // Deletion
            Route::delete('destroy/{id}', 'destroy')->name('destroy');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::resource('bank-recons', BankReconController::class)
        ->middleware('guide:banking/bank-recon')
        ->only(['index', 'show']);

    Route::controller(BankTransactionController::class)
        ->prefix('bank-transactions')
        ->name('bank-transactions.')
        ->middleware('guide:banking/bank-transactions')
        ->group(function () {
            Route::get('/{cipher?}', 'index')->name('index');
            //Deletion
            Route::get('/{cipher?}/archives', [BankTransactionController::class, 'archives'])
                ->middleware('comingsoon')
                ->name('archives');
            Route::get('restore/{id}/{cipher?}', 'restore')
                ->middleware('comingsoon')
                ->name('restore');
            Route::delete('force-delete/{id}/{cipher?}', 'forceDelete')
                ->middleware('comingsoon')
                ->name('forceDelete');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');

            //Import/Export
            Route::post('import', 'import')->name('import');
            Route::post('exports', 'export')->name('export');
            
            Route::post('/reconciled/{cipher?}', 'reconciled')->name('reconciled');
            Route::post('/unreconciled/{cipher?}', 'unreconciled')->name('unreconciled');
        });
    Route::resource('bank-transactions', BankTransactionController::class)
        ->middleware('guide:banking/bank-transactions')
        ->except(['index', 'create']);
    Route::view('new-fund', 'funding.fund-transactions.prototype')->name('new-fund');
        
});
