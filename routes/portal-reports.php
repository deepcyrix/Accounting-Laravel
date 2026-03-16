<?php

use App\Http\Controllers\Reports\AgingReportController;
use App\Http\Controllers\Reports\ApAgingReportController;
use App\Http\Controllers\Reports\ArcReportController;
use App\Http\Controllers\Reports\CashflowSummaryController;
use App\Http\Controllers\Reports\CashPositionController;
use App\Http\Controllers\Reports\CollectionSummaryReport;
use App\Http\Controllers\Reports\CwtSummaryReportController;
use App\Http\Controllers\Reports\ExpenseSummaryReportController;
use App\Http\Controllers\Reports\GeneralLedgerSummaryController;
use App\Http\Controllers\Reports\InHouseSalesTrendController;
use App\Http\Controllers\Reports\JournalReportController;
use App\Http\Controllers\Reports\OverpaymentController;
use App\Http\Controllers\Reports\PaymentListingReportController;
use App\Http\Controllers\Reports\RollingCashController;
use App\Http\Controllers\Reports\SalesDetailController;
use App\Http\Controllers\Reports\SalesReconReportController;
use App\Http\Controllers\Reports\SalesSummaryReportController;
use App\Http\Controllers\Reports\ScenarioAnalysisReportController;
use App\Http\Controllers\Reports\TrialBalanceController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/reports',
    'middleware' => ['auth', 'verified'],
    'as' => 'portal.',
], function () {
    // Route::view('/cashflow-summary', 'reports.cashflow-summary.index')->name('cashflow-summary');
    Route::controller(CashflowSummaryController::class)
        ->prefix('cashflow')
        ->name('cashflow.')
        ->middleware(['guide:reports/cashflow'])
        ->group(function () {
            Route::get('/summary', 'index')->name('summary');
            Route::get('/projects', 'projects')->name('projects');
            Route::get('/detailed', 'detailed')->name('detailed');

            //By Category
            Route::get('/by-category', 'byCategory')->name('by-category');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::patch('/update/{id}', 'update')->name('update');
            Route::delete('/delete/{id}', 'destroy')->name('destroy');

            //Export
            Route::post('export/cashflow-summary','export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(RollingCashController::class)
        ->prefix('rolling-cashflow')
        ->name('rolling-cashflow.')
        ->middleware('guide:reports/rolling-cashflow-forecast')
        ->group(function () {
            //Tabs
            Route::get('/forecast', 'index')->name('forecast');
            Route::get('/projects', 'projects')->name('projects');
            Route::get('/detailed', 'detailed')->name('detailed');

            //By Category
            Route::get('/by-category', 'byCategory')->name('by-category');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::patch('/update/{id}', 'update')->name('update');
            Route::delete('/delete/{id}', 'destroy')->name('destroy');

            //Export
            Route::post('/export','exportForecastExport')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
            
            Route::post('/export-pdf', 'exportPdfForecast')->name('export-pdf');
        });

    Route::controller(CashPositionController::class)
        // ->middleware('comingsoon')
        ->prefix('cash-positions')
        ->name('cash-positions.')
        ->middleware('guide:reports/cash-positions')
        ->group(function () {
            //Tabs
            Route::get('/', 'index')->name('index');
            Route::get('/as-of-date', 'asOfDate')->name('asOfDate');
            Route::get('allbanks', 'allbanks')->middleware('comingsoon')->name('allbanks');
            Route::get('perbank', 'perbank')->middleware('comingsoon')->name('perbank');

            //Export
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
            Route::post('/export', 'export')->name('export');
        });

    Route::controller(ArcReportController::class)
        ->prefix('arc-reports')
        ->name('arc-reports.')
        ->middleware('guide:reports/arc-reports')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(AgingReportController::class)
        ->prefix('aging-reports')
        ->name('aging-reports.')
        ->middleware('guide:reports/aging-reports')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-customer', 'perCustomer')->name('perCustomer');
            Route::get('statement', 'statement')->name('statement');
            Route::post('/export/detailed', 'exportDetailed')->name('export-detailed');
            Route::post('/export/per-customer', 'exportPerCustomer')->name('export-per-customer');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    Route::resource('/aging-reports', AgingReportController::class)
        ->middleware('guide:reports/aging-reports')
        ->only(['index']);

    Route::controller(ApAgingReportController::class)
        ->prefix('accounts-payable-aging-reports')
        ->name('accounts-payable-aging-reports.')
        ->middleware('guide:reports/accounts-payable-aging-reports')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-vendor', 'perVendor')->name('perVendor');
            Route::post('/export/detailed', 'exportDetailed')->name('export-detailed');
            Route::post('/export/per-vendor', 'exportPerVendor')->name('export-per-vendor');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    Route::resource('/accounts-payable-aging-reports', ApAgingReportController::class)
        ->middleware('guide:reports/accounts-payable-aging-reports')
        ->only(['index']);

    Route::controller(OverpaymentController::class)
        ->prefix('overpayments')
        ->name('overpayments.')
        ->middleware('guide:reports/overpayments')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    /**
     * Missing User Manual
     */
    Route::controller(CollectionSummaryReport::class)
        ->prefix('collection-summaries')
        ->name('collection-summaries.')
        // ->middleware('guide:reports/collection-summaries')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::get('/detailed', 'detailed')->name('detailed');
            Route::get('/per-customers', 'perCustomer')->name('perCustomer');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    /**
     * Missing User Manual
     */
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

    /**
     * Missing User Manual
     * Backlog Feature hide/unused temporarily
     */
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

    /**
     * Missing User Manual
     */
    Route::controller(SalesSummaryReportController::class)
        ->prefix('sales-summaries')
        ->name('sales-summaries.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            Route::get('/by-vat-sales', 'byVatSales')->name('byVatSales');

            Route::get('/by-customer', 'byCustomer')->name('byCustomer');

            // Category Tab
            Route::get('/by-category', 'byCategory')->name('byCategory');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::patch('/update/{id}', 'update')->name('update');
            Route::delete('/delete/{id}', 'destroy')->name('destroy');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(SalesDetailController::class)
        ->prefix('sales-details')
        ->name('sales-details.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(SalesReconReportController::class)
        ->prefix('sales-recons')
        ->name('sales-recons.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    
    /**
     * Missing User Manual
     */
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
    
    /**
     * Missing User Manual
     */
    Route::controller(ScenarioAnalysisReportController::class)
        // ->middleware('comingsoon')
        ->prefix('scenario-analysis')
        ->name('scenario-analysis.')
        ->group(function(){
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::patch('/update/{id}', 'update')->name('update');
            Route::delete('/delete/{id}', 'destroy')->name('destroy');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    
    /**
     * Missing User Manual
     */
    Route::controller(ExpenseSummaryReportController::class)
        ->prefix('expense-summaries')
        ->name('expense-summaries.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            Route::get('/by-vendor', 'byVendor')->name('byVendor');

            // Category Tab
            Route::get('/by-category', 'byCategory')->name('byCategory');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::patch('/update/{id}', 'update')->name('update');
            Route::delete('/delete/{id}', 'destroy')->name('destroy');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(TrialBalanceController::class)
        ->prefix('trial-balances')
        ->name('trial-balances.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            Route::get('/monthly-breakdown', 'monthlyBreakdown')->name('monthly-breakdown');
            Route::get('/annually', 'annually')->name('annually');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(GeneralLedgerSummaryController::class)
        ->prefix('general-ledger-summaries')
        ->name('general-ledger-summaries.')
        ->group(function(){
            Route::get('/', 'index')->name('index');

            //Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(JournalReportController::class)
        ->prefix('journal-reports')
        ->name('journal-reports.')
        ->group(function() {
            Route::get('/', 'index')->name('index');

            // Index Table lists
            Route::get('/sales', 'salesJournal')->name('sales');
            Route::get('/cash-receipts', 'cashReceiptsJournal')->name('cash-receipts');
            Route::get('/purchases', 'purchasesJournal')->name('purchases');
            Route::get('/cash-disbursements', 'cashDisbursementsJournal')->name('cash-disbursements');
            Route::get('/manual', 'manualJournal')->name('manual');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
});
