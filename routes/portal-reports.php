<?php

use App\Http\Controllers\Reports\AgingReportController;
use App\Http\Controllers\Reports\ApAgingReportController;
use App\Http\Controllers\Reports\ArcReportController;
use App\Http\Controllers\Reports\CashflowSummaryController;
use App\Http\Controllers\Reports\CashPositionController;
use App\Http\Controllers\Reports\CollectionSummaryReport;
use App\Http\Controllers\Reports\ConsolidatedCashController;
use App\Http\Controllers\Reports\CwtSummaryReportController;
use App\Http\Controllers\Reports\InHouseSalesTrendController;
use App\Http\Controllers\Reports\OverpaymentController;
use App\Http\Controllers\Reports\PaymentListingReportController;
use App\Http\Controllers\Reports\PerBankCashController;
use App\Http\Controllers\Reports\RollingCashController;
use App\Http\Controllers\Reports\SalesSummaryReportController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/reports',
    'middleware' => ['auth', 'verified'],
    'as' => 'portal.',
], function () {
    // Route::view('/cashflow-summary', 'reports.cashflow-summary.index')->name('cashflow-summary');
    Route::controller(CashflowSummaryController::class)
        ->prefix('cashflow')
        ->middleware('comingsoon')
        ->group(function () {
            Route::get('/summary', 'index')->name('cashflow-summary');
            Route::get('/projects', 'projects')->name('cashflow-projects');
            Route::get('/detailed', 'detailed')->name('cashflow-detailed');

            //Export
            Route::post('export/cashflow-summary','export')->name('cashflow.export');
            Route::get('/generate-pdf', 'generatePdf')->name('cashflow.generatePdf');
        });

    Route::controller(RollingCashController::class)
        ->middleware('comingsoon')
        ->prefix('rolling-cashflow')
        ->name('reports.')
        ->group(function () {
            //Tabs
            Route::get('/forecast', 'index')->name('rolling-forecast');
            Route::get('/projects', 'projects')->name('rolling-projects');
            Route::get('/detailed', 'detailed')->name('rolling-detailed');
            //Export
            Route::post('export/rolling-forecast','exportForecastExport')->name('rolling-forecast-export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(CashPositionController::class)
        ->middleware('comingsoon')
        ->prefix('cash-positions')
        ->name('cash-positions.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('allbanks', 'allbanks')->name('allbanks');
            Route::get('perbank', 'perbank')->name('perbank');
            Route::post('sync', 'sync')->name('sync');
        });

    Route::controller(ArcReportController::class)
        ->prefix('arc-reports')
        ->name('arc-reports.')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(AgingReportController::class)
        ->prefix('aging-reports')
        ->name('aging-reports.')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-customer', 'perCustomer')->name('perCustomer');
            Route::get('statement', 'statement')->name('statement');
            Route::post('/export/detailed', 'exportDetailed')->name('export-detailed');
            Route::post('/export/per-customer', 'exportPerCustomer')->name('export-per-customer');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    Route::resource('/aging-reports', AgingReportController::class)->only(['index']);

    Route::controller(ApAgingReportController::class)
        ->prefix('accounts-payable-aging-reports')
        ->name('accounts-payable-aging-reports.')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-vendor', 'perVendor')->name('perVendor');
            Route::post('/export/detailed', 'exportDetailed')->name('export-detailed');
            Route::post('/export/per-vendor', 'exportPerVendor')->name('export-per-vendor');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    Route::resource('/accounts-payable-aging-reports', ApAgingReportController::class)->only(['index']);

    Route::controller(OverpaymentController::class)
        ->prefix('overpayments')
        ->name('overpayments.')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(CollectionSummaryReport::class)
        ->prefix('collection-summaries')
        ->name('collection-summaries.')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::get('/detailed', 'detailed')->name('detailed');
            Route::get('/per-customers', 'perCustomer')->name('perCustomer');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(PaymentListingReportController::class)
        ->prefix('payment-listings')
        ->name('payment-listings.')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::get('/detailed', 'detailed')->name('detailed');
            Route::get('/per-vendor', 'perVendor')->name('perVendor');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(InHouseSalesTrendController::class)
        ->prefix('in-house-sales-trends')
        ->name('in-house-sales-trends.')
        ->middleware('comingsoon')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(SalesSummaryReportController::class)
        ->prefix('sales-summaries')
        ->name('sales-summaries.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    
    Route::controller(CwtSummaryReportController::class)
        ->middleware('comingsoon')
        ->prefix('cwt-summaries')
        ->name('cwt-summaries.')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::get('/vendors', 'vendor')->name('vendor');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
});
