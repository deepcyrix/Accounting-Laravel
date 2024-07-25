<?php

use App\Http\Controllers\Core\AddressController;
use App\Http\Controllers\Core\CustomerController as CoreCustomerController;
use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Core\VendorController as CoreVendorController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\Organization\ApproverController;
use App\Http\Controllers\Portal\Organization\BankSettingsController;
use App\Http\Controllers\Portal\Organization\ContractFileController;
use App\Http\Controllers\Portal\Organization\ContractTermController;
use App\Http\Controllers\Portal\Organization\ConversionRateController;
use App\Http\Controllers\Portal\Organization\CustomerController;
use App\Http\Controllers\Portal\Organization\DataController;
use App\Http\Controllers\Portal\Organization\DisbursementSettingsController;
use App\Http\Controllers\Portal\Organization\InvitationController;
use App\Http\Controllers\Portal\Organization\MasterListController;
use App\Http\Controllers\Portal\Organization\PaymentTermController;
use App\Http\Controllers\Portal\Organization\ProductItemController;
use App\Http\Controllers\Portal\Organization\ProfileController;
use App\Http\Controllers\Portal\Organization\ProjectController;
use App\Http\Controllers\Portal\Organization\ServiceBreakdownController;
use App\Http\Controllers\Portal\Organization\ServiceItemController;
use App\Http\Controllers\Portal\Organization\SettingsController;
use App\Http\Controllers\Portal\Organization\VendorController;
use App\Http\Controllers\Portal\OrganizationController;
use App\Http\Controllers\Portal\OrganizationLogController;
use App\Http\Controllers\Portal\OrganizationRoleController;
use App\Http\Controllers\Portal\OrganizationUserController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal',
    'middleware' => ['type:clientend', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::view('/invoice-initial', 'emails.invoice-initial')->name('invoice-initial');
    Route::view('/invoice-reminder', 'emails.invoice-reminder')->name('invoice-reminder');
    Route::view('/invoice-taxcert', 'emails.invoice-taxcert')->name('invoice-taxcert');

    Route::post('/upload-logo', [ProfileController::class, 'uploadLogo'])->name('uploadLogo');
    Route::post('/upload-icon', [ProfileController::class, 'uploadIcon'])->name('uploadIcon');

    Route::group(['prefix' => 'organization', 'as' => 'organization.'], function () {
        Route::get('/', [OrganizationController::class, 'index'])->name('index');
        Route::put('{organization}', [OrganizationController::class, 'update'])->name('update');
        Route::get('activity-log', [OrganizationLogController::class, 'index'])->name('logs');
        Route::resource('document-settings', SettingsController::class);

        Route::patch('bank-settings/update', [BankSettingsController::class, 'update'])->name('bank-settings.update');
        Route::resource('bank-settings', BankSettingsController::class)->only(['index']);

        Route::patch('disbursement-settings/update', [DisbursementSettingsController::class, 'update'])->name('disbursement-settings.update');
        Route::resource('disbursement-settings', DisbursementSettingsController::class)->only(['index']);

        Route::post('payment-terms/batch-delete', [PaymentTermController::class, 'batchDelete'])->name('payment-terms.batchDelete');
        Route::resource('payment-terms', PaymentTermController::class)->except(['create', 'edit']);

        Route::resource('/data-management', DataController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/data-management/download-export/{id}', [DataController::class, 'download'])
            ->name('data-management.download');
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
            ->group(function () {
                Route::post('/invitation', 'process')->name('process');
                Route::get('{user}/edit', 'edit')->name('edit');
                Route::patch('{user}', 'update')->name('update');
                Route::post('{user}/activate', 'activate')->name('activate');
                Route::post('{user}/deactivate', 'deactivate')->name('deactivate');

                Route::post('add', 'add')->name('add');
                Route::get('accept/{organization}/{roles}/{details}', 'accept')->name('accept');
            });

        Route::get('/users', [OrganizationUserController::class, 'index'])->name('users');
    });

    Route::post('/company/refresh-permissions-cache', [OrganizationController::class, 'refresh'])->name('company.refresh');
    Route::get('/company/{cipher}/activate', [OrganizationController::class, 'activate'])->name('company.activate');

    Route::prefix('organization-settings')->group(function () {
        Route::view('activity-log', 'portal.settings.org-settings.activity-log')->name('org-settings.activity-log');
        Route::view('billing-setting', 'portal.settings.org-settings.billing-setting')->name('org-settings.billing-setting');
        Route::view('users', 'portal.settings.org-settings.users')->name('org-settings.users');
        Route::view('feedback', 'portal.settings.org-settings.feedback')->name('org-settings.feedback');
    });

    //Multiple Upload
    Route::controller(MediaController::class)
        ->prefix('media-files')
        ->name('media-files.')
        ->group(function () {
            Route::get('{folder}/{model}/{id}', 'index')->name('index');
            Route::post('multiple/store/{folder}/{model}/{id}', 'multipleStore')->name('multipleStore');
            Route::get('{uuid}/attachment', 'retrieve')->name('retrieve');
            Route::get('{uuid}/attachment-img', 'retrieveImg')->name('retrieveImg');

            Route::patch('rename/{uuid}', 'rename')->name('rename');
            Route::post('replace/{uuid}', 'replace')->name('replace');
            Route::post('replace-pd/{uuid}', 'replacepd')->name('replacepd');
            Route::post('replace-wt/{uuid}', 'replacewt')->name('replacewt');
        });
    Route::resource('media-files', MediaController::class)->only(['destroy']);

    // Categories Tagging
    Route::view('category-tagging', 'deep.categories-tagging.category-tagging')->name('categ-tagging');
    Route::view('index/tagging', 'deep.categories-tagging.tagging')->name('index.tagging');
    Route::view('tags-playground', 'deep.categories-tagging.tag-playground')->name('tag.playground');
    Route::view('prf-print', 'portal.outflows.payment-requests.print')->name('prf.print');

    //Lockscreen
    // Route::view('lock-screen', 'auth.lock-screen')->name('lock-screen');
    // Route::view('revamped-outflows', 'portal.outflows.revamped-outflows')->name('revamped-outflows');
    // Route::view('signa', 'portal.signa')->name('signa');

    Route::controller(MasterListController::class)->prefix('master-lists')
        ->name('master-lists.')->group(function () {
            Route::get('/approvers', 'approvers')->name('approvers');
            Route::get('/customers', 'customers')->name('customers');
            Route::get('/projects', 'projects')->name('projects');
            Route::get('/product-items', 'productItems')->name('product-items');
            Route::get('/service-items', 'serviceItems')->name('service-items');
            Route::get('/vendors', 'vendors')->name('vendors');

            Route::post('/import', 'import')->name('import');
            Route::post('/import/vendors', 'importVendor')->name('import-vendor');

            Route::post('/reports/customers-xlsx', 'generateCustomers')->name('customers-xlsx');
            Route::post('/reports/vendors-xlsx', 'generateVendors')->name('vendors-xlsx');
        });
    Route::resource('approvers', ApproverController::class)
        ->only(['store', 'edit', 'update', 'destroy']);
    Route::controller(ApproverController::class)->prefix('approvers')
        ->name('approvers.')->group(function () {
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::controller(VendorController::class)->prefix('vendors')
        ->name('vendors.')->group(function () {
            Route::delete('/vendors/delete/{id}', 'destroy')->name('destroy-vendor');
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('/vendors/{id}', 'show')->name('show');
        });

    Route::controller(CoreVendorController::class)
        ->prefix('vendors')
        ->name('vendors.')
        ->group(function () {
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('/fetch', 'fetch')->name('fetch');
            Route::post('/ajaxStore', 'ajaxStore')->name('ajaxStore');
            Route::post('/ajaxUpdate', 'ajaxUpdate')->name('ajaxUpdate');
            Route::post('/export', 'export')->name('export');
            Route::post('/import', 'import')->name('import');
        });
    Route::resource('/vendors', CoreVendorController::class)->except(['create', 'show']);

    Route::controller(ProductItemController::class)->prefix('product-items')
        ->name('product-items.')->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::resource('product-items', ProductItemController::class)
        ->only(['store', 'edit', 'update', 'destroy']);

    Route::controller(ServiceItemController::class)->prefix('service-items')
        ->name('service-items.')->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::resource('service-items', ServiceItemController::class)
        ->only(['store', 'edit', 'update', 'destroy']);
        //Multiple Upload
        Route::get('/media-files/{folder}/{model}/{id}', [MediaController::class, 'index'])->name('media-files.index');
        Route::post('/media-files/multiple/store/{folder}/{model}/{id}', [MediaController::class, 'multipleStore'])->name('media-files.multipleStore');
        Route::get('/media-files/{uuid}/attachment', [MediaController::class, 'retrieve'])->name('media-files.retrieve');
        Route::get('/media-files/{uuid}/attachment-img', [MediaController::class, 'retrieveImg'])->name('media-files.retrieveImg');

        Route::patch('/media-files-rename/{uuid}', [MediaController::class, 'rename'])->name('media-files.rename');
        Route::post('/media-files-replace-pd/{uuid}', [MediaController::class, 'replacepd'])->name('media-files.replacepd');
        Route::post('/media-files-replace/{uuid}', [MediaController::class, 'replace'])->name('media-files.replace');
        Route::post('/media-files-replacewt/{uuid}', [MediaController::class, 'replacewt'])->name('media-files.replacewt');
        Route::post('/media-files-replaceewt/{uuid}', [MediaController::class, 'replaceewt'])->name('media-files.replaceewt');
        Route::resource('media-files', MediaController::class)->only(['destroy']);

        Route::group(['prefix' => 'company', 'middleware' => ['type:clientend', 'auth', 'verified'], 'as' => '.'], function () {});

        // Categories Tagging
        Route::view('category-tagging', 'deep.categories-tagging.category-tagging')->name('categ-tagging');
        Route::view('index/tagging', 'deep.categories-tagging.tagging')->name('index.tagging');
        Route::view('tags-playground', 'deep.categories-tagging.tag-playground')->name('tag.playground');
        Route::view('prf-print', 'portal.outflows.payment-requests.print')->name('prf.print');

        //Lockscreen
        // Route::view('lock-screen', 'auth.lock-screen')->name('lock-screen');
        // Route::view('revamped-outflows', 'portal.outflows.revamped-outflows')->name('revamped-outflows');
        // Route::view('signa', 'portal.signa')->name('signa');

        Route::controller(MasterListController::class)->prefix('master-lists')
            ->name('master-lists.')->group(function () {
                Route::get('/approvers', 'approvers')->name('approvers');
                Route::get('/customers', 'customers')->name('customers');
                Route::get('/projects', 'projects')->name('projects');
                Route::get('/product-items', 'productItems')->name('product-items');
                Route::get('/service-items', 'serviceItems')->name('service-items');
                Route::get('/vendors', 'vendors')->name('vendors');

                Route::post('/import', 'import')->name('import');
                Route::post('/import/vendors', 'importVendor')->name('import-vendor');

                Route::post('/reports/customers-xlsx', 'generateCustomers')->name('customers-xlsx');
                Route::post('/reports/vendors-xlsx', 'generateVendors')->name('vendors-xlsx');
            });
        Route::resource('approvers', ApproverController::class)
            ->only(['store', 'edit', 'update', 'destroy']);
        Route::controller(ApproverController::class)->prefix('approvers')
            ->name('approvers.')->group(function () {
                Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            });
        Route::controller(VendorController::class)->prefix('vendors')
            ->name('vendors.')->group(function () {
                Route::delete('/vendors/delete/{id}', 'destroy')->name('destroy-vendor');
                Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
                Route::get('/vendors/{id}', 'show')->name('show');
            });

    Route::controller(CustomerController::class)->prefix('customers')
        ->name('customers.')->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        });

    Route::controller(CoreCustomerController::class)
        ->prefix('customers')
        ->name('customers.')
        ->group(function () {
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            Route::get('/fetch', 'fetch')->name('fetch');
            Route::post('/ajaxStore', 'ajaxStore')->name('ajaxStore');
            Route::post('/ajaxUpdate', 'ajaxUpdate')->name('ajaxUpdate');
            Route::post('/import', 'import')->name('import');
            Route::post('/export', 'export')->name('export');
        });
    Route::resource('/customers', CoreCustomerController::class)->except(['show', 'create', 'destroy']);

    Route::resource('customers', CustomerController::class)->only(['show', 'destroy']);

    Route::controller(ProjectController::class)
        ->prefix('projects')
        ->name('projects.')
        ->group(function () {
            Route::post('quick-create', 'quickCreate')->name('quickCreate');
            Route::post('quick-update/{cipher}', 'quickUpdate')->name('quickUpdate');
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        });
    Route::resource('projects', ProjectController::class);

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
            //Address book
            Route::get('book/{model}/{id}', 'book')->name('book');
            Route::post('book/active/{model}/{id}', 'setActive')->name('setActive');
        });
    Route::resource('/addresses', AddressController::class)->except(['create', 'show']);
});
