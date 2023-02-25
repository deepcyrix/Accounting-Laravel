<?php

use App\Http\Controllers\Deep\Reports\CashPositionController;
use App\Http\Controllers\Deep\Reports\RollingCashController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/reports', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::resource('cash-positions', CashPositionController::class);
    Route::get('/rolling-cashflow-forecast', [RollingCashController::class, 'index'])->name('reports.rolling-forecast');
});
