<?php

use App\Http\Controllers\Core\InvoiceController;
use App\Http\Controllers\Core\OrderController;
use App\Http\Controllers\Deep\Inflows\AcknowledgementReceiptController;
use App\Http\Controllers\Deep\Inflows\CollectionHistoryController;
use App\Http\Controllers\Deep\Inflows\SalesInvoiceController;
use App\Http\Controllers\Deep\Inflows\SalesInvoiceExController;
use App\Http\Controllers\Deep\Inflows\SalesInvoiceIncController;
use App\Http\Controllers\Deep\Inflows\ServiceInvoiceController;
use App\Http\Controllers\Deep\Inflows\ServiceInvoiceExController;
use App\Http\Controllers\Deep\Inflows\ServiceInvoiceIncController;
use App\Http\Controllers\Deep\Inflows\ProgressInvoiceController;
use App\Http\Controllers\Deep\Inflows\ProgressInvoiceExController;
use App\Http\Controllers\Deep\Inflows\ProgressInvoiceIncController;
use App\Http\Controllers\Deep\Inflows\OtherInflowController;
use App\Http\Controllers\Deep\Inflows\SalesOrderController;
use App\Http\Controllers\Deep\Inflows\JobOrderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'deep/inflows', 'middleware'=> ['type:deepend',
'auth', 'verified', 'caffeinated', ], 'as'=>'deep.'], function () {

    Route::controller(OrderController::class)->prefix('orders')
        ->name('orders.')->group(function () {
        Route::delete('remove-item/{item}', 'removeItem')->name('removeItem');
    });

    Route::controller(SalesOrderController::class)->prefix('sales-orders')
        ->name('sales-orders.')->group(function () {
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
    Route::resource('sales-orders', SalesOrderController::class);

    Route::controller(JobOrderController::class)->prefix('job-orders')
        ->name('job-orders.')->group(function () {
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

    // Route::controller(CollectionHistoryController::class)->prefix('collection-histories')
    //     ->name('collection-histories.')->group(function () {
    //     Route::delete('remove-item/{item}', 'removeItem')->name('removeItem');
    // });

    Route::resource('collection-histories', CollectionHistoryController::class);

    Route::controller(SalesInvoiceController::class)->prefix('sales-invoices')
        ->name('sales-invoices.')->group(function () {
        Route::get('archives', 'archives')->name('archives');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');

        //Process
        Route::post('/{cipher}/submit', [SalesInvoiceController::class, 'submit'])->name('submit');
        Route::post('/{cipher}/upload', [SalesInvoiceController::class, 'upload'])->name('upload');
        Route::post('/{cipher}/uploadCert', [SalesInvoiceController::class, 'uploadCert'])->name('uploadCert');

        //AJAX Invoice
        Route::delete('/vat-exclusive/removeItem/{id}', [InvoiceController::class, 'removeItem'])->name('removeItem');
        Route::delete('/vat-exclusive/removeBreak/{id}', [InvoiceController::class, 'removeBreak'])->name('removeBreak');
        Route::delete('/vat-exclusive/removeDown/{id}', [InvoiceController::class, 'removeDown'])->name('removeDown');
        
        //on sales_invoice implemented yet for checking
        Route::get('/{code}/edit','edit')->name('edit')->middleware('check.status');
    });
    Route::resource('sales-invoices', SalesInvoiceController::class)->except('edit');

    Route::controller(ServiceInvoiceController::class)->prefix('service-invoices')
        ->name('service-invoices.')->group(function () {
        Route::get('archives', 'archives')->name('archives');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');

        //Process
        Route::post('/{cipher}/submit', 'submit')->name('submit');
        Route::post('/{cipher}/upload', 'upload')->name('upload');
        Route::post('/{cipher}/uploadCert','uploadCert')->name('uploadCert');

        //AJAX Invoice
        Route::delete('/vat-exclusive/removeItem/{id}', [InvoiceController::class, 'removeItem'])->name('removeItem');
        Route::delete('/vat-exclusive/removeBreak/{id}', [InvoiceController::class, 'removeBreak'])->name('removeBreak');
        Route::delete('/vat-exclusive/removeDown/{id}', [InvoiceController::class, 'removeDown'])->name('removeDown');
    });
    Route::resource('service-invoices', ServiceInvoiceController::class);

    Route::controller(ProgressInvoiceController::class)->prefix('progress-billing-invoices')
        ->name('progress-billing-invoices.')->group(function () {
        Route::get('archives', 'archives')->name('archives');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');

        //Process
        Route::post('/{cipher}/submit', 'submit')->name('submit');
        Route::post('/{cipher}/upload', 'upload')->name('upload');
        Route::post('/{cipher}/uploadCert','uploadCert')->name('uploadCert');

        //AJAX Invoice
        Route::delete('/vat-exclusive/removeItem/{id}', [InvoiceController::class, 'removeItem'])->name('removeItem');
        Route::delete('/vat-exclusive/removeBreak/{id}', [InvoiceController::class, 'removeBreak'])->name('removeBreak');
        Route::delete('/vat-exclusive/removeDown/{id}', [InvoiceController::class, 'removeDown'])->name('removeDown');
    });
    Route::resource('progress-billing-invoices', ProgressInvoiceController::class);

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
