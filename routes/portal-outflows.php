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
use App\Http\Controllers\Outflows\TelexVoucherController;
use App\Http\Controllers\Portal\ExcelController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/outflows', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::controller(BudgetAllocationController::class)->prefix('budget-allocations')->name('budget-allocations.')->group(function () {
        Route::post('{cipher}/submit', 'submit')->name('submit');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');

        Route::get('/create/{type}', 'create')
            ->where('type', 'onetime|daily|weekly|monthly|quarterly|yearly')
            ->name('create');

        Route::get('/{id}/{type}', 'edit')
            ->where('type', 'onetime|daily|weekly|monthly|quarterly|yearly')
            ->name('edit');

        Route::get('records/archives', 'archives')->name('archives');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
        Route::delete('removeItem/{id}', 'removeItem')->name('removeItem');
    });
    Route::resource('budget-allocations', BudgetAllocationController::class)->except(['create', 'edit']);

    Route::group(['prefix'=>'cash-advances', 'as'=>'cash-advances.'], function () {
        Route::post('batch-delete', [CashAdvanceController::class, 'batchDelete'])->name('batchDelete');
        Route::post('{cipher}/submit', [CashAdvanceController::class, 'submit'])->name('submit');
        Route::post('{cipher}/upload', [CashAdvanceController::class, 'upload'])->name('upload');
        Route::post('{cipher}/approve', [CashAdvanceController::class, 'approve'])->name('approve');
        Route::get('{uuid}/attachment', [CashAdvanceController::class, 'retrieve'])->name('retrieve');
        Route::get('{cipher}/attach-liquidation', [CashAdvanceController::class, 'liquidize'])->name('liquidize');
        Route::get('archives', [CashAdvanceController::class, 'archives'])->name('archives');
        Route::delete('force-delete/{id}', [CashAdvanceController::class, 'forceDelete'])->name('forceDelete');
        Route::get('restore/{id}', [CashAdvanceController::class, 'restore'])->name('restore');
        Route::post('batch-force-delete', [CashAdvanceController::class, 'batchForceDelete'])->name('batchForceDelete');
        Route::post('batch-restore', [CashAdvanceController::class, 'batchRestore'])->name('batchRestore');
    });
    Route::post('cash-advances/quickstore', [CashAdvanceController::class, 'quickStore'])->name('cash-advances.quickstore');
    Route::get('cash-advances/quick-create', [CashAdvanceController::class, 'quickCreate'])->name('cash-advances.quickcreate');
    Route::resource('cash-advances', CashAdvanceController::class);

    Route::get('/liquidations/{uuid}/attachment', [LiquidationController::class, 'retrieve'])->name('liquidations.retrieve');
    Route::resource('liquidations', LiquidationController::class)->only(['index', 'store', 'retrieve']);

    Route::resource('cash-returns', CashReturnController::class)->only(['store']);
    Route::resource('reimbursements', ReimbursementController::class)->only(['store']);

    Route::group(['prefix'=>'project-cash-advances', 'as'=>'project-cash-advances.'], function () {
        Route::post('batch-delete', [ProjectCashAdvanceController::class, 'batchDelete'])->name('batchDelete');
        Route::post('{cipher}/link', [ProjectCashAdvanceController::class, 'link'])->name('link');
        Route::post('{cipher}/submit', [ProjectCashAdvanceController::class, 'submit'])->name('submit');
        Route::post('{cipher}/upload', [ProjectCashAdvanceController::class, 'upload'])->name('upload');
        Route::post('{cipher}/approve', [ProjectCashAdvanceController::class, 'approve'])->name('approve');
        // Route::get('{uuid}/attachment', [ProjectCashAdvanceController::class, 'retrieve'])->name('retrieve');
        Route::get('{cipher}/attach-liquidation', [ProjectCashAdvanceController::class, 'liquidize'])->name('liquidize');
        Route::get('archives', [ProjectCashAdvanceController::class, 'archives'])->name('archives');
        Route::delete('force-delete/{id}', [ProjectCashAdvanceController::class, 'forceDelete'])->name('forceDelete');
        Route::get('restore/{id}', [ProjectCashAdvanceController::class, 'restore'])->name('restore');
        Route::post('batch-force-delete', [ProjectCashAdvanceController::class, 'batchForceDelete'])->name('batchForceDelete');
        Route::post('batch-restore', [ProjectCashAdvanceController::class, 'batchRestore'])->name('batchRestore');
    });
    Route::post('project-cash-advances/quickstore', [ProjectCashAdvanceController::class, 'quickStore'])->name('project-cash-advances.quickstore');
    Route::get('project-cash-advances/quick-create', [ProjectCashAdvanceController::class, 'quickCreate'])->name('project-cash-advances.quickcreate');
    Route::resource('project-cash-advances', ProjectCashAdvanceController::class);

    Route::get('/project-liquidations/{uuid}/attachment', [ProjectLiquidationController::class, 'retrieve'])->name('project-liquidations.retrieve');
    Route::resource('project-liquidations', ProjectLiquidationController::class)->only(['index', 'store', 'retrieve']);

    Route::group(['prefix' => 'payment-requests', 'as'=>'payment-requests.'], function () {
        Route::post('batch-delete', [PaymentRequestController::class, 'batchDelete'])->name('batchDelete');
        Route::post('{cipher}/submit', [PaymentRequestController::class, 'submit'])->name('submit');
        Route::post('{cipher}/upload', [PaymentRequestController::class, 'upload'])->name('upload');
        Route::post('/{cipher}/uploadwt', [PaymentRequestController::class, 'uploadwt'])->name('uploadwt');
        Route::post('{cipher}/approve', [PaymentRequestController::class, 'approve'])->name('approve');
        Route::post('{cipher}/close', [PaymentRequestController::class, 'close'])->name('close');
        Route::post('{cipher}/review', [PaymentRequestController::class, 'review'])->name('review');
        Route::post('{cipher}/release', [PaymentRequestController::class, 'release'])->name('release');
        Route::patch('/{cipher}/updatex', [PaymentRequestController::class, 'updatex'])->name('updatex');
        Route::get('/{cipher}/editx', [PaymentRequestController::class, 'editx'])->name('editx');

        Route::get('fetch', [PaymentRequestController::class, 'fetch'])->name('fetch');
        Route::get('archives', [PaymentRequestController::class, 'archives'])->name('archives');
        Route::delete('force-delete/{id}', [PaymentRequestController::class, 'forceDelete'])->name('forceDelete');
        Route::get('restore/{id}', [PaymentRequestController::class, 'restore'])->name('restore');
        Route::post('batch-force-delete', [PaymentRequestController::class, 'batchForceDelete'])->name('batchForceDelete');
        Route::post('batch-restore', [PaymentRequestController::class, 'batchRestore'])->name('batchRestore');
    });
    Route::resource('payment-requests', PaymentRequestController::class);

    Route::controller(CashVoucherController::class)->prefix('cash-vouchers')
    ->name('cash-vouchers.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/submit', 'submit')->name('submit');

        Route::get('archives', 'archives')->name('archives');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
    });
    Route::resource('cash-vouchers', CashVoucherController::class);

    Route::controller(TelexVoucherController::class)->prefix('telex-vouchers')
    ->name('telex-vouchers.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/submit', 'submit')->name('submit');

        Route::get('archives', 'archives')->name('archives');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
    });
    Route::resource('telex-vouchers', TelexVoucherController::class);

    Route::controller(CheckVoucherController::class)->prefix('check-vouchers')
    ->name('check-vouchers.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/submit', 'submit')->name('submit');

        Route::get('archives', 'archives')->name('archives');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
    });

    Route::resource('check-vouchers', CheckVoucherController::class);

    Route::controller(PettyCashVoucherController::class)->prefix('petty-cash-vouchers')
    ->name('petty-cash-vouchers.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/submit', 'submit')->name('submit');

        Route::get('archives', 'archives')->name('archives');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
    });
    Route::resource('petty-cash-vouchers', PettyCashVoucherController::class);

    //Reports Excel Export
    Route::get('/reports/calf-xlsx', [ExcelController::class, 'generateCashAdvances'])->name('reports.calf-xlsx');
    Route::get('/reports/pr-xlsx', [ExcelController::class, 'generatePaymentRequests'])->name('reports.pr-xlsx');
    Route::get('/reports/pca-xlsx', [ExcelController::class, 'generateProjectCashAdvances'])->name('reports.pca-xlsx');
    Route::get('/reports/cv-xlsx', [ExcelController::class, 'generateCashVouchers'])->name('reports.cv-xlsx');
    Route::get('/reports/check-xlsx', [ExcelController::class, 'generateCheckVouchers'])->name('reports.check-xlsx');
    Route::get('/reports/pcv-xlsx', [ExcelController::class, 'generatePettyCashVouchers'])->name('reports.pcv-xlsx');
    Route::get('/reports/budget-xlsx', [ExcelController::class, 'generateBudgetAllocation'])->name('reports.budget-xlsx');
    Route::get('/reports/telex-xlsx', [ExcelController::class, 'generateTelexVouchers'])->name('reports.telex-xlsx');
});
