<?php

use App\Http\Controllers\Deep\Reports\CashPositionController;
use App\Http\Controllers\Deep\Reports\RollingCashController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/reports', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', 'lock', ], 'as'=>'deep.'], function () {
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
    Route::get('/daily-rolling-cashflow-forecast', [RollingCashController::class, 'daily'])->name('reports.rf-daily');
    Route::get('/weekly-rolling-cashflow-forecast', [RollingCashController::class, 'weekly'])->name('reports.rf-weekly');
    Route::get('/monthly-rolling-cashflow-forecast', [RollingCashController::class, 'monthly'])->name('reports.rf-monthly');
    Route::view('/rolling-cashflow-updating', 'deep.reports.rolling-cash-forupdate')->name('reports.rolling-forecast');
    Route::get('/rcff-daily', [RollingCashController::class, 'viewing'])->name('reports.rcff-daily');
    Route::view('/rcff-weekly', 'deep.reports.forda-screenshots.rcff-weekly')->name('reports.rcff-weekly');
    Route::view('/rcff-monthly', 'deep.reports.forda-screenshots.rcff-monthly')->name('reports.rcff-monthy');
    Route::view('/rcff-quarterly', 'deep.reports.forda-screenshots.rcff-qtrly')->name('reports.rcff-quarterly');
    Route::view('/rcff-yearly', 'deep.reports.forda-screenshots.rcff-yrly')->name('reports.rcff-yearly');
    Route::view('/rcff-oneEntry', 'deep.reports.forda-screenshots.rcff-oneEntry')->name('reports.rcff-oneEntry');
});
