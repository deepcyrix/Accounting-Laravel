<?php

use App\Http\Controllers\Deep\Inflows\AckReceiptController;
use App\Http\Controllers\Deep\Inflows\InvoiceController;
use App\Http\Controllers\Deep\Inflows\InvoiceExController;
use App\Http\Controllers\Deep\Inflows\InvoiceIncController;
use App\Http\Controllers\Deep\Inflows\SalesOrderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/inflows', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {
    Route::post('/sales-orders/batch-delete', [SalesOrderController::class, 'batchDelete'])->name('sales-orders.batchDelete');
    Route::delete('/sales-orders/remove-item/{item}', [SalesOrderController::class, 'removeItem'])->name('sales-orders.removeItem');
    Route::post('/sales-orders/{cipher}/submit', [SalesOrderController::class, 'submit'])->name('sales-orders.submit');
    Route::post('/sales-orders/{cipher}/upload', [SalesOrderController::class, 'upload'])->name('sales-orders.upload');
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
    Route::resource('invoices', InvoiceController::class)->only(['index', 'destroy']);
    //AJAX Invoice
    Route::delete('/invoices/vat-exclusive/removeItem/{id}', [InvoiceExController::class, 'removeItem'])->name('invoices.removeItem');
    Route::delete('/invoices/vat-exclusive/removeBreak/{id}', [InvoiceExController::class, 'removeBreak'])->name('invoices.removeBreak');
    Route::delete('/invoices/vat-exclusive/removeDown/{id}', [InvoiceExController::class, 'removeDown'])->name('invoices.removeDown');

    // Route::get('/ack-receipts/fetch', [AckReceiptController::class, 'fetch'])->name('ack-receipts.fetch');
    Route::post('/ack-receipts/batch-delete', [AckReceiptController::class, 'batchDelete'])->name('ack-receipts.batchDelete');
    Route::post('/ack-receipts/{cipher}/submit', [AckReceiptController::class, 'submit'])->name('ack-receipts.submit');
    Route::post('/ack-receipts/{cipher}/upload', [AckReceiptController::class, 'upload'])->name('ack-receipts.upload');
    Route::resource('ack-receipts', AckReceiptController::class);
});
