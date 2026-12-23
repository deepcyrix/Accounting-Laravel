<?php

use App\Http\Controllers\Reports\AgingReportController;
use App\Http\Controllers\Reports\ApAgingReportController;
use App\Http\Controllers\Reports\ArcReportController;
use App\Http\Controllers\Reports\BalanceSheetReportController;
use App\Http\Controllers\Reports\CashFlowStatementController;
use App\Http\Controllers\Reports\CashflowSummaryController;
use App\Http\Controllers\Reports\CashPositionController;
use App\Http\Controllers\Reports\CollectionSummaryReport;
use App\Http\Controllers\Reports\CwtSummaryReportController;
use App\Http\Controllers\Reports\ExpenseSummaryReportController;
use App\Http\Controllers\Reports\FinancialReportController;
use App\Http\Controllers\Reports\GeneralLedgerDetailController;
use App\Http\Controllers\Reports\GeneralLedgerSummaryController;
use App\Http\Controllers\Reports\IncomeStatementReportController;
use App\Http\Controllers\Reports\InHouseSalesTrendController;
use App\Http\Controllers\Reports\JournalEntrySummaryListController;
use App\Http\Controllers\Reports\JournalReportController;
use App\Http\Controllers\Reports\OverpaymentController;
use App\Http\Controllers\Reports\PaymentListingReportController;
use App\Http\Controllers\Reports\RollingCashController;
use App\Http\Controllers\Reports\SalesDetailController;
use App\Http\Controllers\Reports\SalesPurchaseSummaryReportController;
use App\Http\Controllers\Reports\SalesReconReportController;
use App\Http\Controllers\Reports\SalesSummaryReportController;
use App\Http\Controllers\Reports\ScenarioAnalysisReportController;
use App\Http\Controllers\Reports\StatementOfChangesInEquityController;
use App\Http\Controllers\Reports\TaxReportController;
use App\Http\Controllers\Reports\TaxReports\Form1601eqController;
use App\Http\Controllers\Reports\TaxReports\Form1702qController;
use App\Http\Controllers\Reports\TaxReports\Form1702rtController;
use App\Http\Controllers\Reports\TaxReports\Form2550qController;
use App\Http\Controllers\Reports\TaxReports\QuarterlyAlphalistOfPayeesController;
use App\Http\Controllers\Reports\TaxReports\SummaryAlphalistOfWithholdingTaxesController;
use App\Http\Controllers\Reports\TrialBalanceController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/reports',
    'middleware' => ['type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::get('/financial-report', [FinancialReportController::class, 'index'])
        ->name('financial-report');
    Route::get('/financial-reports/balance-sheet', [BalanceSheetReportController::class, 'index'])
        ->name('financial-reports.balance-sheet');
    Route::post('/financial-reports/balance-sheet/generate-pdf', [BalanceSheetReportController::class, 'generatePdf'])
        ->name('financial-reports.balance-sheet.generatePdf');
    Route::post('/financial-reports/balance-sheet/export-excel', [BalanceSheetReportController::class, 'exportExcel'])
        ->name('financial-reports.balance-sheet.exportExcel');
    Route::get('/financial-reports/income-statement', [IncomeStatementReportController::class, 'index'])
        ->name('financial-reports.income-statement');
    Route::post('/financial-reports/income-statement/generate-pdf', [IncomeStatementReportController::class, 'generatePdf'])
        ->name('financial-reports.income-statement.generatePdf');
    Route::post('/financial-reports/income-statement/export-excel', [IncomeStatementReportController::class, 'exportExcel'])
        ->name('financial-reports.income-statement.exportExcel');
    Route::get('/financial-reports/statement-of-cash-flows', [CashFlowStatementController::class, 'index'])
        ->name('financial-reports.statement-of-cash-flows');
    Route::get('/financial-reports/statement-of-changes-in-equity', [StatementOfChangesInEquityController::class, 'index'])
        ->name('financial-reports.statement-of-changes-in-equity');
    Route::controller(TaxReportController::class)->group(function () {
        Route::get('/tax-report', 'index')->name('tax-report');
    });

    Route::get('/tax-reports/form-2550q', [Form2550qController::class, 'index'])->name('tax-reports.form-2550q');
    Route::get('/tax-reports/form-2550q/generate-pdf', [Form2550qController::class, 'generatePdf'])->name('tax-reports.form-2550q.generatePdf');
    Route::post('/tax-reports/form-2550q/export', [Form2550qController::class, 'export'])->name('tax-reports.form-2550q.export');
    Route::get('/tax-reports/form-1702q', [Form1702qController::class, 'index'])->name('tax-reports.form-1702q');
    Route::get('/tax-reports/form-1702q/generate-pdf', [Form1702qController::class, 'generatePdf'])->name('tax-reports.form-1702q.generatePdf');
    Route::post('/tax-reports/form-1702q/export', [Form1702qController::class, 'export'])->name('tax-reports.form-1702q.export');

    Route::get('/tax-reports/form-1702rt', [Form1702rtController::class, 'index'])->name('tax-reports.form-1702rt');
    Route::get('/tax-reports/form-1702rt/generate-pdf', [Form1702rtController::class, 'generatePdf'])->name('tax-reports.form-1702rt.generatePdf');
    Route::get('/tax-reports/form-1601eq', [Form1601eqController::class, 'index'])->name('tax-reports.form-1601eq');
    Route::get('/tax-reports/form-1601eq/generate-pdf', [Form1601eqController::class, 'generatePdf'])->name('tax-reports.form-1601eq.generatePdf');
    Route::post('/tax-reports/form-1601eq/export', [Form1601eqController::class, 'export'])->name('tax-reports.form-1601eq.export');
    Route::get('/tax-reports/quarterly-alphalist-of-payees', [QuarterlyAlphalistOfPayeesController::class, 'index'])->name('tax-reports.quarterly-alphalist-of-payees');
    Route::post('/tax-reports/quarterly-alphalist-of-payees/export', [QuarterlyAlphalistOfPayeesController::class, 'export'])->name('tax-reports.quarterly-alphalist-of-payees.export');
    Route::get('/tax-reports/summary-alphalist-of-withholding-taxes', [SummaryAlphalistOfWithholdingTaxesController::class, 'index'])->name('tax-reports.summary-alphalist-of-withholding-taxes');
    Route::post('/tax-reports/summary-alphalist-of-withholding-taxes/export', [SummaryAlphalistOfWithholdingTaxesController::class, 'export'])->name('tax-reports.summary-alphalist-of-withholding-taxes.export');

    Route::view('/management-report', 'pages.coming-soon')
        ->middleware('comingsoon')
        ->name('management-report');
    Route::view('/reconciliation-report', 'pages.coming-soon')
        ->middleware('comingsoon')
        ->name('reconciliation-report');

    // Route::view('/cashflow-summary', 'reports.cashflow-summary.index')->name('cashflow-summary');
    Route::controller(CashflowSummaryController::class)
        ->prefix('cashflow')
        ->name('cashflow.')
        ->middleware(['guide:reports/cashflow/cashflow'])
        ->group(function () {
            Route::get('/summary', 'index')->name('summary');
            Route::get('/projects', 'projects')->name('projects');
            Route::get('/detailed', 'detailed')->name('detailed');

            // By Category
            Route::get('/by-category', 'byCategory')->name('by-category');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{cipher}', 'edit')->name('edit');
            Route::patch('/update/{cipher}', 'update')->name('update');
            Route::delete('/delete/{cipher}', 'destroy')->name('destroy');

            // Export
            Route::post('export/cashflow-summary', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(RollingCashController::class)
        ->prefix('rolling-cashflow')
        ->name('rolling-cashflow.')
        ->middleware('guide:reports/cashflow/rolling-cashflow-forecast')
        ->group(function () {
            // Tabs
            Route::get('/forecast', 'index')->name('forecast');
            Route::get('/projects', 'projects')->name('projects');
            Route::get('/detailed', 'detailed')->name('detailed');

            // By Category
            Route::get('/by-category', 'byCategory')->name('by-category');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{cipher}', 'edit')->name('edit');
            Route::patch('/update/{cipher}', 'update')->name('update');
            Route::delete('/delete/{cipher}', 'destroy')->name('destroy');

            // Export
            Route::post('/export', 'exportForecastExport')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');

            Route::post('/export-pdf', 'exportPdfForecast')->name('export-pdf');
        });

    Route::controller(CashPositionController::class)
        // ->middleware('comingsoon')
        ->prefix('cash-positions')
        ->name('cash-positions.')
        ->middleware('guide:reports/cashflow/cash-positions')
        ->group(function () {
            // Tabs
            Route::get('/', 'index')->name('index');
            Route::get('/as-of-date', 'asOfDate')->name('asOfDate');
            Route::get('allbanks', 'allbanks')->middleware('comingsoon')->name('allbanks');
            Route::get('perbank', 'perbank')->middleware('comingsoon')->name('perbank');

            // Export
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
            Route::post('/export', 'export')->name('export');
        });

    Route::controller(ArcReportController::class)
        ->prefix('arc-reports')
        ->name('arc-reports.')
        ->middleware('guide:reports/inflow/arc-reports')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(AgingReportController::class)
        ->prefix('aging-reports')
        ->name('aging-reports.')
        ->middleware('guide:reports/inflow/aging-reports')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-customer', 'perCustomer')->name('perCustomer');
            Route::get('statement', 'statement')->name('statement');
            Route::post('/export/detailed', 'exportDetailed')->name('export-detailed');
            Route::post('/export/per-customer', 'exportPerCustomer')->name('export-per-customer');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    Route::resource('/aging-reports', AgingReportController::class)
        ->middleware('guide:reports/inflow/aging-reports')
        ->only(['index']);

    Route::controller(ApAgingReportController::class)
        ->prefix('accounts-payable-aging-reports')
        ->name('accounts-payable-aging-reports.')
        ->middleware('guide:reports/outflow/accounts-payable-aging-reports')
        ->group(function () {
            Route::get('detailed-report', 'detailedReport')->name('detailedReport');
            Route::get('per-vendor', 'perVendor')->name('perVendor');
            Route::post('/export/detailed', 'exportDetailed')->name('export-detailed');
            Route::post('/export/per-vendor', 'exportPerVendor')->name('export-per-vendor');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
    Route::resource('/accounts-payable-aging-reports', ApAgingReportController::class)
        ->middleware('guide:reports/outflow/accounts-payable-aging-reports')
        ->only(['index']);

    Route::controller(OverpaymentController::class)
        ->prefix('overpayments')
        ->name('overpayments.')
        ->middleware(['guide:reports/inflow/overpayments', 'comingsoon'])
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(CollectionSummaryReport::class)
        ->prefix('collection-summaries')
        ->name('collection-summaries.')
        ->middleware('guide:reports/inflow/collection-summary')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/detailed', 'detailed')->name('detailed');
            Route::get('/per-customers', 'perCustomer')->name('perCustomer');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(PaymentListingReportController::class)
        ->prefix('payment-listings')
        ->name('payment-listings.')
        ->middleware('guide:reports/outflow/payment-listing-report')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/detailed', 'detailed')->name('detailed');
            Route::get('/per-vendor', 'perVendor')->name('perVendor');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    /**
     * Backlog Feature hide/unused temporarily
     */
    Route::controller(InHouseSalesTrendController::class)
        ->prefix('in-house-sales-trends')
        ->name('in-house-sales-trends.')
        ->middleware('comingsoon')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(SalesSummaryReportController::class)
        ->prefix('sales-summaries')
        ->name('sales-summaries.')
        ->middleware('guide:reports/inflow/sales-summary-report')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            Route::get('/by-vat-sales', 'byVatSales')->name('byVatSales');

            Route::get('/by-customer', 'byCustomer')->name('byCustomer');

            // Category Tab
            Route::get('/by-category', 'byCategory')->name('byCategory');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{cipher}', 'edit')->name('edit');
            Route::patch('/update/{cipher}', 'update')->name('update');
            Route::delete('/delete/{cipher}', 'destroy')->name('destroy');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(SalesPurchaseSummaryReportController::class)
        ->prefix('tax-reports')
        ->name('tax-reports.')
        ->group(function () {
            Route::get('/summary-of-sales', 'sales')
                ->middleware('guide:reports/tax-reports/summary-of-sales')
                ->name('summary-of-sales');
            Route::get('/summary-of-purchases', 'purchases')
                ->middleware('guide:reports/tax-reports/summary-of-purchases')
                ->name('summary-of-purchases');
            Route::post('/summary-of-sales/export', 'exportSales')
                ->middleware('guide:reports/tax-reports/summary-of-sales')
                ->name('summary-of-sales.export');
            Route::post('/summary-of-purchases/export', 'exportPurchases')
                ->middleware('guide:reports/tax-reports/summary-of-purchases')
                ->name('summary-of-purchases.export');
        });

    Route::controller(SalesDetailController::class)
        ->prefix('sales-details')
        ->name('sales-details.')
        ->middleware('guide:reports/inflow/sales-detail-report')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(SalesReconReportController::class)
        ->prefix('sales-recons')
        ->name('sales-recons.')
        ->middleware('guide:reports/inflow/sales-recon-report')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(CwtSummaryReportController::class)
        ->middleware(['comingsoon', 'guide:reports/cashflow/cwt-2307-summary'])
        ->prefix('cwt-summaries')
        ->name('cwt-summaries.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/vendors', 'vendor')->name('vendor');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(ScenarioAnalysisReportController::class)
        // ->middleware('comingsoon')
        ->prefix('scenario-analysis')
        ->name('scenario-analysis.')
        ->middleware('guide:reports/cashflow/scenario-analysis-report')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');

            Route::get('/edit/{cipher}', 'edit')->name('edit');
            Route::patch('/update/{cipher}', 'update')->name('update');
            Route::delete('/delete/{cipher}', 'destroy')->name('destroy');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(ExpenseSummaryReportController::class)
        ->prefix('expense-summaries')
        ->name('expense-summaries.')
        ->middleware('guide:reports/outflow/expense-summary-report')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            Route::get('/by-vendor', 'byVendor')->name('byVendor');

            // Category Tab
            Route::get('/by-category', 'byCategory')->name('byCategory');
            // Report CRUD
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{cipher}', 'edit')->name('edit');
            Route::patch('/update/{cipher}', 'update')->name('update');
            Route::delete('/delete/{cipher}', 'destroy')->name('destroy');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(TrialBalanceController::class)
        ->prefix('trial-balances')
        ->middleware('guide:reports/accounting/trial-balance')
        ->name('trial-balances.')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // For Posting
            Route::get('/annually/for-positng', 'annuallyForPosting')->name('annually-for-posting');
            Route::get('/monthly/for-posting', 'monthlyForPosting')->name('monthly-for-posting');

            // Posted
            Route::get('monthly/posted', 'monthlyPosted')->name('monthly-posted');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(GeneralLedgerSummaryController::class)
        ->prefix('general-ledger-summaries')
        ->middleware('guide:reports/accounting/general-ledger-summary')
        ->name('general-ledger-summaries.')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(GeneralLedgerDetailController::class)
        ->prefix('general-ledger-details')
        ->name('general-ledger-details.')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('generate-pdf', 'generatePdf')->name('generatePdf');
        });

    Route::controller(JournalEntrySummaryListController::class)
        ->prefix('journal-entry-summaries')
        ->middleware('guide:reports/accounting/journal-entry-summary-list')
        ->name('journal-entry-summaries.')
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('archives', 'archives')->name('archives');

            // Profile
            Route::get('/show//{journal_entry}/{model?}/{id?}', 'show')->name('show');

            // Actions
            Route::get('edit/{journal_entry}', 'edit')->name('edit');
            Route::post('forReview/{journal_entry}', 'forReview')->name('forReview');
            Route::post('forPosting/{journal_entry}', 'forPosting')->name('forPosting');
            Route::post('posting/{journal_entry}', 'posting')->name('posting');
            Route::post('revertStatus/{journal_entry}', 'revertStatus')->name('revertStatus');

            Route::post('restore/{journal_entry}', 'restore')->name('restore');

            // Batch Actions
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('batch-post', 'batchPost')->name('batchPost');
            Route::post('batch-for-posting', 'batchForPosting')->name('batchForPosting');
            Route::post('batch-unpost', 'batchUnpost')->name('batchUnpost');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export
            Route::post('/export', 'export')->name('export');
        });

    Route::controller(JournalReportController::class)
        ->prefix('journal-reports')
        ->name('journal-reports.')
        ->group(function () {
            Route::get('/', 'index')->name('index');

            // Index Table lists
            Route::get('/sales', 'salesJournal')
                ->middleware('guide:reports/accounting/sales-journal')
                ->name('sales');
            Route::get('/cash-receipts', 'cashReceiptsJournal')
                ->middleware('guide:reports/accounting/cash-receipts-journal')
                ->name('cash-receipts');
            Route::get('/purchases', 'purchasesJournal')
                ->middleware('guide:reports/accounting/purchase-journal')
                ->name('purchases');
            Route::get('/cash-disbursements', 'cashDisbursementsJournal')
                ->middleware('guide:reports/accounting/cash-disbursement-journal')
                ->name('cash-disbursements');
            Route::get('/manual', 'manualJournal')
                ->middleware('guide:reports/accounting/manual-journal')
                ->name('manual');

            // Export
            Route::post('/export', 'export')->name('export');
            Route::get('/generate-pdf', 'generatePdf')->name('generatePdf');
        });
});
