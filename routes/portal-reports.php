<?php

use App\Http\Controllers\Reports\AgingReportController;
use App\Http\Controllers\Reports\ArcReportController;
use App\Http\Controllers\Reports\CashflowSummaryController;
use App\Http\Controllers\Reports\CashPositionController;
use App\Http\Controllers\Reports\ConsolidatedCashController;
use App\Http\Controllers\Reports\OverpaymentController;
use App\Http\Controllers\Reports\PerBankCashController;
use App\Http\Controllers\Reports\RollingCashController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/reports',
    'middleware' => ['type:clientend', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    // Route::view('/cashflow-summary', 'reports.cashflow-summary.index')->name('cashflow-summary');
    Route::controller(CashflowSummaryController::class)
        ->prefix('cashflow')
        ->group(function () {
            Route::get('/summary', 'index')->name('cashflow-summary');
            Route::get('/projects', 'projects')->name('cashflow-projects');
            Route::get('/detailed', 'detailed')->name('cashflow-detailed');
        });

    Route::controller(RollingCashController::class)
        ->prefix('rolling-cashflow')
        ->name('reports.')
        ->group(function () {
            Route::get('/forecast', 'index')->name('rolling-forecast');
            Route::get('/projects', 'projects')->name('rolling-projects');
            Route::get('/detailed', 'detailed')->name('rolling-detailed');
        });

    Route::controller(CashPositionController::class)
        ->prefix('cash-positions')
        ->name('cash-positions.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('allbanks', 'allbanks')->name('allbanks');
            Route::get('perbank', 'perbank')->name('perbank');
            Route::post('sync', 'sync')->name('sync');
        });
    // Route::get('cash-positions-daily', [CashPositionController::class, 'daily'])->name('cash-positions.daily');
    // Route::get('cash-positions-weekly', [CashPositionController::class, 'weekly'])->name('cash-positions.weekly');
    // Route::get('cash-positions-monthly', [CashPositionController::class, 'monthly'])->name('cash-positions.monthly');
    // Route::get('cash-positions-quarterly', [CashPositionController::class, 'quarterly'])->name('cash-positions.quarterly');
    // Route::get('cash-positions-yearly', [CashPositionController::class, 'yearly'])->name('cash-positions.yearly');
    // Route::get('cash-positions', [CashPositionController::class, 'index'])->name('cash-positions.index');

    // Route::get('cash-positions-perbank', [PerBankCashController::class, 'perbank'])->name('cash-positions.perbank');
    // Route::get('cash-positions-perbank-daily', [PerBankCashController::class, 'perbankDaily'])->name('cash-positions.perbankDaily');
    // Route::get('cash-positions-perbank-weekly', [PerBankCashController::class, 'perbankWeekly'])->name('cash-positions.perbankWeekly');
    // Route::get('cash-positions-perbank-monthly', [PerBankCashController::class, 'perbankMonthly'])->name('cash-positions.perbankMonthly');
    // Route::get('cash-positions-perbank-quarterly', [PerBankCashController::class, 'perbankQuarterly'])->name('cash-positions.perbankQuarterly');
    // Route::get('cash-positions-perbank-yearly', [PerBankCashController::class, 'perbankYearly'])->name('cash-positions.perbankYearly');

    // Route::get('cash-positions-allbank-daily', [ConsolidatedCashController::class, 'allbankDaily'])->name('cash-positions.allbankDaily');
    // Route::get('cash-positions-allbank-weekly', [ConsolidatedCashController::class, 'allbankWeekly'])->name('cash-positions.allbankWeekly');
    // Route::get('cash-positions-allbank-monthly', [ConsolidatedCashController::class, 'allbankMonthly'])->name('cash-positions.allbankMonthly');
    // Route::get('cash-positions-allbank-quarterly', [ConsolidatedCashController::class, 'allbankQuarterly'])->name('cash-positions.allbankQuarterly');
    // Route::get('cash-positions-allbank-yearly', [ConsolidatedCashController::class, 'allbankYearly'])->name('cash-positions.allbankYearly');

    // Route::get('cash-positions-phpbank-daily', [ConsolidatedCashController::class, 'phpbankDaily'])->name('cash-positions.phpbankDaily');
    // Route::get('cash-positions-phpbank-weekly', [ConsolidatedCashController::class, 'phpbankWeekly'])->name('cash-positions.phpbankWeekly');
    // Route::get('cash-positions-phpbank-monthly', [ConsolidatedCashController::class, 'phpbankMonthly'])->name('cash-positions.phpbankMonthly');
    // Route::get('cash-positions-phpbank-quarterly', [ConsolidatedCashController::class, 'phpbankQuarterly'])->name('cash-positions.phpbankQuarterly');
    // Route::get('cash-positions-phpbank-yearly', [ConsolidatedCashController::class, 'phpbankYearly'])->name('cash-positions.phpbankYearly');

    // Route::get('cash-positions-usdbank-daily', [ConsolidatedCashController::class, 'usdbankDaily'])->name('cash-positions.usdbankDaily');
    // Route::get('cash-positions-usdbank-weekly', [ConsolidatedCashController::class, 'usdbankWeekly'])->name('cash-positions.usdbankWeekly');
    // Route::get('cash-positions-usdbank-monthly', [ConsolidatedCashController::class, 'usdbankMonthly'])->name('cash-positions.usdbankMonthly');
    // Route::get('cash-positions-usdbank-quarterly', [ConsolidatedCashController::class, 'usdbankQuarterly'])->name('cash-positions.usdbankQuarterly');
    // Route::get('cash-positions-usdbank-yearly', [ConsolidatedCashController::class, 'usdbankYearly'])->name('cash-positions.usdbankYearly');

    // Route::get('cash-positions-allbank', [CashPositionController::class, 'allbank'])->name('cash-positions.allbank');
    // Route::get('cash-positions-phpbank', [CashPositionController::class, 'phpbank'])->name('cash-positions.phpbank');
    // Route::get('cash-positions-usdbank', [CashPositionController::class, 'usdbank'])->name('cash-positions.usdbank');

    // Route::get('/rolling-cashflow-forecast', [RollingCashController::class, 'index'])->name('reports.rolling-forecast');

    Route::get('/arc-reports', [ArcReportController::class, 'index'])->name('arc-reports.index');
    Route::post('/arc-reports/export', [ArcReportController::class, 'export'])->name('arc-reports.export');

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
