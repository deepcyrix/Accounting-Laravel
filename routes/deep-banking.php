<?php

use App\Http\Controllers\Deep\Banking\BankAccountController;
use App\Http\Controllers\Deep\Banking\BankTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/banking', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::post('/bank-account/update-beginning', [BankAccountController::class, 'updateBeginning'])->name('bank-accounts.updateBeginning');
    Route::post('/bank-accounts/batch-delete', [BankAccountController::class, 'batchDelete'])->name('bank-accounts.batchDelete');
    Route::resource('bank-accounts', BankAccountController::class);

    Route::post('bank-transactions-confirm', [BankTransactionController::class, 'confirm'])->name('bank-transactions.confirm');
    Route::post('bank-transactions-fetch', [BankTransactionController::class, 'fetch'])->name('bank-transactions.fetch');
    Route::post('/bank-transactions/batch-delete', [BankTransactionController::class, 'batchDelete'])->name('bank-transactions.batchDelete');
    Route::resource('bank-transactions', BankTransactionController::class);
});
