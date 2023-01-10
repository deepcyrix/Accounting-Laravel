<?php

use App\Http\Controllers\Portal\Reports\CashPositionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/reports', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::resource('cash-positions', CashPositionController::class);
});
