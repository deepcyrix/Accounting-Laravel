<?php

use App\Http\Controllers\Deep\Outflows\CashAdvanceController;
use App\Http\Controllers\Deep\Outflows\CashVoucherController;
use App\Http\Controllers\Deep\Outflows\CheckVoucherController;
use App\Http\Controllers\Deep\Outflows\LiquidationController;
use App\Http\Controllers\Deep\Outflows\PaymentRequestController;
use App\Http\Controllers\Deep\Outflows\PettyCashVoucherController;
use App\Http\Controllers\Deep\Outflows\ProjectCashAdvanceController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/outflows', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::post('/cash-advances/batch-delete', [CashAdvanceController::class, 'batchDelete'])->name('cash-advances.batchDelete');
    Route::post('/cash-advances/{cipher}/submit', [CashAdvanceController::class, 'submit'])->name('cash-advances.submit');
    Route::post('/cash-advances/{cipher}/upload', [CashAdvanceController::class, 'upload'])->name('cash-advances.upload');
    Route::resource('cash-advances', CashAdvanceController::class);

    Route::post('/liquidations/batch-delete', [LiquidationController::class, 'batchDelete'])->name('liquidations.batchDelete');
    Route::resource('liquidations', LiquidationController::class);

    Route::post('/project-cash-advances/batch-delete', [ProjectCashAdvanceController::class, 'batchDelete'])->name('project-cash-advances.batchDelete');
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
});
