<?php

use App\Http\Controllers\Deep\Funds\CustodianController;
use App\Http\Controllers\Deep\Funds\FundAccountController;
use App\Http\Controllers\Deep\Funds\FundTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/funds', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::resource('custodians', CustodianController::class);
});
