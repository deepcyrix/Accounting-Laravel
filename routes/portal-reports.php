<?php

use App\Http\Controllers\Portal\Reports\CashPositionController;
use App\Http\Controllers\Portal\Reports\RollingCashController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/reports', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::get('cash-positions-daily', [CashPositionController::class, 'daily'])->name('cash-positions.daily');
    Route::get('cash-positions-weekly', [CashPositionController::class, 'weekly'])->name('cash-positions.weekly');
    Route::get('cash-positions-monthly', [CashPositionController::class, 'monthly'])->name('cash-positions.monthly');
    Route::get('cash-positions-quarterly', [CashPositionController::class, 'quarterly'])->name('cash-positions.quarterly');
    Route::get('cash-positions-yearly', [CashPositionController::class, 'yearly'])->name('cash-positions.yearly');
    Route::get('cash-positions', [CashPositionController::class, 'index'])->name('cash-positions.index');

    Route::get('cash-positions-perbank', [CashPositionController::class, 'perbank'])->name('cash-positions.perbank');
    Route::get('cash-positions-perbank-daily', [CashPositionController::class, 'perbankDaily'])->name('cash-positions.perbankDaily');
    Route::get('cash-positions-perbank-weekly', [CashPositionController::class, 'perbankWeekly'])->name('cash-positions.perbankWeekly');
    Route::get('cash-positions-perbank-monthly', [CashPositionController::class, 'perbankMonthly'])->name('cash-positions.perbankMonthly');
    Route::get('cash-positions-perbank-quarterly', [CashPositionController::class, 'perbankQuarterly'])->name('cash-positions.perbankQuarterly');
    Route::get('cash-positions-perbank-yearly', [CashPositionController::class, 'perbankYearly'])->name('cash-positions.perbankYearly');

    Route::get('cash-positions-allbank', [CashPositionController::class, 'allbank'])->name('cash-positions.allbank');
    Route::get('cash-positions-phpbank', [CashPositionController::class, 'phpbank'])->name('cash-positions.phpbank');
    Route::get('cash-positions-usdbank', [CashPositionController::class, 'usdbank'])->name('cash-positions.usdbank');

    Route::get('/rolling-cashflow-forecast', [RollingCashController::class, 'index'])->name('reports.rolling-forecast');
});
