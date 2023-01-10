<?php

use App\Http\Controllers\Portal\Banking\BankTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/banking', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::resource('bank-transactions', BankTransactionController::class);
});
