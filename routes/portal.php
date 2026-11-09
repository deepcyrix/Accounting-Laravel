<?php

use App\Http\Controllers\Backoffice\Inflows\SalesInvoiceController as BackofficeSalesInvoiceController;
use App\Http\Controllers\Backoffice\Outflows\PaymentRequestController as BackofficePaymentRequestController;
use App\Http\Controllers\Core\AddressController;
use App\Http\Controllers\Core\AssigneeController;
use App\Http\Controllers\Core\CategoryController;
use App\Http\Controllers\Core\ChartAccountController;
use App\Http\Controllers\Core\CustomerController;
use App\Http\Controllers\Core\CustomerFileController;
use App\Http\Controllers\Core\JournalEntryController;
use App\Http\Controllers\Core\ManualJournalEntryController;
use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Core\ProjectController;
use App\Http\Controllers\Core\ReviewController;
use App\Http\Controllers\Core\Settings\DefaultAssigneeController;
use App\Http\Controllers\Core\Settings\PdfDocumentSettingController;
use App\Http\Controllers\Core\VendorController;
use App\Http\Controllers\Core\VendorFileController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\Organization\ApproverController;
use App\Http\Controllers\Portal\Organization\BankSettingsController;
use App\Http\Controllers\Portal\Organization\ChartAccountConfiguationController;
use App\Http\Controllers\Portal\Organization\ContractFileController;
use App\Http\Controllers\Portal\Organization\ContractTermController;
use App\Http\Controllers\Portal\Organization\ConversionRateController;
use App\Http\Controllers\Portal\Organization\DisbursementSettingsController;
use App\Http\Controllers\Portal\Organization\InvitationController;
use App\Http\Controllers\Portal\Organization\PaymentTermController;
use App\Http\Controllers\Portal\Organization\ProductItemController;
use App\Http\Controllers\Portal\Organization\ProfileController;
use App\Http\Controllers\Portal\Organization\ServiceBreakdownController;
use App\Http\Controllers\Portal\Organization\ServiceItemController;
use App\Http\Controllers\Portal\Organization\SettingsController;
use App\Http\Controllers\Portal\OrganizationController;
use App\Http\Controllers\Portal\OrganizationLogController;
use App\Http\Controllers\Portal\OrganizationRoleController;
use App\Http\Controllers\Portal\OrganizationUserController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal',
    'middleware' => ['type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::group([
        'prefix' => 'backoffice/sales-invoices',
        'as' => 'backoffice.sales-invoices.',
        'middleware' => 'type:backoffice',
    ], function () {
        Route::get('/', [BackofficeSalesInvoiceController::class, 'index'])->name('index');

        Route::get('/{cipher}/edit', [BackofficeSalesInvoiceController::class, 'edit'])->name('alter');

        Route::patch('/{sales_invoice}', [BackofficeSalesInvoiceController::class, 'update'])->name('update');

        Route::post('/{cipher}/set-status', [BackofficeSalesInvoiceController::class, 'setStatus'])->name('set-status');

        Route::post('/{cipher}/review-trail', [BackofficeSalesInvoiceController::class, 'storeReviewTrail'])->name('review-trail');

        Route::post('/{cipher}/review-history', [BackofficeSalesInvoiceController::class, 'storeReviewHistory'])->name('review-history');

        Route::put('/{cipher}/activity-trail', [BackofficeSalesInvoiceController::class, 'updateActivityTrail'])->name('activity-trail.update');

        Route::post('/{cipher}/signatory-trail', [BackofficeSalesInvoiceController::class, 'storeSignatoryTrail'])->name('signatory-trail');
    });

    Route::group([
        'prefix' => 'backoffice/payment-requests',
        'as' => 'backoffice.payment-requests.',
        'middleware' => 'type:backoffice',
    ], function () {
        Route::get('/', [BackofficePaymentRequestController::class, 'index'])->name('index');

        Route::get('/{cipher}/edit', [BackofficePaymentRequestController::class, 'edit'])->name('alter');

        Route::patch('/{payment_request}', [BackofficePaymentRequestController::class, 'update'])->name('update');

        Route::post('/{cipher}/set-status', [BackofficePaymentRequestController::class, 'setStatus'])->name('set-status');

        Route::post('/{cipher}/review-trail', [BackofficePaymentRequestController::class, 'storeReviewTrail'])->name('review-trail');

        Route::post('/{cipher}/review-history', [BackofficePaymentRequestController::class, 'storeReviewHistory'])->name('review-history');

        Route::put('/{cipher}/activity-trail', [BackofficePaymentRequestController::class, 'updateActivityTrail'])->name('activity-trail.update');

        Route::post('/{cipher}/signatory-trail', [BackofficePaymentRequestController::class, 'storeSignatoryTrail'])->name('signatory-trail');
    });

    Route::post('/upload-logo', [ProfileController::class, 'uploadLogo'])->name('uploadLogo');
    Route::post('/upload-icon', [ProfileController::class, 'uploadIcon'])->name('uploadIcon');

    Route::group(['prefix' => 'organization', 'as' => 'organization.'], function () {

        Route::controller(OrganizationController::class)
            ->group(function () {
                Route::get('/', 'index')
                    ->middleware('guide:manage-org/billing-invoice')
                    ->name('index');
                Route::put('{organization}', 'update')->name('update');

                Route::get('/company/{cipher}/activate', 'activate')->name('activate');
                Route::get('/manage-organizations', 'manageOrganizations')->name('manage-organizations');
                Route::get('/details/{cipher}', 'show')
                    // ->middleware('comingsoon')
                    ->name('show');
            });

        Route::controller(OrganizationLogController::class)
            ->prefix('logs')
            ->group(function () {
                Route::get('activity-log', 'index')->name('activity-logs');
                Route::get('approved-entries', 'approvedEntries')->name('approved-entries');
                Route::get('reviewed-entries', 'reviewedEntries')->name('reviewed-entries');
                Route::post('approved-entries/export', 'exportApprovedEntries')->name('approved-entries.export');
                Route::post('reviewed-entries/export', 'exportReviewedEntries')->name('reviewed-entries.export');
            });
        Route::resource('document-settings', SettingsController::class)->middleware('guide:manage-org/signatories-settings');

        Route::controller(PdfDocumentSettingController::class)
            ->prefix('pdf-document-settings')
            ->name('pdf-document-settings.')
            ->middleware('guide:manage-org/pdf-settings')
            ->group(function(){
                // View
                Route::get('/', 'index')->name('index');

                // Process
                Route::post('saved', 'saved')->name('saved');
            });

        Route::controller(DefaultAssigneeController::class)
            ->prefix('assignee-settings')
            ->name('assignee-settings.')
            ->middleware('guide:manage-org/reviewapprovalsettings')
            ->group(function () {
                Route::post('saved', 'saved')->name('saved');
            });

        Route::resource('assignee-settings', DefaultAssigneeController::class)
            ->middleware('guide:manage-org/reviewapprovalsettings')
            ->only(['index', 'store', 'update', 'destroy']);

        Route::patch('bank-settings/update', [BankSettingsController::class, 'update'])->name('bank-settings.update');
        Route::resource('bank-settings', BankSettingsController::class)
            // ->middleware('guide:manage-org/currency-settings') // Blank
            ->only(['index']);

        Route::patch('disbursement-settings/update', [DisbursementSettingsController::class, 'update'])->name('disbursement-settings.update');
        Route::resource('disbursement-settings', DisbursementSettingsController::class)->only(['index']);

        Route::controller(PaymentTermController::class)
            ->prefix('payment-terms')
            ->name('payment-terms.')
            ->group(function () {
                Route::post('batch-delete', 'batchDelete')->name('batchDelete');
                Route::post('assignTerm', 'assignTerm')->name('assignTerm');
                Route::get('edit-assign-term/{payment_term}', 'editAssignTerm')->name('editAssignTerm');
            });
        Route::resource('payment-terms', PaymentTermController::class)->except(['create']);

        /*
         * Organization User Management
         */
        Route::controller(InvitationController::class)
            ->prefix('invitations')
            ->name('invitations.')
            ->group(function () {
                Route::post('batch-delete', 'batchDelete')->name('batchDelete');
                Route::post('resend/{id}', 'rsend')->name('rsend');
                Route::post('process', 'process')->name('process');
                Route::post('batch-resend', 'bulkResend')->name('batchResend');
            });
        Route::resource('invitations', InvitationController::class)->only(['index', 'destroy']);

        Route::post('roles/batch-delete', [OrganizationRoleController::class, 'batchDelete'])->name('roles.batchDelete');
        Route::resource('/roles', OrganizationRoleController::class);

        Route::controller(OrganizationUserController::class)
            ->prefix('users')
            ->name('users.')
            ->middleware('guide:manage-org/users')
            ->group(function () {
                Route::post('/invitation', 'process')->name('process');
                Route::get('{user}/edit', 'edit')->name('edit');
                Route::patch('{user}', 'update')->name('update');
                Route::post('{user}/activate', 'activate')->name('activate');
                Route::post('{user}/deactivate', 'deactivate')->name('deactivate');
                Route::post('{user}/{organization}/remove-in-organization', 'removeOrganization')->name('remove.organization');

                Route::post('add', 'add')->name('add');
                Route::get('accept/{organization}/{roles}/{details}', 'accept')->name('accept');

                Route::post('{user}/send-reset/password', 'sendReset')->name('send-reset');
            });

        Route::get('/users', [OrganizationUserController::class, 'index'])
            ->middleware('guide:manage-org/users')
            ->name('users');

        /*
         * Chart of Account Configurations (account groups).
         *   GET   modify             -> one screen for create / rename / move / archive
         *   POST  move               -> batch reparent
         *   GET   index / archives   -> listings
         *   POST  store              -> create (JSON-aware)
         *   PATCH update/{id}        -> rename / describe (JSON-aware)
         *   DELETE destroy/{id}      -> archive (JSON-aware)
         *   GET   restore/{id}       -> restore
         *   POST  batch-restore      -> restore multiple archived groups
         */
        Route::controller(ChartAccountConfiguationController::class)
            ->prefix('/chart-accounts')
            ->name('chart-accounts.')
            ->group(function () {
                Route::get('/modify', 'modify')->name('modify');
                Route::post('/move', 'move')->name('move');
                Route::post('/save-changes', 'saveChanges')->name('save-changes');
                Route::get('/', 'index')->name('index');

                Route::post('/store', 'store')->name('store');
                Route::patch('/update/{chart_account}', 'update')->name('update');
                Route::delete('/destroy/{chart_account}', 'destroy')->name('destroy');

                Route::get('archives', 'archives')->name('archives');
                Route::post('batch-restore', 'batchRestore')->name('batch-restore');
                Route::get('restore/{chart_account}', 'restore')->name('restore');
            });
    });

    // Multiple Upload
    Route::controller(MediaController::class)
        ->prefix('media-files')
        ->name('media-files.')
        ->group(function () {
            // Upload
            Route::get('{folder}/{model}/{id}', 'index')->name('index');
            Route::get('{folder}/{model}/{id}/email', 'emailRecord')->name('email-record');
            Route::post('multiple/store/{folder}/{model}/{id}', 'multipleStore')->name('multipleStore');
            Route::post('{folder}/{model}/{id}/attach-links', 'attachLinks')->name('attach-links');
            Route::get('{uuid}/attachment', 'retrieve')->name('retrieve');
            Route::get('{uuid}/attachment-img', 'retrieveImg')->name('retrieveImg');

            // Reupload
            Route::patch('rename/{uuid}', 'rename')->name('rename');
            Route::post('replace/{uuid}', 'replace')->name('replace');
            Route::post('replace-wt/{uuid}', 'replacewt')->name('replacewt');

            // Remove
            Route::delete('remove-cwt/{invoice}/{uuid}', 'destroyCwt')->name('destroyCwt');
            Route::delete('remove-file/{model}/{model_id}/{uuid}', 'destroyFile')->name('destroyFile');
        });
    Route::resource('media-files', MediaController::class)->only(['destroy']);

    Route::resource('approvers', ApproverController::class)
        ->middleware('guide:masterlists/approvers')
        ->only(['index', 'store', 'edit', 'update', 'destroy']);
    Route::controller(ApproverController::class)->prefix('approvers')
        ->name('approvers.')
        ->middleware('guide:masterlists/approvers')
        ->group(function () {
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::controller(VendorController::class)->prefix('vendors')
        ->name('vendors.')
        ->middleware('guide:masterlists/vendors')
        ->group(function () {

            Route::delete('/vendors/delete/{id}', 'destroy')->name('destroy-vendor');
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');

            Route::get('/vendors/{id}', 'show')->name('show');
            Route::post('/bank-number/{cipher}', 'bankNumber')->name('bank-number');
            Route::post('/deactivate/{cipher}', 'deactivate')->name('deactivate');
            Route::post('/activate/{cipher}', 'activate')->name('activate');
            Route::get('/fetch', 'fetch')->name('fetch');
            Route::post('/ajaxStore', 'ajaxStore')->name('ajaxStore');
            Route::post('/ajaxUpdate', 'ajaxUpdate')->name('ajaxUpdate');
            Route::post('/export', 'export')->name('export');
            Route::post('/import', 'import')->name('import');
        });

    Route::resource('/vendors', VendorController::class)
        ->middleware('guide:masterlists/vendors')
        ->except(['create', 'show']);

    Route::controller(VendorFileController::class)
        ->prefix('vendor-files')
        ->name('vendor-files.')
        ->group(function () {

            // Store and Update
            Route::post('store/{vendor_id}', 'store')->name('store');
            Route::patch('update/{vendor_id}/{id}', 'update')->name('update');

            Route::get('edit/{id}', 'edit')->name('edit');

            // Delete
            Route::delete('destroy/{vendor_id}/{id}', 'destroy')->name('destroy');
        });

    /**
     * Missing Documentation
     */
    Route::controller(ProductItemController::class)->prefix('product-items')
        ->middleware('guide:masterlists/product-item')
        ->name('product-items.')->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('/import', 'import')->name('import');
            Route::post('/export', 'export')->name('export');
        });
    Route::resource('product-items', ProductItemController::class)
        ->middleware('guide:masterlists/product-item')
        ->only(['index', 'store', 'edit', 'update', 'destroy']);

    Route::controller(ServiceItemController::class)->prefix('service-items')
        ->name('service-items.')
        ->middleware('guide:masterlists/service-items')
        ->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('/import', 'import')->name('import');
            Route::post('/export', 'export')->name('export');
        });
    Route::resource('service-items', ServiceItemController::class)
        ->middleware('guide:masterlists/service-items')
        ->only(['index', 'store', 'edit', 'update', 'destroy']);

    Route::controller(CustomerController::class)
        ->prefix('customers')
        ->name('customers.')
        ->middleware('guide:masterlists/customers')
        ->group(function () {
            // Delete
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');

            // AJAX Route
            Route::post('/ajaxStore', 'ajaxStore')->name('ajaxStore');
            Route::post('/ajaxUpdate', 'ajaxUpdate')->name('ajaxUpdate');
            // JSON Route
            Route::get('/get-customer-details-json/{id}', 'getCustomer')->name('fetch'); // Used
            // Queue Route
            Route::post('/import', 'import')->name('import');
            Route::post('/export', 'export')->name('export');
            // Misc Route
            Route::post('/deactivate/{cipher}', 'deactivate')->name('deactivate');
            Route::post('/activate/{cipher}', 'activate')->name('activate');
        });

    Route::controller(CustomerFileController::class)
        ->prefix('customer-files')
        ->name('customer-files.')
        ->group(function () {

            // Store and Update
            Route::post('store/{customer_id}', 'store')->name('store');
            Route::patch('update/{customer_id}/{id}', 'update')->name('update');

            Route::get('edit/{id}', 'edit')->name('edit');

            // Delete
            Route::delete('destroy/{customer_id}/{id}', 'destroy')->name('destroy');
        });

    Route::resource('customers', CustomerController::class)
        ->middleware('guide:masterlists/customers')
        ->only(['index', 'store', 'show', 'destroy', 'create', 'update']);

    Route::controller(ProjectController::class)
        ->prefix('projects')
        ->name('projects.')
        ->middleware('guide:masterlists/projects')
        ->group(function () {
            Route::post('quick-create', 'quickCreate')->name('quickCreate');
            Route::post('quick-update/{cipher}', 'quickUpdate')->name('quickUpdate');

            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('archives', 'archives')->name('archives');
            Route::get('restore/{id}', 'restore')->name('restore');
            Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');

            Route::post('/deactivate/{cipher}', 'deactivate')->name('deactivate');
            Route::post('/activate/{cipher}', 'activate')->name('activate');
            Route::post('ajaxStore', 'ajaxStore')->name('ajaxStore');
            Route::post('ajaxUpdate', 'ajaxUpdate')->name('ajaxUpdate');
            Route::post('create-default/project', 'createDefaultProject')->name('createDefaultProject');
        });
    Route::resource('projects', ProjectController::class)->middleware('guide:masterlists/projects');

    Route::resource('contract-files', ContractFileController::class)
        ->except(['create', 'show']);

    Route::resource('contract-terms', ContractTermController::class)
        ->except(['create', 'show']);

    Route::resource('service-breakdowns', ServiceBreakdownController::class)
        ->except(['index', 'create', 'show']);

    Route::post('project-contract-upload/{cipher}', [ProjectController::class, 'upload'])
        ->name('projects.upload');

    Route::resource('conversion-rates', ConversionRateController::class)->except(['show', 'create']);
    Route::post('batch-delete', [ConversionRateController::class, 'batchDelete'])->name('conversion-rates.batchDelete');

    Route::controller(AddressController::class)->prefix('addresses')
        ->name('addresses.')->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            // Address book
            Route::get('book/{model}/{id}', 'book')->name('book');
            Route::post('book/active/{model}/{id}', 'setActive')->name('setActive');
        });
    Route::resource('/addresses', AddressController::class)->except(['create', 'show']);

    Route::controller(CategoryController::class)
        ->prefix('/categories')
        ->name('categories.')
        ->middleware('guide:masterlists/categories')
        ->group(function () {

            // Import and Export
            Route::post('export', 'export')->name('export');
            Route::post('import', 'import')->name('import');

            // Delete
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::resource('/categories', CategoryController::class)
        ->middleware('guide:masterlists/categories')
        ->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);

    /*
     * Master list chart of accounts.
     *   GET   general-ledger/{id}  -> show
     *   POST  export/{id}          -> export
     *   GET   modify               -> one screen for create / rename / move / archive
     *   POST  move                 -> batch reparent
     *   GET   archives / restore   -> listings
     *   POST  store                -> create (JSON-aware)
     *   PATCH update/{id}          -> rename / describe (JSON-aware)
     *   DELETE destroy/{id}        -> archive (JSON-aware)
     *   POST  batch-restore        -> restore multiple archived accounts
     */
    Route::controller(ChartAccountController::class)
        ->prefix('/chart-accounts')
        ->name('chart-accounts.')
        ->group(function () {
            Route::get('/general-ledger/{chart_account}', 'show')->name('show');
            Route::post('/export/{chart_account}', 'export')->name('export');

            Route::get('/modify', 'modify')->name('modify');
            Route::post('/move', 'move')->name('move');
            Route::post('/save-changes', 'saveChanges')->name('save-changes');

            Route::get('archives', 'archives')->name('archives');
            Route::post('batch-restore', 'batchRestore')->name('batch-restore');
            Route::get('restore/{chart_account}', 'restore')->name('restore');
        });

    Route::resource('/chart-accounts', ChartAccountController::class)->only([
        'index', 'store', 'update', 'destroy',
    ]);

    Route::controller(ManualJournalEntryController::class)
        ->prefix('/manual-journals')
        ->name('manual-journals.')
        ->group(function () {

            // Create and Edit
            Route::get('create', 'create')
                ->name('create');
            Route::post('store', 'store')
                ->name('store');
            Route::get('edit/{journal_entry}/{type?}', 'edit')
                ->name('edit');
            Route::patch('update/{journal_entry}/{type?}', 'update')
                ->name('update');

            // Profile
            Route::get('show/{journal_entry}', 'show')
                ->name('show');

            // Process Actions
            Route::post('for-review/{journal_entry}', 'forReview')
                ->name('forReview');
            Route::post('for-posting/{journal_entry}', 'forPosting')
                ->name('forPosting');
            Route::post('posting/{journal_entry}', 'posting')
                ->name('posting');

            Route::post('/revert-status/{journal_entry}', 'revertStatus')
                ->name('revertStatus');

            // Batch Actions
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('batch-post', 'batchPost')->name('batchPost');
            Route::post('batch-for-posting', 'batchForPosting')->name('batchForPosting');
            Route::post('batch-unpost', 'batchUnpost')->name('batchUnpost');
            Route::post('batch-restore', 'batchRestore')->name('batchRestore');

            // Delete & Restore
            Route::delete('/destroy/{journal_entry}', 'destroy')
                ->name('destroy');
            Route::get('/restore/{journal_entry}', 'restore')
                ->name('restore');
            Route::get('/archives', 'archives')
                ->name('archives');

        });

    Route::controller(JournalEntryController::class)
        ->prefix('/journal-entries')
        ->name('journal-entries.')
        ->group(function () {

            Route::get('document/{model}/{id}', 'documentIndex')
                ->name('documentIndex');

            // Create and Edit
            Route::get('document/create/{model}/{id}', 'create')
                ->name('create');
            Route::post('document/store/{model}/{id}', 'store')
                ->name('store');
            Route::get('document/edit/{journal_entry}/{model}/{id}/{type?}', 'edit')
                ->name('edit');
            Route::patch('document/update/{journal_entry}/{model}/{id}/{type?}', 'update')
                ->name('update');

            // Profile
            Route::get('document/show/{journal_entry}/{model}/{id}', 'show')
                ->name('show');

            // Process Actions
            Route::post('document/for-review/{journal_entry}/{model}/{id}', 'forReview')
                ->name('forReview');
            Route::post('document/for-posting/{journal_entry}/{model}/{id}', 'forPosting')
                ->name('forPosting');
            Route::post('document/posting/{journal_entry}/{model}/{id}', 'posting')
                ->name('posting');

            Route::post('/document/revert-status/{journal_entry}/{model}/{id}', 'revertStatus')
                ->name('revertStatus');

            // Batch Actions
            Route::post('batch-delete/{model}/{id}', 'batchDelete')->name('batchDelete');
            Route::post('batch-post', 'batchPost')->name('batchPost');
            Route::post('batch-for-posting', 'batchForPosting')->name('batchForPosting');
            Route::post('batch-unpost', 'batchUnpost')->name('batchUnpost');
            Route::post('batch-restore/{model}/{id}', 'batchRestore')->name('batchRestore');

            // Delete & Restore
            Route::delete('/document/destroy/{journal_entry}/{model}/{id}', 'destroy')
                ->name('destroy');
            Route::get('/document/restore/{journal_entry}/{model}/{id}', 'restore')
                ->name('restore');
            Route::get('/document/archives/{model}/{id}', 'archives')
                ->name('archives');
        });

    Route::controller(ReviewController::class)
        ->prefix('/reviews')
        ->name('reviews.')
        ->group(function () {

            // Create
            Route::post('/store/{model}/{id}', 'store')
                ->name('store');
            Route::post('/store/assignee/{model}/{id}', 'storeAssignee')
                ->name('storeAssignee');

            // Update
            Route::patch('/update/{review}/{model}/{id}', 'update')
                ->name('update');
        });

    Route::controller(AssigneeController::class)
        ->prefix('/assignees')
        ->name('assignees.')
        ->group(function () {

            // Assign Reviewer
            Route::post('/assign-reviewer/{model}/{id}', 'assignReviewer')
                ->name('assignReviewer');

            // Assign Approver
            Route::post('/assign-approver/{model}/{id}', 'assignApprover')
                ->name('assignApprover');

            // Remove Assignee
            Route::post('/remove-assignee/{id}', 'removeAssignee')
                ->name('removeAssignee');

        });

});
