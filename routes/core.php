<?php

use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\Core\CategoryController;
use App\Http\Controllers\Core\CityController;
use App\Http\Controllers\Core\ConversionRateController;
use App\Http\Controllers\Core\CustomerController;
use App\Http\Controllers\Core\FeedbackController;
use App\Http\Controllers\Core\InterfaceController;
use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Core\ModuleController;
use App\Http\Controllers\Core\OrgRoleManagementController;
use App\Http\Controllers\Core\PaymentTermController;
use App\Http\Controllers\Core\PermissionController;
use App\Http\Controllers\Core\PerspectiveController;
use App\Http\Controllers\Core\ProjectController;
use App\Http\Controllers\Core\RoleController;
use App\Http\Controllers\Core\SignatoryController;
use App\Http\Controllers\Core\VendorController;
use App\Http\Controllers\Core\VerbController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/get-countries', [CityController::class, 'countries'])
        ->name('countries.fetch');
    Route::get('/get-regions/{id}', [CityController::class, 'regions'])
        ->name('regions.fetch');
    Route::get('/get-cities/{id}', [CityController::class, 'cities'])
        ->name('cities.fetch');

    Route::get('/pluck-invoices', [InterfaceController::class, 'pluckInvoices'])
        ->name('invoices.pluck');
    Route::get('/pluck-other-inflows', [InterfaceController::class, 'pluckOtherInflows'])
        ->name('other-inflows.pluck');
    Route::get('/pluck-payment-requests', [InterfaceController::class, 'pluckPaymentRequests'])
        ->name('payment-requests.pluck');
    Route::get('/pluck-budget-allocations', [InterfaceController::class, 'pluckBudgetAllocations'])
        ->name('budget-allocations.pluck');

    Route::get('/get-customers', [InterfaceController::class, 'getCustomers'])
        ->name('customers.fetch');
    Route::get('/get-customer-details/{id}', [InterfaceController::class, 'getCustomer'])
        ->name('customer.fetch');

    Route::get('/get-vendors', [InterfaceController::class, 'getVendors'])
        ->name('vendors.fetch');
    Route::get('/get-vendor-details/{id}', [InterfaceController::class, 'getVendor'])
        ->name('vendor.fetch');
    Route::get('/vendor/get-projects/{vendorId?}', [InterfaceController::class, 'getVendorProjects'])
        ->name('vendors.projects');

    Route::get('/get-signatories/{type}', [InterfaceController::class, 'getSignatories'])
        ->name('signatories.fetch');
    Route::get('/get-module-signatories/{type}/{entry}', [InterfaceController::class, 'getEntrySignatories'])
        ->name('modules.signatories');
    Route::get('/save-signatories/{type}', [InterfaceController::class, 'saveSignatories'])
        ->name('signatories.store');

    Route::get('/get-approvers', [InterfaceController::class, 'getApprovers'])
        ->name('approvers.fetch');


    Route::get('/get-projects/{customerId?}', [InterfaceController::class, 'getProjects'])
        ->name('customers.projects');

    Route::get('/get-productItems', [InterfaceController::class, 'getProductItems'])
        ->name('productItems.fetch');
    Route::get('/get-product-details/{id}', [InterfaceController::class, 'getProductDetails'])
        ->name('product.fetch');

    Route::get('/get-serviceItems', [InterfaceController::class, 'getServiceItems'])
        ->name('serviceItems.fetch');
    Route::get('/get-service-details/{id}', [InterfaceController::class, 'getServiceDetails'])
        ->name('service.fetch');

    Route::get('/get-projectServiceItems/{projectId?}', [InterfaceController::class, 'getProjectServiceItems'])
        ->name('projects.serviceItems');
    Route::get('/get-project-details/{id}', [InterfaceController::class, 'getProject'])
        ->name('project.fetch');
    Route::get('/get-project-terms/{id}', [InterfaceController::class, 'getProjectTerms'])
        ->name('project.terms');

    Route::get('/get-contract-terms/{id}', [InterfaceController::class, 'getContractTerms'])
        ->name('contract.terms');
    Route::get('/get-term-amount/{id}', [InterfaceController::class, 'getTermAmount'])
        ->name('term.amount');

    Route::get('/get-previous-balance/{id}/{date}/{code?}', [InterfaceController::class, 'getPreviousBalance'])
        ->name('previousBalance.fetch');

    Route::get('/funding/get-previous-balance/{id}/{date}/{code?}', [InterfaceController::class, 'getFundingPreviousBalance'])
        ->name('funding.previousBalance.fetch');

    Route::get('/get-conversion-rate/{date}', [InterfaceController::class, 'getConvertionRate'])
        ->name('conversion.fetch');

    Route::get('/get-feedback/{id}', [InterfaceController::class, 'getFeedback'])
        ->name('feedback.fetch');

    Route::get('/get-organization-users/{id}', [InterfaceController::class, 'getOrganizationUsers'])
        ->name('org-users.fetch');

    Route::get('/check-customer-duplicate', [InterfaceController::class, 'checkCustomerDuplicate'])
        ->name('customer.duplicate-check');
    Route::get('/check-vendor-duplicate', [InterfaceController::class, 'checkVendorDuplicate'])
        ->name('vendor.duplicate-check');
});

Route::group([
    'prefix' => 'core',
    'middleware' => ['type:deepend', 'auth', 'verified'],
    'as' => 'core.',
], function () {
    Route::get('artisan-commands', [ArtisanController::class, 'index'])
        ->name('artisan-commands.index');
    Route::post('artisan-exec', [ArtisanController::class, 'execute'])
        ->name('artisan-commands.execute');

    Route::post('/modules/batch-delete', [ModuleController::class, 'batchDelete'])->name('modules.batchDelete');
    Route::resource('modules', ModuleController::class)->except(['create', 'show']);

    Route::post('/verbs/batch-delete', [VerbController::class, 'batchDelete'])->name('verbs.batchDelete');
    Route::resource('verbs', VerbController::class)->except(['create', 'show', 'edit']);

    Route::post('/roles/batch-delete', [RoleController::class, 'batchDelete'])->name('roles.batchDelete');
    Route::resource('/roles', RoleController::class);

    Route::controller(PermissionController::class)
        ->prefix('permissions')
        ->name('permissions.')
        ->group(function () {
            Route::post('/refresh', 'refresh')->name('refresh');
            Route::post('/batch-delete', 'batchDelete')->name('batchDelete');
            Route::post('/fetch', 'fetch')->name('fetch');
        });
    Route::resource('/permissions', PermissionController::class);

    Route::post('/organization-roles/invite', [OrgRoleManagementController::class, 'add'])->name('organization-roles.add');
    Route::resource('/organization-roles', OrgRoleManagementController::class)->only(['index', 'edit', 'update']);

    Route::controller(CategoryController::class)
        ->prefix('categories')
        ->name('categories.')
        ->group(function () {
            Route::post('ajax/update/{id}', 'ajaxUpdate')->name('ajaxUpdate');
            Route::delete('ajax/destroy/{id}', 'ajaxDestroy')->name('ajaxDestroy');
            Route::post('ajax', 'ajaxStore')->name('ajaxStore');
            Route::get('fetch/data', 'fetch')->name('fetch');
        });

    Route::post('/categories/batch-delete', [CategoryController::class, 'batchDelete'])->name('categories.batchDelete');
    Route::resource('/categories', CategoryController::class)->except(['create', 'show', 'edit']);

    Route::post('/perspectives/batch-delete', [PerspectiveController::class, 'batchDelete'])->name('perspectives.batchDelete');
    Route::resource('/perspectives', PerspectiveController::class)->except(['create', 'show', 'edit']);

    Route::post('/projects/batch-delete', [ProjectController::class, 'batchDelete'])->name('projects.batchDelete');
    Route::resource('/projects', ProjectController::class)->except(['create', 'show']);

    Route::post('/signatories/batch-delete', [SignatoryController::class, 'batchDelete'])->name('signatories.batchDelete');
    Route::resource('/signatories', SignatoryController::class)->except(['create', 'show']);

    Route::get('/feedbacks', [FeedbackController::class, 'index'])->name('feedbacks.index');
});

Route::group(['prefix' => 'core', 'middleware' => ['auth', 'verified'], 'as' => 'core.'], function () {
    //Multiple Upload
    Route::controller(MediaController::class)
        ->prefix('/media-files')
        ->name('media-files.')
        ->group(function () {
            Route::get('/{folder}/{model}/{id}', 'index')->name('index');
            Route::post('/multiple/store/{folder}/{model}/{id}', 'multipleStore')->name('multipleStore');
            Route::get('/{uuid}/attachment', 'retrieve')->name('retrieve');
            Route::get('/{uuid}/attachment-img', 'retrieveImg')->name('retrieveImg');
            Route::post('multiple/email/store/{folder}/{model}/{id}', 'multipleEmailStore')->name('multipleEmailStore');
        });

    Route::post('projects/ajaxStore', [ProjectController::class, 'ajaxStore'])->name('projects.ajaxStore');
    Route::post('projects/ajaxUpdate', [ProjectController::class, 'ajaxUpdate'])->name('projects.ajaxUpdate');

    Route::post('/conversion-rates/batch-delete', [ConversionRateController::class, 'batchDelete'])->name('conversion-rates.batchDelete');
    Route::resource('/conversion-rates', ConversionRateController::class)->except(['create', 'show']);

    Route::post('/payment-terms/batch-delete', [PaymentTermController::class, 'batchDelete'])->name('payment-terms.batchDelete');
    Route::resource('/payment-terms', PaymentTermController::class)->except(['create', 'show']);
});
