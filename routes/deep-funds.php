<?php

use App\Http\Controllers\Deep\Fund\FundAccountController;
use App\Http\Controllers\Deep\Fund\FundTransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/funds', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    
});
