<?php

use App\Http\Controllers\Portal\Banking\BankAccountController;
use App\Http\Controllers\Portal\Banking\BankTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/banking', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::post('/bank-accounts/batch-delete', [BankAccountController::class, 'batchDelete'])->name('bank-accounts.batchDelete');
    Route::resource('bank-accounts', BankAccountController::class);
    Route::post('/bank-transactions/batch-delete', [BankTransactionController::class, 'batchDelete'])->name('bank-transactions.batchDelete');
    Route::resource('bank-transactions', BankTransactionController::class);
});
