<?php

use App\Http\Controllers\Outflows\BudgetAllocationController;
use App\Http\Controllers\Outflows\CashAdvanceController;
use App\Http\Controllers\Outflows\CashReturnController;
use App\Http\Controllers\Outflows\CashVoucherController;
use App\Http\Controllers\Outflows\CheckVoucherController;
use App\Http\Controllers\Outflows\LiquidationController;
use App\Http\Controllers\Outflows\PaymentRequestController;
use App\Http\Controllers\Outflows\PettyCashVoucherController;
use App\Http\Controllers\Outflows\ProjectCashAdvanceController;
use App\Http\Controllers\Outflows\ProjectLiquidationController;
use App\Http\Controllers\Outflows\ReimbursementController;
use App\Http\Controllers\Outflows\SliTransactionController;
use App\Http\Controllers\Outflows\TelexVoucherController;
use App\Http\Controllers\Outflows\VoucherController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/outflows',
    'middleware' => ['type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::controller(SliTransactionController::class)
        ->prefix('sli-transactions')
        ->name('sli-transactions.')
        ->middleware('guide:outflows/sli-transactions')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('import', 'import')->name('import');
            Route::post('export', 'export')->name('export');
        });

    Route::controller(BudgetAllocationController::class)
        ->prefix('budget-allocations')
        ->name('budget-allocations.')
        ->middleware('guide:outflows/budget-allocations')
        ->group(function () {

            // Process
            Route::post('{cipher}/submit', 'submit')->name('submit');
            // Route::post('{cipher}/upload', 'upload')->name('upload');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('{cipher}/attach-payment-request', 'attachPrf')->name('attachPrf');

            // View Route
            Route::get('/create/{type}', 'create')
                ->where('type', 'onetime|daily|weekly|monthly|quarterly|yearly|custom')
                ->name('create');

            Route::get('/{id}/{type}', 'edit')
                ->where('type', 'onetime|daily|weekly|monthly|quarterly|yearly|custom')
                ->name('edit');

            Route::get('/{cipher}/period', 'showPeriod')
                ->name('showPeriod');

            // Delete And Restore
            Route::get('records/archives', 'archives')->name('archives');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('budget-allocations', BudgetAllocationController::class)
        ->middleware('guide:outflows/budget-allocations')
        ->except(['create', 'edit']);

    Route::controller(CashAdvanceController::class)
        ->prefix('cash-advances')
        ->name('cash-advances.')
        ->middleware('guide:outflows/cash-advances')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/submit', 'submit')->name('submit');
            // Route::post('{cipher}/upload', 'upload')->name('upload');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::get('{uuid}/attachment', 'retrieve')->name('retrieve');
            Route::get('{cipher}/attach-liquidation', 'liquidize')->name('liquidize');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });

    Route::post('cash-advances/quickstore', [CashAdvanceController::class, 'quickStore'])->name('cash-advances.quickstore');
    Route::get('cash-advances/quick-create', [CashAdvanceController::class, 'quickCreate'])
        ->middleware('guide:outflows/cash-advances')
        ->name('cash-advances.quickcreate');
    Route::resource('cash-advances', CashAdvanceController::class)->middleware('guide:outflows/cash-advances');

    Route::controller(LiquidationController::class)
        ->prefix('liquidations')
        ->name('liquidations.')
        ->middleware('guide:outflows/project-cash-advances')
        ->group(function () {
            Route::get('/{uuid}/attachment', 'retrieve')->name('retrieve');

            Route::post('/submit-liquidation/{cash_advance_id}', 'submit')->name('submit');
        });
    // Route::resource('liquidations', LiquidationController::class)->only(['index', 'store', 'edit','update', 'retrieve']);

    Route::resource('cash-returns', CashReturnController::class)->only(['store', 'update']);
    Route::resource('reimbursements', ReimbursementController::class)->only(['store', 'update']);

    Route::controller(ProjectCashAdvanceController::class)
        ->prefix('project-cash-advances')
        ->name('project-cash-advances.')
        ->middleware('guide:outflows/project-cash-advances')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/link', 'link')->name('link');
            Route::post('{cipher}/submit', 'submit')->name('submit');
            // Route::post('{cipher}/upload', 'upload')->name('upload');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            // Route::get('{uuid}/attachment', [ProjectCashAdvanceController::class, 'retrieve'])->name('retrieve');
            Route::get('{cipher}/attach-liquidation', 'liquidize')->name('liquidize');
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });

    Route::post('project-cash-advances/quickstore', [ProjectCashAdvanceController::class, 'quickStore'])->name('project-cash-advances.quickstore');
    Route::get('project-cash-advances/quick-create', [ProjectCashAdvanceController::class, 'quickCreate'])
        ->middleware('guide:outflows/project-cash-advances')
        ->name('project-cash-advances.quickcreate');
    Route::resource('project-cash-advances', ProjectCashAdvanceController::class)->middleware('guide:outflows/project-cash-advances');

    Route::controller(ProjectLiquidationController::class)
        ->prefix('project-liquidations')
        ->name('project-liquidations.')
        ->middleware('guide:outflows/project-cash-advances')
        ->group(function () {
            Route::get('/{uuid}/attachment', 'retrieve')->name('retrieve');

            Route::post('/submit-liquidation/{cash_advance_id}', 'submit')->name('submit');
        });
    // Route::get('/project-liquidations/{uuid}/attachment', [ProjectLiquidationController::class, 'retrieve'])->name('project-liquidations.retrieve');
    // Route::resource('project-liquidations', ProjectLiquidationController::class)->only(['index', 'store', 'edit','update', 'retrieve']);

    Route::controller(PaymentRequestController::class)
        ->prefix('payment-requests')
        ->name('payment-requests.')
        ->middleware('guide:outflows/payment-requests')
        ->group(function () {
            // Action Route
            // Set For Approval Status
            Route::post('{cipher}/submit', 'submit')->name('submit');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::post('{cipher}/review', 'review')->name('review');
            Route::post('{cipher}/release', 'release')->name('release');
            Route::post('{cipher}/link-advance', 'linkAdvance')->name('linkAdvance');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');
            Route::get('restore/{id}', 'restore')->name('restore');

            // JSON Route
            Route::get('fetch', 'fetch')->name('fetch');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('payment-requests', PaymentRequestController::class)->middleware('guide:outflows/payment-requests');
    Route::controller(CashVoucherController::class)
        ->prefix('cash-vouchers')
        ->name('cash-vouchers.')
        ->middleware('guide:outflows/cash-vouchers')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/attach-payment-request', 'attachPrf')->name('attachPrf');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::post('{cipher}/submit', 'submit')->name('submit');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/generate-bir-2307', 'generateBir2307')->name('generateBir2307')->middleware('throttle.pdf');
            Route::get('by-code/{code}', 'showByCode')->name('by-code');
        });
    Route::resource('cash-vouchers', CashVoucherController::class)->middleware('guide:outflows/cash-vouchers');

    Route::controller(VoucherController::class)
        ->prefix('vouchers')
        ->name('vouchers.')
        ->middleware('guide:outflows/vouchers')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/attach-payment-request', 'attachPrf')->name('attachPrf');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::post('{cipher}/submit', 'submit')->name('submit');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/generate-bir-2307', 'generateBir2307')->name('generateBir2307')->middleware('throttle.pdf');
            Route::get('by-code/{code}', 'showByCode')->name('by-code');
        });
    Route::resource('vouchers', VoucherController::class)->middleware('guide:outflows/vouchers');

    Route::controller(TelexVoucherController::class)
        ->prefix('telex-vouchers')
        ->name('telex-vouchers.')
        ->middleware('guide:outflows/telex-vouchers')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/attach-payment-request', 'attachPrf')->name('attachPrf');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::post('{cipher}/submit', 'submit')->name('submit');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/generate-bir-2307', 'generateBir2307')->name('generateBir2307')->middleware('throttle.pdf');
            Route::get('by-code/{code}', 'showByCode')->name('by-code');
        });
    Route::resource('telex-vouchers', TelexVoucherController::class)->middleware('guide:outflows/telex-vouchers');

    Route::controller(CheckVoucherController::class)
        ->prefix('check-vouchers')
        ->name('check-vouchers.')
        ->middleware('guide:outflows/check-vouchers')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/attach-payment-request', 'attachPrf')->name('attachPrf');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::post('{cipher}/submit', 'submit')->name('submit');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/generate-bir-2307', 'generateBir2307')->name('generateBir2307')->middleware('throttle.pdf');
            Route::get('by-code/{code}', 'showByCode')->name('by-code');
        });
    Route::resource('check-vouchers', CheckVoucherController::class)->middleware('guide:outflows/check-vouchers');

    Route::controller(PettyCashVoucherController::class)
        ->prefix('petty-cash-vouchers')
        ->name('petty-cash-vouchers.')
        ->middleware('guide:outflows/petty-cash-vouchers')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('{cipher}/attach-payment-request', 'attachPrf')->name('attachPrf');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');
            Route::post('{cipher}/close', 'close')->name('close');
            Route::post('{cipher}/submit', 'submit')->name('submit');

            // Delete & Restore Route
            Route::get('archives', 'archives')->name('archives');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export Route
            Route::post('export', 'export')->name('export');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/generate-bir-2307', 'generateBir2307')->name('generateBir2307')->middleware('throttle.pdf');
            Route::get('by-code/{code}', 'showByCode')->name('by-code');
        });
    Route::resource('petty-cash-vouchers', PettyCashVoucherController::class)->middleware('guide:outflows/petty-cash-vouchers');
});
