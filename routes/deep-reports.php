<?php

use App\Http\Controllers\Deep\Reports\CashPositionController;
use App\Http\Controllers\Deep\Reports\RollingCashController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/reports', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::get('cash-positions-daily', [CashPositionController::class, 'daily'])->name('cash-positions.daily');
    Route::get('cash-positions-weekly', [CashPositionController::class, 'weekly'])->name('cash-positions.weekly');
    Route::get('cash-positions-monthly', [CashPositionController::class, 'monthly'])->name('cash-positions.monthly');
    Route::get('cash-positions-quarterly', [CashPositionController::class, 'quarterly'])->name('cash-positions.quarterly');
    Route::get('cash-positions-yearly', [CashPositionController::class, 'yearly'])->name('cash-positions.yearly');
    Route::get('cash-positions', [CashPositionController::class, 'index'])->name('cash-positions.index');
    Route::get('cash-positions-perbank', [CashPositionController::class, 'perbank'])->name('cash-positions.perbank');
    Route::get('cash-positions-allbank', [CashPositionController::class, 'allbank'])->name('cash-positions.allbank');
    Route::get('cash-positions-phpbank', [CashPositionController::class, 'phpbank'])->name('cash-positions.phpbank');
    Route::get('cash-positions-usdbank', [CashPositionController::class, 'usdbank'])->name('cash-positions.usdbank');
    // Route::resource('cash-positions', CashPositionController::class);
    Route::get('/rolling-cashflow-forecast', [RollingCashController::class, 'index'])->name('reports.rolling-forecast');
    Route::view('/rolling-cashflow-updating', 'deep.reports.rolling-cash-forupdate')->name('reports.rolling-forecast');
    Route::view('/rcff-daily', 'deep.reports.forda-screenshots.rcff-daily')->name('reports.rcff-daily');
    Route::view('/rcff-weekly', 'deep.reports.forda-screenshots.rcff-weekly')->name('reports.rcff-weekly');
});
