<?php

use App\Http\Controllers\Reports\AgingReportController;
use App\Http\Controllers\Reports\ArcReportController;
use App\Http\Controllers\Reports\CashPositionController;
use App\Http\Controllers\Reports\ConsolidatedCashController;
use App\Http\Controllers\Reports\OverpaymentController;
use App\Http\Controllers\Reports\PerBankCashController;
use App\Http\Controllers\Reports\RollingCashController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'deep/reports',
    'middleware' => ['type:deepend', 'auth', 'verified'],
    'as' => 'deep.',
], function () {
    Route::controller(CashPositionController::class)
        ->name('cash-positions.')
        ->prefix('cash-positions')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('daily', 'daily')->name('daily');
            Route::get('weekly', 'weekly')->name('weekly');
            Route::get('monthly', 'monthly')->name('monthly');
            Route::get('quarterly', 'quarterly')->name('quarterly');
            Route::get('yearly', 'yearly')->name('yearly');
        });

    Route::controller(PerBankCashController::class)
        ->name('cash-positions.')
        ->prefix('cash-positions')
        ->group(function () {
            Route::get('perbank', 'perbank')->name('perbank');
            Route::get('perbank-daily', 'perbankDaily')->name('perbankDaily');
            Route::get('perbank-weekly', 'perbankWeekly')->name('perbankWeekly');
            Route::get('perbank-monthly', 'perbankMonthly')->name('perbankMonthly');
            Route::get('perbank-quarterly', 'perbankQuarterly')->name('perbankQuarterly');
            Route::get('perbank-yearly', 'perbankYearly')->name('perbankYearly');
        });

    Route::controller(ConsolidatedCashController::class)
        ->name('cash-positions.')
        ->prefix('cash-positions')
        ->group(function () {
            Route::get('allbank-daily', 'allbankDaily')->name('allbankDaily');
            Route::get('allbank-weekly', 'allbankWeekly')->name('allbankWeekly');
            Route::get('allbank-monthly', 'allbankMonthly')->name('allbankMonthly');
            Route::get('allbank-quarterly', 'allbankQuarterly')->name('allbankQuarterly');
            Route::get('allbank-yearly', 'allbankYearly')->name('allbankYearly');

            Route::get('phpbank-daily', 'phpbankDaily')->name('phpbankDaily');
            Route::get('phpbank-weekly', 'phpbankWeekly')->name('phpbankWeekly');
            Route::get('phpbank-monthly', 'phpbankMonthly')->name('phpbankMonthly');
            Route::get('phpbank-quarterly', 'phpbankQuarterly')->name('phpbankQuarterly');
            Route::get('phpbank-yearly', 'phpbankYearly')->name('phpbankYearly');

            Route::get('usdbank-daily', 'usdbankDaily')->name('usdbankDaily');
            Route::get('usdbank-weekly', 'usdbankWeekly')->name('usdbankWeekly');
            Route::get('usdbank-monthly', 'usdbankMonthly')->name('usdbankMonthly');
            Route::get('usdbank-quarterly', 'usdbankQuarterly')->name('usdbankQuarterly');
            Route::get('usdbank-yearly', 'usdbankYearly')->name('usdbankYearly');
        });

    Route::get('cash-positions-allbank', [CashPositionController::class, 'allbank'])->name('cash-positions.allbank');
    Route::get('cash-positions-phpbank', [CashPositionController::class, 'phpbank'])->name('cash-positions.phpbank');
    Route::get('cash-positions-usdbank', [CashPositionController::class, 'usdbank'])->name('cash-positions.usdbank');

    Route::get('/rolling-cashflow-forecast', [RollingCashController::class, 'index'])->name('reports.rolling-forecast');

    Route::get('/arc-reports', [ArcReportController::class, 'index'])->name('arc-reports.index');

    Route::controller(AgingReportController::class)
        ->prefix('aging-reports')
        ->name('aging-reports.')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-customer', 'perCustomer')->name('perCustomer');
            Route::get('statement', 'statement')->name('statement');
        });
    Route::resource('/aging-reports', AgingReportController::class)->only(['index']);

    Route::get('/overpayments', [OverpaymentController::class, 'index'])->name('overpayments.index');
});
