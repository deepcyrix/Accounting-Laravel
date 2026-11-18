<?php

use App\Http\Controllers\Backoffice\Inflows\AcknowledgementReceiptController as BackofficeAcknowledgementReceiptController;
use App\Http\Controllers\Backoffice\Inflows\JobOrderController as BackofficeJobOrderController;
use App\Http\Controllers\Backoffice\Inflows\OtherInflowController as BackofficeOtherInflowController;
use App\Http\Controllers\Backoffice\Inflows\ProgressBillingInvoiceController as BackofficeProgressBillingInvoiceController;
use App\Http\Controllers\Backoffice\Inflows\SalesInvoiceController as BackofficeSalesInvoiceController;
use App\Http\Controllers\Backoffice\Inflows\SalesOrderController as BackofficeSalesOrderController;
use App\Http\Controllers\Backoffice\Inflows\ServiceInvoiceController as BackofficeServiceInvoiceController;
use App\Http\Controllers\Backoffice\Outflows\CashAdvanceController as BackofficeCashAdvanceController;
use App\Http\Controllers\Backoffice\Outflows\CashVoucherController as BackofficeCashVoucherController;
use App\Http\Controllers\Backoffice\Outflows\CheckVoucherController as BackofficeCheckVoucherController;
use App\Http\Controllers\Backoffice\Outflows\PaymentRequestController as BackofficePaymentRequestController;
use App\Http\Controllers\Backoffice\Outflows\PettyCashVoucherController as BackofficePettyCashVoucherController;
use App\Http\Controllers\Backoffice\Outflows\ProjectCashAdvanceController as BackofficeProjectCashAdvanceController;
use App\Http\Controllers\Backoffice\Outflows\TelexVoucherController as BackofficeTelexVoucherController;
use App\Http\Controllers\Backoffice\Outflows\VoucherController as BackofficeVoucherController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/backoffice',
    'middleware' => ['type:backoffice', 'auth', 'verified'],
    'as' => 'portal.backoffice.',
], function () {

    // ================================================================
    // INFLOWS
    // ================================================================

    Route::group([
        'prefix' => 'sales-orders',
        'as' => 'sales-orders.',
    ], function () {
        Route::get('/', [BackofficeSalesOrderController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeSalesOrderController::class, 'edit'])->name('alter');
        Route::patch('/{sales_order}', [BackofficeSalesOrderController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeSalesOrderController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeSalesOrderController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeSalesOrderController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeSalesOrderController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeSalesOrderController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeSalesOrderController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'job-orders',
        'as' => 'job-orders.',
    ], function () {
        Route::get('/', [BackofficeJobOrderController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeJobOrderController::class, 'edit'])->name('alter');
        Route::patch('/{job_order}', [BackofficeJobOrderController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeJobOrderController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeJobOrderController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeJobOrderController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeJobOrderController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeJobOrderController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeJobOrderController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'sales-invoices',
        'as' => 'sales-invoices.',
    ], function () {
        Route::get('/', [BackofficeSalesInvoiceController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeSalesInvoiceController::class, 'edit'])->name('alter');
        Route::patch('/{sales_invoice}', [BackofficeSalesInvoiceController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeSalesInvoiceController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeSalesInvoiceController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeSalesInvoiceController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeSalesInvoiceController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeSalesInvoiceController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeSalesInvoiceController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'service-invoices',
        'as' => 'service-invoices.',
    ], function () {
        Route::get('/', [BackofficeServiceInvoiceController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeServiceInvoiceController::class, 'edit'])->name('alter');
        Route::patch('/{service_invoice}', [BackofficeServiceInvoiceController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeServiceInvoiceController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeServiceInvoiceController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeServiceInvoiceController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeServiceInvoiceController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeServiceInvoiceController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeServiceInvoiceController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'progress-billing-invoices',
        'as' => 'progress-billing-invoices.',
    ], function () {
        Route::get('/', [BackofficeProgressBillingInvoiceController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeProgressBillingInvoiceController::class, 'edit'])->name('alter');
        Route::patch('/{progress_billing_invoice}', [BackofficeProgressBillingInvoiceController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeProgressBillingInvoiceController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeProgressBillingInvoiceController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeProgressBillingInvoiceController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeProgressBillingInvoiceController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeProgressBillingInvoiceController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeProgressBillingInvoiceController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'acknowledgement-receipts',
        'as' => 'acknowledgement-receipts.',
    ], function () {
        Route::get('/', [BackofficeAcknowledgementReceiptController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeAcknowledgementReceiptController::class, 'edit'])->name('alter');
        Route::patch('/{acknowledgement_receipt}', [BackofficeAcknowledgementReceiptController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeAcknowledgementReceiptController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeAcknowledgementReceiptController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeAcknowledgementReceiptController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeAcknowledgementReceiptController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeAcknowledgementReceiptController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeAcknowledgementReceiptController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'other-inflows',
        'as' => 'other-inflows.',
    ], function () {
        Route::get('/', [BackofficeOtherInflowController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeOtherInflowController::class, 'edit'])->name('alter');
        Route::patch('/{other_inflow}', [BackofficeOtherInflowController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeOtherInflowController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeOtherInflowController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeOtherInflowController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeOtherInflowController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeOtherInflowController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeOtherInflowController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    // ================================================================
    // OUTFLOWS
    // ================================================================

    Route::group([
        'prefix' => 'payment-requests',
        'as' => 'payment-requests.',
    ], function () {
        Route::get('/', [BackofficePaymentRequestController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficePaymentRequestController::class, 'edit'])->name('alter');
        Route::patch('/{payment_request}', [BackofficePaymentRequestController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficePaymentRequestController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficePaymentRequestController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficePaymentRequestController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficePaymentRequestController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficePaymentRequestController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficePaymentRequestController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'cash-advances',
        'as' => 'cash-advances.',
    ], function () {
        Route::get('/', [BackofficeCashAdvanceController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeCashAdvanceController::class, 'edit'])->name('alter');
        Route::patch('/{cash_advance}', [BackofficeCashAdvanceController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeCashAdvanceController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeCashAdvanceController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeCashAdvanceController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeCashAdvanceController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeCashAdvanceController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeCashAdvanceController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'project-cash-advances',
        'as' => 'project-cash-advances.',
    ], function () {
        Route::get('/', [BackofficeProjectCashAdvanceController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeProjectCashAdvanceController::class, 'edit'])->name('alter');
        Route::patch('/{project_cash_advance}', [BackofficeProjectCashAdvanceController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeProjectCashAdvanceController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeProjectCashAdvanceController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeProjectCashAdvanceController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeProjectCashAdvanceController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeProjectCashAdvanceController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeProjectCashAdvanceController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'cash-vouchers',
        'as' => 'cash-vouchers.',
    ], function () {
        Route::get('/', [BackofficeCashVoucherController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeCashVoucherController::class, 'edit'])->name('alter');
        Route::patch('/{cash_voucher}', [BackofficeCashVoucherController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeCashVoucherController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeCashVoucherController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeCashVoucherController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeCashVoucherController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeCashVoucherController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeCashVoucherController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'check-vouchers',
        'as' => 'check-vouchers.',
    ], function () {
        Route::get('/', [BackofficeCheckVoucherController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeCheckVoucherController::class, 'edit'])->name('alter');
        Route::patch('/{check_voucher}', [BackofficeCheckVoucherController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeCheckVoucherController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeCheckVoucherController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeCheckVoucherController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeCheckVoucherController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeCheckVoucherController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeCheckVoucherController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'petty-cash-vouchers',
        'as' => 'petty-cash-vouchers.',
    ], function () {
        Route::get('/', [BackofficePettyCashVoucherController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficePettyCashVoucherController::class, 'edit'])->name('alter');
        Route::patch('/{petty_cash_voucher}', [BackofficePettyCashVoucherController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficePettyCashVoucherController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficePettyCashVoucherController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficePettyCashVoucherController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficePettyCashVoucherController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficePettyCashVoucherController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficePettyCashVoucherController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'telex-vouchers',
        'as' => 'telex-vouchers.',
    ], function () {
        Route::get('/', [BackofficeTelexVoucherController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeTelexVoucherController::class, 'edit'])->name('alter');
        Route::patch('/{telex_voucher}', [BackofficeTelexVoucherController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeTelexVoucherController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeTelexVoucherController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeTelexVoucherController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeTelexVoucherController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeTelexVoucherController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeTelexVoucherController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

    Route::group([
        'prefix' => 'vouchers',
        'as' => 'vouchers.',
    ], function () {
        Route::get('/', [BackofficeVoucherController::class, 'index'])->name('index');
        Route::get('/{cipher}/edit', [BackofficeVoucherController::class, 'edit'])->name('alter');
        Route::patch('/{voucher}', [BackofficeVoucherController::class, 'update'])->name('update');
        Route::post('/{cipher}/set-status', [BackofficeVoucherController::class, 'setStatus'])->name('set-status');
        Route::post('/{cipher}/review-trail', [BackofficeVoucherController::class, 'storeReviewTrail'])->name('review-trail');
        Route::post('/{cipher}/review-history', [BackofficeVoucherController::class, 'storeReviewHistory'])->name('review-history');
        Route::put('/{cipher}/activity-trail', [BackofficeVoucherController::class, 'updateActivityTrail'])->name('activity-trail.update');
        Route::post('/{cipher}/signatory-trail', [BackofficeVoucherController::class, 'storeSignatoryTrail'])->name('signatory-trail');
        Route::put('/{cipher}/audit-trail', [BackofficeVoucherController::class, 'updateAuditTrail'])->name('audit-trail.update');
    });

});
