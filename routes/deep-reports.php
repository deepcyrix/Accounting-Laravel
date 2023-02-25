<?php

use App\Http\Controllers\Deep\Reports\CashPositionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/reports', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::resource('cash-positions', CashPositionController::class);
    Route::view('/rolling-cashflow-forecast', 'deep.reports.rolling-cash-forecast')->name('reports.rolling-forecast');
});
