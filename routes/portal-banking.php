<?php

use App\Http\Controllers\Portal\Banking\BankAccountController;
use App\Http\Controllers\Portal\Banking\BankTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/banking', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::patch('/bank-accounts/{id}/toggle', [BankAccountController::class, 'toggleActive'])->name('bank-accounts.toggleActive');
    Route::get('/bank-accounts/{id}/balance-today', [BankAccountController::class, 'fetchBalance'])->name('bank-accounts.fetchBalance');
    Route::get('/bank-accounts/{id}/balance/{day}', [BankAccountController::class, 'fetchDateBalance'])->name('bank-accounts.fetchDateBalance');
    Route::get('/bank-accounts/{id}/statement/{day}', [BankAccountController::class, 'fetchStatement'])->name('bank-accounts.fetchStatement');
    Route::post('/bank-account/update-beginning', [BankAccountController::class, 'updateBeginning'])->name('bank-accounts.updateBeginning');
    Route::post('/bank-account/update-current', [BankAccountController::class, 'updateCurrent'])->name('bank-accounts.updateCurrent');
    Route::post('bank-transactions-confirm', [BankAccountController::class, 'confirm'])->name('bank-accounts.confirm');
    Route::post('bank-transactions-unconfirm', [BankAccountController::class, 'unconfirm'])->name('bank-accounts.unconfirm');
    Route::post('/bank-accounts/batch-delete', [BankAccountController::class, 'batchDelete'])->name('bank-accounts.batchDelete');
    Route::resource('bank-accounts', BankAccountController::class)->except(['create', 'show']);

    Route::post('bank-transactions/fetch/balance-history', [BankTransactionController::class, 'fetchBalanceHistory'])->name('bank-transactions.fetchBalanceHistory');

    Route::get('bank-transactions-confirm/{account}/fetch/{date}/daytransactions', [BankTransactionController::class, 'fetchDayTransactions'])->name('bank-transactions.fetchDayTransactions');
    Route::post('bank-transactions-import', [BankTransactionController::class, 'import'])->name('bank-transactions.import');
    Route::post('bank-transactions-upload/multiple/{id}', [BankTransactionController::class, 'multipleUpload'])->name('bank-transactions.multipleUpload');
    Route::post('bank-transactions-upload/{id}', [BankTransactionController::class, 'uploadStatement'])->name('bank-transactions.uploadStatement');
    Route::post('bank-transactions-upload/fetch/statement', [BankTransactionController::class, 'fetchBankStatement'])->name('bank-transactions.fetchBankStatement');
    Route::post('bank-transactions-fetch', [BankTransactionController::class, 'fetch'])->name('bank-transactions.fetch');
    Route::post('/bank-transactions/batch-delete', [BankTransactionController::class, 'batchDelete'])->name('bank-transactions.batchDelete');
    Route::resource('bank-transactions', BankTransactionController::class)->except(['create', 'show']);
});
