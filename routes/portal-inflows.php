<?php

use App\Http\Controllers\Core\InvoiceController;
use App\Http\Controllers\Core\OrderController;
use App\Http\Controllers\Portal\Inflows\AcknowledgementReceiptController;
use App\Http\Controllers\Portal\Inflows\SalesInvoiceController;
use App\Http\Controllers\Portal\Inflows\SalesInvoiceExController;
use App\Http\Controllers\Portal\Inflows\SalesInvoiceIncController;
use App\Http\Controllers\Portal\Inflows\ServiceInvoiceController;
use App\Http\Controllers\Portal\Inflows\ServiceInvoiceExController;
use App\Http\Controllers\Portal\Inflows\ServiceInvoiceIncController;
use App\Http\Controllers\Portal\Inflows\ProgressInvoiceController;
use App\Http\Controllers\Portal\Inflows\ProgressInvoiceExController;
use App\Http\Controllers\Portal\Inflows\ProgressInvoiceIncController;
use App\Http\Controllers\Portal\Inflows\OtherInflowController;
use App\Http\Controllers\Portal\Inflows\SalesOrderController;
use App\Http\Controllers\Portal\Inflows\JobOrderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/inflows', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {

    Route::controller(OrderController::class)->prefix('orders')
        ->name('orders.')->group(function () {
        Route::delete('remove-item/{item}', 'removeItem')->name('removeItem');
    });

    Route::controller(SalesOrderController::class)->prefix('sales-orders')
        ->name('sales-orders.')->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('remove-item/{item}', 'removeItem')->name('removeItem');
        Route::post('{cipher}/submit', 'submit')->name('submit');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/fulfill', 'fulfill')->name('fulfill');

        Route::get('archives', 'archives')->name('archives');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
    });
    Route::resource('sales-orders', SalesOrderController::class);

    Route::controller(JobOrderController::class)->prefix('job-orders')
        ->name('job-orders.')->group(function () {
        Route::delete('remove-item/{item}', 'removeItem')->name('removeItem');
        Route::post('{cipher}/submit', 'submit')->name('submit');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/fulfill', 'fulfill')->name('fulfill');

        Route::get('archives', 'archives')->name('archives');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
    });
    Route::resource('job-orders', JobOrderController::class);

    Route::post('/sales-invoices/batch-delete', [SalesInvoiceController::class, 'batchDelete'])->name('sales-invoices.batchDelete');
    // Route::get('/sales-invoices/fetch', [SalesInvoiceController::class, 'fetch'])->name('sales-invoices.fetch');
    Route::get('/sales-invoices/create/vat-exclusive', [SalesInvoiceExController::class, 'create'])->name('sales-invoices.createEx');
    Route::get('/sales-invoices/create/vat-inclusive', [SalesInvoiceIncController::class, 'create'])->name('sales-invoices.createInc');
    Route::post('/sales-invoices/store/vat-exclusive', [SalesInvoiceExController::class, 'store'])->name('sales-invoices.storeEx');
    Route::post('/sales-invoices/store/vat-inclusive', [SalesInvoiceIncController::class, 'store'])->name('sales-invoices.storeInc');
    Route::get('/sales-invoices/{codex}/vat-exclusive', [SalesInvoiceExController::class, 'show'])->name('sales-invoices.showEx');
    Route::get('/sales-invoices/{codex}/vat-inclusive', [SalesInvoiceIncController::class, 'show'])->name('sales-invoices.showInc');
    Route::get('/sales-invoices/vat-exclusive/{codex}/edit', [SalesInvoiceExController::class, 'edit'])->name('sales-invoices.editEx');
    Route::get('/sales-invoices/vat-inclusive/{codex}/edit', [SalesInvoiceIncController::class, 'edit'])->name('sales-invoices.editInc');
    Route::patch('/sales-invoices/vat-exclusive/{codex}/update', [SalesInvoiceExController::class, 'update'])->name('sales-invoices.updateEx');
    Route::patch('/sales-invoices/vat-inclusive/{codex}/update', [SalesInvoiceIncController::class, 'update'])->name('sales-invoices.updateInc');
    Route::post('/sales-invoices/{cipher}/submit', [SalesInvoiceController::class, 'submit'])->name('sales-invoices.submit');
    Route::post('/sales-invoices/{cipher}/upload', [SalesInvoiceController::class, 'upload'])->name('sales-invoices.upload');
    //Archive Invoice
    Route::get('/sales-invoices/archives', [SalesInvoiceController::class, 'archives'])->name('sales-invoices.archives');
    Route::delete('/sales-invoices/force-delete/{id}', [SalesInvoiceController::class, 'forceDelete'])->name('sales-invoices.forceDelete');
    Route::get('/sales-invoices/restore/{id}', [SalesInvoiceController::class, 'restore'])->name('sales-invoices.restore');
    Route::post('/sales-invoices/batch-force-delete', [SalesInvoiceController::class, 'batchForceDelete'])->name('sales-invoices.batchForceDelete');
    Route::post('/sales-invoices/batch-restore', [SalesInvoiceController::class, 'batchRestore'])->name('sales-invoices.batchRestore');

    Route::resource('sales-invoices', SalesInvoiceController::class);
    //AJAX Invoice
    Route::delete('/sales-invoices/vat-exclusive/removeItem/{id}', [InvoiceController::class, 'removeItem'])->name('sales-invoices.removeItem');
    Route::delete('/sales-invoices/vat-exclusive/removeBreak/{id}', [InvoiceController::class, 'removeBreak'])->name('sales-invoices.removeBreak');
    Route::delete('/sales-invoices/vat-exclusive/removeDown/{id}', [InvoiceController::class, 'removeDown'])->name('sales-invoices.removeDown');

    Route::post('/service-invoices/batch-delete', [ServiceInvoiceController::class, 'batchDelete'])->name('service-invoices.batchDelete');
    // Route::get('/service-invoices/fetch', [ServiceInvoiceController::class, 'fetch'])->name('service-invoices.fetch');
    Route::get('/service-invoices/create/vat-exclusive', [ServiceInvoiceExController::class, 'create'])->name('service-invoices.createEx');
    Route::get('/service-invoices/create/vat-inclusive', [ServiceInvoiceIncController::class, 'create'])->name('service-invoices.createInc');
    Route::post('/service-invoices/store/vat-exclusive', [ServiceInvoiceExController::class, 'store'])->name('service-invoices.storeEx');
    Route::post('/service-invoices/store/vat-inclusive', [ServiceInvoiceIncController::class, 'store'])->name('service-invoices.storeInc');
    Route::get('/service-invoices/{codex}/vat-exclusive', [ServiceInvoiceExController::class, 'show'])->name('service-invoices.showEx');
    Route::get('/service-invoices/{codex}/vat-inclusive', [ServiceInvoiceIncController::class, 'show'])->name('service-invoices.showInc');
    Route::get('/service-invoices/vat-exclusive/{codex}/edit', [ServiceInvoiceExController::class, 'edit'])->name('service-invoices.editEx');
    Route::get('/service-invoices/vat-inclusive/{codex}/edit', [ServiceInvoiceIncController::class, 'edit'])->name('service-invoices.editInc');
    Route::patch('/service-invoices/vat-exclusive/{codex}/update', [ServiceInvoiceExController::class, 'update'])->name('service-invoices.updateEx');
    Route::patch('/service-invoices/vat-inclusive/{codex}/update', [ServiceInvoiceIncController::class, 'update'])->name('service-invoices.updateInc');
    Route::post('/service-invoices/{cipher}/submit', [ServiceInvoiceController::class, 'submit'])->name('service-invoices.submit');
    Route::post('/service-invoices/{cipher}/upload', [ServiceInvoiceController::class, 'upload'])->name('service-invoices.upload');
    //Archive Invoice
    Route::get('/service-invoices/archives', [ServiceInvoiceController::class, 'archives'])->name('service-invoices.archives');
    Route::delete('/service-invoices/force-delete/{id}', [ServiceInvoiceController::class, 'forceDelete'])->name('service-invoices.forceDelete');
    Route::get('/service-invoices/restore/{id}', [ServiceInvoiceController::class, 'restore'])->name('service-invoices.restore');
    Route::post('/service-invoices/batch-force-delete', [ServiceInvoiceController::class, 'batchForceDelete'])->name('service-invoices.batchForceDelete');
    Route::post('/service-invoices/batch-restore', [ServiceInvoiceController::class, 'batchRestore'])->name('service-invoices.batchRestore');

    Route::resource('service-invoices', ServiceInvoiceController::class);
    //AJAX Invoice
    Route::delete('/service-invoices/vat-exclusive/removeItem/{id}', [InvoiceController::class, 'removeItem'])->name('service-invoices.removeItem');
    Route::delete('/service-invoices/vat-exclusive/removeBreak/{id}', [InvoiceController::class, 'removeBreak'])->name('service-invoices.removeBreak');
    Route::delete('/service-invoices/vat-exclusive/removeDown/{id}', [InvoiceController::class, 'removeDown'])->name('service-invoices.removeDown');

    Route::post('/progress-billing-invoices/batch-delete', [ProgressInvoiceController::class, 'batchDelete'])->name('progress-billing-invoices.batchDelete');
    // Route::get('/progress-billing-invoices/fetch', [ProgressInvoiceController::class, 'fetch'])->name('progress-billing-invoices.fetch');
    Route::get('/progress-billing-invoices/create/vat-exclusive', [ProgressInvoiceExController::class, 'create'])->name('progress-billing-invoices.createEx');
    Route::get('/progress-billing-invoices/create/vat-inclusive', [ProgressInvoiceIncController::class, 'create'])->name('progress-billing-invoices.createInc');
    Route::post('/progress-billing-invoices/store/vat-exclusive', [ProgressInvoiceExController::class, 'store'])->name('progress-billing-invoices.storeEx');
    Route::post('/progress-billing-invoices/store/vat-inclusive', [ProgressInvoiceIncController::class, 'store'])->name('progress-billing-invoices.storeInc');
    Route::get('/progress-billing-invoices/{codex}/vat-exclusive', [ProgressInvoiceExController::class, 'show'])->name('progress-billing-invoices.showEx');
    Route::get('/progress-billing-invoices/{codex}/vat-inclusive', [ProgressInvoiceIncController::class, 'show'])->name('progress-billing-invoices.showInc');
    Route::get('/progress-billing-invoices/vat-exclusive/{codex}/edit', [ProgressInvoiceExController::class, 'edit'])->name('progress-billing-invoices.editEx');
    Route::get('/progress-billing-invoices/vat-inclusive/{codex}/edit', [ProgressInvoiceIncController::class, 'edit'])->name('progress-billing-invoices.editInc');
    Route::patch('/progress-billing-invoices/vat-exclusive/{codex}/update', [ProgressInvoiceExController::class, 'update'])->name('progress-billing-invoices.updateEx');
    Route::patch('/progress-billing-invoices/vat-inclusive/{codex}/update', [ProgressInvoiceIncController::class, 'update'])->name('progress-billing-invoices.updateInc');
    Route::post('/progress-billing-invoices/{cipher}/submit', [ProgressInvoiceController::class, 'submit'])->name('progress-billing-invoices.submit');
    Route::post('/progress-billing-invoices/{cipher}/upload', [ProgressInvoiceController::class, 'upload'])->name('progress-billing-invoices.upload');
    //Archive Invoice
    Route::get('/progress-billing-invoices/archives', [ProgressInvoiceController::class, 'archives'])->name('progress-billing-invoices.archives');
    Route::delete('/progress-billing-invoices/force-delete/{id}', [ProgressInvoiceController::class, 'forceDelete'])->name('progress-billing-invoices.forceDelete');
    Route::get('/progress-billing-invoices/restore/{id}', [ProgressInvoiceController::class, 'restore'])->name('progress-billing-invoices.restore');
    Route::post('/progress-billing-invoices/batch-force-delete', [ProgressInvoiceController::class, 'batchForceDelete'])->name('progress-billing-invoices.batchForceDelete');
    Route::post('/progress-billing-invoices/batch-restore', [ProgressInvoiceController::class, 'batchRestore'])->name('progress-billing-invoices.batchRestore');

    Route::resource('progress-billing-invoices', ProgressInvoiceController::class)->only(['index', 'destroy']);
    //AJAX Invoice
    Route::delete('/progress-billing-invoices/vat-exclusive/removeItem/{id}', [InvoiceController::class, 'removeItem'])->name('progress-billing-invoices.removeItem');
    Route::delete('/progress-billing-invoices/vat-exclusive/removeBreak/{id}', [InvoiceController::class, 'removeBreak'])->name('progress-billing-invoices.removeBreak');
    Route::delete('/progress-billing-invoices/vat-exclusive/removeDown/{id}', [InvoiceController::class, 'removeDown'])->name('progress-billing-invoices.removeDown');

    // Route::get('/acknowledgement-receipts/fetch', [AckReceiptController::class, 'fetch'])->name('acknowledgement-receipts.fetch');
    Route::post('/acknowledgement-receipts/batch-delete', [AcknowledgementReceiptController::class, 'batchDelete'])->name('acknowledgement-receipts.batchDelete');
    Route::post('/acknowledgement-receipts/{cipher}/submit', [AcknowledgementReceiptController::class, 'submit'])->name('acknowledgement-receipts.submit');
    Route::post('/acknowledgement-receipts/{cipher}/upload', [AcknowledgementReceiptController::class, 'upload'])->name('acknowledgement-receipts.upload');
    //Archive Receipt
    Route::get('/acknowledgement-receipts/archives', [AcknowledgementReceiptController::class, 'archives'])->name('acknowledgement-receipts.archives');
    Route::delete('/acknowledgement-receipts/force-delete/{id}', [AcknowledgementReceiptController::class, 'forceDelete'])->name('acknowledgement-receipts.forceDelete');
    Route::get('/acknowledgement-receipts/restore/{id}', [AcknowledgementReceiptController::class, 'restore'])->name('acknowledgement-receipts.restore');
    Route::post('/acknowledgement-receipts/batch-force-delete', [AcknowledgementReceiptController::class, 'batchForceDelete'])->name('acknowledgement-receipts.batchForceDelete');
    Route::post('/acknowledgement-receipts/batch-restore', [AcknowledgementReceiptController::class, 'batchRestore'])->name('acknowledgement-receipts.batchRestore');

    Route::resource('acknowledgement-receipts', AcknowledgementReceiptController::class);

    Route::resource('other-inflows', OtherInflowController::class);
    Route::post('/other-inflows/batch-delete', [OtherInflowController::class, 'batchDelete'])->name('other-inflows.batchDelete');
    Route::post('/other-inflows/{cipher}/upload', [OtherInflowController::class, 'upload'])->name('other-inflows.upload');
    Route::post('/other-inflows/{cipher}/submit', [OtherInflowController::class, 'submit'])->name('other-inflows.submit');
    
    //Archive Other Inflow
    Route::get('/other-inflows/records/archives', [OtherInflowController::class, 'archives'])->name('other-inflows.archives');
    Route::delete('/other-inflows/force-delete/{id}', [OtherInflowController::class, 'forceDelete'])->name('other-inflows.forceDelete');
    Route::get('/other-inflows/restore/{id}', [OtherInflowController::class, 'restore'])->name('other-inflows.restore');
    Route::post('/other-inflows/batch-force-delete', [OtherInflowController::class, 'batchForceDelete'])->name('other-inflows.batchForceDelete');
    Route::post('/other-inflows/batch-restore', [OtherInflowController::class, 'batchRestore'])->name('other-inflows.batchRestore');
});
