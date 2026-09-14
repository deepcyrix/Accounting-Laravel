<?php

use App\Http\Controllers\Inflows\AcknowledgementReceiptController;
use App\Http\Controllers\Inflows\ArcController;
use App\Http\Controllers\Inflows\BaseInvoiceController;
use App\Http\Controllers\Inflows\BaseOrderController;
use App\Http\Controllers\Inflows\CollectionHistoryController;
use App\Http\Controllers\Inflows\DebitNoteController;
use App\Http\Controllers\Inflows\JobOrderController;
use App\Http\Controllers\Inflows\OtherInflowController;
use App\Http\Controllers\Inflows\OverpaymentController;
use App\Http\Controllers\Inflows\ProgressInvoiceController;
use App\Http\Controllers\Inflows\SalesInvoiceController;
use App\Http\Controllers\Inflows\SalesOrderController;
use App\Http\Controllers\Inflows\ServiceInvoiceController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/inflows',
    'middleware' => ['web', 'type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::controller(BaseOrderController::class)
        ->prefix('orders')
        ->name('orders.')
        ->group(function () {
            Route::delete('remove-item/{item}', 'removeItem')->name('removeItem');
        });

    Route::post('overpayments/store/{id?}', [OverpaymentController::class, 'store'])->name('overpayments.store');
    Route::post('arcs/store/{id?}', [ArcController::class, 'store'])->name('arcs.store');

    Route::controller(SalesOrderController::class)
        ->prefix('sales-orders')
        ->name('sales-orders.')
        ->middleware('guide:inflows/sales-orders')
        ->group(function () {
            // Process
            Route::post('{cipher}/submit', 'submit')->name('submit');
            Route::post('{cipher}/upload', 'upload')->name('upload');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('{cipher}/fulfill', 'fulfill')->name('fulfill');

            // Delete & Restore
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');
            Route::post('/import', 'import')->name('import');

            // Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('sales-orders', SalesOrderController::class)->middleware('guide:inflows/sales-orders');

    Route::controller(JobOrderController::class)
        ->prefix('job-orders')
        ->name('job-orders.')
        ->middleware('guide:inflows/job-orders')
        ->group(function () {
            // Process
            Route::post('{cipher}/submit', 'submit')->name('submit');
            Route::post('{cipher}/upload', 'upload')->name('upload');
            Route::post('{cipher}/approve', 'approve')->name('approve');
            Route::post('{cipher}/fulfill', 'fulfill')->name('fulfill');

            // Delete & Restore
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('job-orders', JobOrderController::class)->middleware('guide:inflows/job-orders');

    Route::resource('collection-histories', CollectionHistoryController::class)->only(['store', 'destroy']);

    Route::controller(SalesInvoiceController::class)
        ->prefix('sales-invoices')
        ->name('sales-invoices.')
        ->middleware('guide:inflows/sales-invoices')
        ->group(function () {

            // Delete & Restore
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');

            //Approve
            Route::post('/save-for-approval/{invoice}', 'forApproval')->name('for-approval');
            Route::post('/approve/{invoice}', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');

            //Process
            Route::post('/{cipher}/submit', [SalesInvoiceController::class, 'submit'])->name('submit');
            Route::post('/{cipher}/upload', [SalesInvoiceController::class, 'upload'])->name('upload');
            Route::post('/{cipher}/uploadCert', [SalesInvoiceController::class, 'uploadCert'])->name('uploadCert');

            //on sales_invoice implemented yet for checking
            Route::get('/{code}/edit', 'edit')->name('edit')->middleware('check.status');

            /**
             * Email preview templates iframe
             */
            Route::get('/invoice-initial/{cipher?}', 'invoiceInitial')->name('invoice-initial');
            Route::get('/invoice-reminder/{cipher?}', 'invoiceReminder')->name('invoice-reminder');
            Route::get('/invoice-taxcert/{cipher?}', 'invoiceTaxcert')->name('invoice-taxcert');
            /**
             * Email Trigger
             */
            Route::post('/invoice-sent-to-client/{cipher}', 'invoiceEmail')->name('invoice-email');
            Route::get('/document/{id}', 'document')
                ->withoutMiddleware(['web', 'type:deepend,clientend,backoffice', 'auth', 'verified'])
                ->name('document');

            /**
             * Fetch Data
             */
            Route::get('/{cipher}/due_date', 'fetchDueDate')->name('fetch-due-date');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('sales-invoices', SalesInvoiceController::class)
        ->middleware('guide:inflows/sales-invoices')
        ->except('edit');

    Route::controller(ServiceInvoiceController::class)
        ->prefix('service-billings')
        ->name('service-invoices.')
        ->middleware('guide:inflows/service-invoices')
        ->group(function () {
            // CRUD
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{invoice}/show', 'show')->name('show');
            Route::get('/{invoice}/edit', 'edit')->name('edit');
            Route::patch('/{invoice}', 'update')->name('update');


            // Delete & Restore
            Route::delete('/{invoice}', 'destroy')->name('destroy');
            Route::get('/service-billing-archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');

            //Approve
            Route::post('/save-for-approval/{invoice}', 'forApproval')->name('for-approval');
            Route::post('/approve/{invoice}', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');

            //Process
            Route::post('/{cipher}/submit', 'submit')->name('submit');
            Route::post('/{cipher}/upload', 'upload')->name('upload');
            Route::post('/{cipher}/uploadCert', 'uploadCert')->name('uploadCert');


            Route::get('/{code}/edit', 'edit')->name('edit')->middleware('check.status');

            /**
             * Email preview templates iframe
             */
            Route::get('/invoice-initial/{cipher?}', 'invoiceInitial')->name('invoice-initial');
            Route::get('/invoice-reminder/{cipher?}', 'invoiceReminder')->name('invoice-reminder');
            Route::get('/invoice-taxcert/{cipher?}', 'invoiceTaxcert')->name('invoice-taxcert');
            /**
             * Email Trigger
             */
            Route::post('/invoice-sent-to-client/{cipher}', 'invoiceEmail')->name('invoice-email');
            Route::get('/document/{id}', 'document')
                ->withoutMiddleware(['web', 'type:deepend,clientend,backoffice', 'auth', 'verified'])
                ->name('document');

            /**
             * Fetch Data
             */
            Route::get('/{cipher}/due_date', 'fetchDueDate')->name('fetch-due-date');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    // Route::resource('service-billings', ServiceInvoiceController::class)
    //     ->middleware('guide:inflows/service-invoices')
    //     ->except('edit');

    Route::controller(ProgressInvoiceController::class)
        ->prefix('progress-billing-invoices')
        ->name('progress-billing-invoices.')
        ->middleware('guide:inflows/progress-billing-invoices')
        ->group(function () {

            // Delete and Restore
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');

            //Approve
            Route::post('/save-for-approval/{invoice}', 'forApproval')->name('for-approval');
            Route::post('/approve/{invoice}', 'approve')->name('approve');
            Route::post('batch-approve', 'batchApprove')->name('batchApprove');

            //Process
            Route::post('/{cipher}/submit', 'submit')->name('submit');
            Route::post('/{cipher}/upload', 'upload')->name('upload');
            Route::post('/{cipher}/uploadCert', 'uploadCert')->name('uploadCert');

            Route::get('/{code}/edit', 'edit')->name('edit')->middleware('check.status');

            /**
             * Email preview templates iframe
             */
            Route::get('/invoice-initial/{cipher?}', 'invoiceInitial')->name('invoice-initial');
            Route::get('/invoice-reminder/{cipher?}', 'invoiceReminder')->name('invoice-reminder');
            Route::get('/invoice-taxcert/{cipher?}', 'invoiceTaxcert')->name('invoice-taxcert');
            /**
             * Email Trigger
             */
            Route::post('/invoice-sent-to-client/{cipher}', 'invoiceEmail')->name('invoice-email');
            Route::get('/document/{id}', 'document')
                ->withoutMiddleware(['web', 'type:deepend,clientend,backoffice', 'auth', 'verified'])
                ->name('document');

            /**
             * Fetch Data
             */
            Route::get('/{cipher}/due_date', 'fetchDueDate')->name('fetch-due-date');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('progress-billing-invoices', ProgressInvoiceController::class)
        ->middleware('guide:inflows/progress-billing-invoices')
        ->except('edit');

    Route::controller(AcknowledgementReceiptController::class)
        ->prefix('acknowledgement-receipts')
        ->name('acknowledgement-receipts.')
        ->middleware('guide:inflows/acknowledgement-receipts')
        ->group(function () {
            // Delete & Restore
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');

            // Approve
            Route::post('/received/{cipher}', 'received')->name('received');

            //Process
            Route::post('/{cipher}/submit', 'submit')->name('submit');
            Route::post('/{cipher}/upload', 'upload')->name('upload');
            Route::get('/{cipher}/edit', 'edit')->name('edit');

            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
    Route::resource('acknowledgement-receipts', AcknowledgementReceiptController::class)
        ->middleware('guide:inflows/acknowledgement-receipts')
        ->except('edit');

    Route::controller(OtherInflowController::class)
        ->prefix('other-inflows')
        ->name('other-inflows.')
        ->middleware('guide:inflows/other-inflows')
        ->group(function () {

            // View Route
            Route::get('/create/{type}', 'create')
                ->where('type', 'onetime|daily|weekly|monthly|quarterly|yearly')
                ->name('create');
            Route::get('/{cipher}/{type}', 'edit')
                ->where('type', 'onetime|daily|weekly|monthly|quarterly|yearly')
                ->name('edit');

            Route::get('/{cipher}/period', 'showPeriod')
                ->name('showPeriod');

            // Delete and Restore
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
            Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            //Export
            Route::post('export', 'export')->name('export');
            Route::post('export-zip', 'exportZip')->name('exportZip');
            Route::post('export-bank-recons', 'exportBankRecon')->name('exportBankRecon');


            // PDF routes with throttling
            Route::get('{cipher}/view-pdf', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/download-pdf', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('{cipher}/print-pdf', 'printPdf')->name('printPdf')->middleware('throttle.pdf');

            //Process
            Route::post('/{cipher}/submit', 'submit')->name('submit');
            Route::post('/{cipher}/upload', 'upload')->name('upload');
        });
    Route::resource('other-inflows', OtherInflowController::class)
        ->middleware('guide:inflows/other-inflows')
        ->except(['edit', 'create']);

    Route::controller(DebitNoteController::class)
        ->prefix('debit-notes')
        ->name('debit-notes.')
        ->middleware('guide:inflows/debit-notes')
        ->group(function(){
            // Create & Edit
            Route::get('/create/{invoice}', 'create')->name('create');
            Route::post('/store/{invoice}', 'store')->name('store');
            Route::get('/{invoice}/{debit_note}', 'show')->name('show');
            Route::get('/edit/{invoice}/{debit_note}', 'edit')->name('edit');
            Route::patch('/update/{invoice}/{debit_note}', 'update')->name('update');

            //Delete
            Route::delete('/destroy/{invoice}/{debit_note}', 'destroy')->name('destroy');

            //Approve
            Route::post('/save-for-approval/{invoice}/{debit_note}', 'forApproval')->name('for-approval');
            Route::post('/approve/{invoice}/{debit_note}', 'approve')->name('approve');

            // PDF routes with throttling
            Route::get('/pdf/view-pdf/{cipher}', 'viewPdf')->name('viewPdf')->middleware('throttle.pdf');
            Route::get('/pdf/download-pdf/{cipher}', 'downloadPdf')->name('downloadPdf')->middleware('throttle.pdf');
            Route::get('/pdf/print-pdf/{cipher}', 'printPdf')->name('printPdf')->middleware('throttle.pdf');
        });
});
