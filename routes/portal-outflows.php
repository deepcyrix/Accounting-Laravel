<?php

use App\Http\Controllers\Portal\ExcelController;
use App\Http\Controllers\Portal\Outflows\CashAdvanceController;
use App\Http\Controllers\Portal\Outflows\CashReturnController;
use App\Http\Controllers\Portal\Outflows\CashVoucherController;
use App\Http\Controllers\Portal\Outflows\CheckVoucherController;
use App\Http\Controllers\Portal\Outflows\LiquidationController;
use App\Http\Controllers\Portal\Outflows\PaymentRequestController;
use App\Http\Controllers\Portal\Outflows\PettyCashVoucherController;
use App\Http\Controllers\Portal\Outflows\ProjectCashAdvanceController;
use App\Http\Controllers\Portal\Outflows\ReimbursementController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/outflows', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::post('/cash-advances/batch-delete', [CashAdvanceController::class, 'batchDelete'])->name('cash-advances.batchDelete');
    Route::post('/cash-advances/{cipher}/submit', [CashAdvanceController::class, 'submit'])->name('cash-advances.submit');
    Route::post('/cash-advances/{cipher}/upload', [CashAdvanceController::class, 'upload'])->name('cash-advances.upload');
    Route::post('/cash-advances/{cipher}/approve', [CashAdvanceController::class, 'approve'])->name('cash-advances.approve');
    Route::get('/cash-advances/{uuid}/attachment', [CashAdvanceController::class, 'retrieve'])->name('cash-advances.retrieve');
    Route::get('/cash-advances/{cipher}/attach-liquidation', [CashAdvanceController::class, 'liquidize'])->name('cash-advances.liquidize');
    Route::get('/cash-advances/archives', [CashAdvanceController::class, 'archives'])->name('cash-advances.archives');
    Route::delete('/cash-advances/force-delete/{id}', [CashAdvanceController::class, 'forceDelete'])->name('cash-advances.forceDelete');
    Route::get('/cash-advances/restore/{id}', [CashAdvanceController::class, 'restore'])->name('cash-advances.restore');
    Route::post('/cash-advances/batch-force-delete', [CashAdvanceController::class, 'batchForceDelete'])->name('cash-advances.batchForceDelete');
    Route::post('/cash-advances/batch-restore', [CashAdvanceController::class, 'batchRestore'])->name('cash-advances.batchRestore');
    Route::resource('cash-advances', CashAdvanceController::class);

    Route::get('/liquidations/{uuid}/attachment', [LiquidationController::class, 'retrieve'])->name('liquidations.retrieve');
    Route::resource('liquidations', LiquidationController::class);

    Route::resource('outflows/cash-returns', CashReturnController::class)->only(['store', 'update']);
    Route::resource('outflows/reimbursements', ReimbursementController::class)->only(['store', 'update']);

    Route::post('/project-cash-advances/batch-delete', [ProjectCashAdvanceController::class, 'batchDelete'])->name('project-cash-advances.batchDelete');
    Route::get('project-cash-advances/archives', [ProjectCashAdvanceController::class, 'archives'])->name('cash-advances.archives');
    Route::delete('/project-cash-advances/force-delete/{id}', [ProjectCashAdvanceController::class, 'forceDelete'])->name('cash-advances.forceDelete');
    Route::get('/project-cash-advances/restore/{id}', [ProjectCashAdvanceController::class, 'restore'])->name('cash-advances.restore');
    Route::post('/project-cash-advances/batch-force-delete', [ProjectCashAdvanceController::class, 'batchForceDelete'])->name('cash-advances.batchForceDelete');
    Route::post('/project-cash-advances/batch-restore', [ProjectCashAdvanceController::class, 'batchRestore'])->name('cash-advances.batchRestore');
    Route::resource('project-cash-advances', ProjectCashAdvanceController::class);

    Route::post('/payment-requests/batch-delete', [PaymentRequestController::class, 'batchDelete'])->name('payment-requests.batchDelete');
    Route::resource('payment-requests', PaymentRequestController::class);

    Route::post('/cash-vouchers/batch-delete', [CashVoucherController::class, 'batchDelete'])->name('cash-vouchers.batchDelete');
    Route::post('/cash-vouchers/{cipher}/upload', [CashVoucherController::class, 'upload'])->name('cash-vouchers.upload');
    Route::post('/cash-vouchers/{cipher}/approve', [CashVoucherController::class, 'approve'])->name('cash-vouchers.approve');
    Route::resource('cash-vouchers', CashVoucherController::class);

    Route::post('/check-vouchers/batch-delete', [CheckVoucherController::class, 'batchDelete'])->name('check-vouchers.batchDelete');
    Route::resource('check-vouchers', CheckVoucherController::class);

    Route::post('/petty-cash-vouchers/batch-delete', [PettyCashVoucherController::class, 'batchDelete'])->name('petty-cash-vouchers.batchDelete');
    Route::resource('petty-cash-vouchers', PettyCashVoucherController::class);

    //Reports Excel Export
    Route::get('/reports/calf-xlsx', [ExcelController::class, 'generateCashAdvances'])->name('reports.calf-xlsx');
});
