<?php

use App\Http\Controllers\Portal\Inflows\AcknowledgementReceiptController;
use App\Http\Controllers\Portal\Inflows\InvoiceController;
use App\Http\Controllers\Portal\Inflows\InvoiceExController;
use App\Http\Controllers\Portal\Inflows\InvoiceIncController;
use App\Http\Controllers\Portal\Inflows\OtherInflowController;
use App\Http\Controllers\Portal\Inflows\SalesOrderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal/inflows', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::post('/sales-orders/batch-delete', [SalesOrderController::class, 'batchDelete'])->name('sales-orders.batchDelete');
    Route::delete('/sales-orders/remove-item/{item}', [SalesOrderController::class, 'removeItem'])->name('sales-orders.removeItem');
    Route::post('/sales-orders/{cipher}/submit', [SalesOrderController::class, 'submit'])->name('sales-orders.submit');
    Route::post('/sales-orders/{cipher}/upload', [SalesOrderController::class, 'upload'])->name('sales-orders.upload');
    Route::get('/sales-orders/archives', [SalesOrderController::class, 'archives'])->name('sales-orders.archives');
    Route::delete('/sales-orders/force-delete/{id}', [SalesOrderController::class, 'forceDelete'])->name('sales-orders.forceDelete');
    Route::get('/sales-orders/restore/{id}', [SalesOrderController::class, 'restore'])->name('sales-orders.restore');
    Route::post('/sales-orders/batch-force-delete', [SalesOrderController::class, 'batchForceDelete'])->name('sales-orders.batchForceDelete');
    Route::post('/sales-orders/batch-restore', [SalesOrderController::class, 'batchRestore'])->name('sales-orders.batchRestore');
    Route::resource('sales-orders', SalesOrderController::class);

    Route::post('/invoices/batch-delete', [InvoiceController::class, 'batchDelete'])->name('invoices.batchDelete');
    // Route::get('/invoices/fetch', [InvoiceController::class, 'fetch'])->name('invoices.fetch');
    Route::get('/invoices/create/vat-exclusive', [InvoiceExController::class, 'create'])->name('invoices.createEx');
    Route::get('/invoices/create/vat-inclusive', [InvoiceIncController::class, 'create'])->name('invoices.createInc');
    Route::post('/invoices/store/vat-exclusive', [InvoiceExController::class, 'store'])->name('invoices.storeEx');
    Route::post('/invoices/store/vat-inclusive', [InvoiceIncController::class, 'store'])->name('invoices.storeInc');
    Route::get('/invoices/{codex}/vat-exclusive', [InvoiceExController::class, 'show'])->name('invoices.showEx');
    Route::get('/invoices/{codex}/vat-inclusive', [InvoiceIncController::class, 'show'])->name('invoices.showInc');
    Route::get('/invoices/vat-exclusive/{codex}/edit', [InvoiceExController::class, 'edit'])->name('invoices.editEx');
    Route::get('/invoices/vat-inclusive/{codex}/edit', [InvoiceIncController::class, 'edit'])->name('invoices.editInc');
    Route::patch('/invoices/vat-exclusive/{codex}/update', [InvoiceExController::class, 'update'])->name('invoices.updateEx');
    Route::patch('/invoices/vat-inclusive/{codex}/update', [InvoiceIncController::class, 'update'])->name('invoices.updateInc');
    Route::post('/invoices/{cipher}/submit', [InvoiceController::class, 'submit'])->name('invoices.submit');
    Route::post('/invoices/{cipher}/upload', [InvoiceController::class, 'upload'])->name('invoices.upload');
    //Archive Invoice
    Route::get('/invoices/archives', [InvoiceController::class, 'archives'])->name('invoices.archives');
    Route::delete('/invoices/force-delete/{id}', [InvoiceController::class, 'forceDelete'])->name('invoices.forceDelete');
    Route::get('/invoices/restore/{id}', [InvoiceController::class, 'restore'])->name('invoices.restore');
    Route::post('/invoices/batch-force-delete', [InvoiceController::class, 'batchForceDelete'])->name('invoices.batchForceDelete');
    Route::post('/invoices/batch-restore', [InvoiceController::class, 'batchRestore'])->name('invoices.batchRestore');

    Route::resource('invoices', InvoiceController::class)->only(['index', 'destroy']);
    //AJAX Invoice
    Route::delete('/invoices/vat-exclusive/removeItem/{id}', [InvoiceExController::class, 'removeItem'])->name('invoices.removeItem');
    Route::delete('/invoices/vat-exclusive/removeBreak/{id}', [InvoiceExController::class, 'removeBreak'])->name('invoices.removeBreak');
    Route::delete('/invoices/vat-exclusive/removeDown/{id}', [InvoiceExController::class, 'removeDown'])->name('invoices.removeDown');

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
