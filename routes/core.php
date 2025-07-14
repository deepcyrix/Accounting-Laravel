<?php

use App\Http\Controllers\Core\CategoryController;
use App\Http\Controllers\Core\CityController;
use App\Http\Controllers\Core\ConversionRateController;
use App\Http\Controllers\Core\FeedbackController;
use App\Http\Controllers\Core\InterfaceController;
use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Core\ModuleController;
use App\Http\Controllers\Core\OrgRoleManagementController;
use App\Http\Controllers\Core\PaymentTermController;
use App\Http\Controllers\Core\PermissionController;
use App\Http\Controllers\Core\ProjectController;
use App\Http\Controllers\Core\RoleController;
use App\Http\Controllers\Core\SignatoryController;
use App\Http\Controllers\Core\VerbController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/get-countries', [CityController::class, 'countries'])
        ->name('countries.fetch');
    Route::get('/get-regions/{id}', [CityController::class, 'regions'])
        ->name('regions.fetch');
    Route::get('/get-cities/{id}', [CityController::class, 'cities'])
        ->name('cities.fetch');

    // USING URL INSTEAD OF ROUTE NAME BE CAREFUL!!
    Route::get('/get-vendors', [InterfaceController::class, 'getVendors'])
        ->name('vendors.fetch'); // Used
    Route::get('/get-vendor-details/{id}', [InterfaceController::class, 'getVendor'])
        ->name('vendor.fetch'); // Used
    // USING URL INSTEAD OF ROUTE NAME BE CAREFUL!!
    Route::get('/vendor/get-projects/{vendorId?}', [InterfaceController::class, 'getVendorProjects'])
        ->name('vendors.projects'); // Used

    Route::get('/get-signatories/{type}', [InterfaceController::class, 'getSignatories'])
        ->name('signatories.fetch'); // Used
    Route::get('/get-module-signatories/{type}/{entry}', [InterfaceController::class, 'getEntrySignatories'])
        ->name('modules.signatories'); // Used
    Route::get('/save-signatories/{type}', [InterfaceController::class, 'saveSignatories'])
        ->name('signatories.store'); // Used

    Route::get('/get-approvers', [InterfaceController::class, 'getApprovers'])
        ->name('approvers.fetch'); // Used


    // USING URL INSTEAD OF ROUTE NAME BE CAREFUL!!
    Route::get('/get-projects/{customerId?}', [InterfaceController::class, 'getProjects'])
        ->name('customers.projects');

    Route::get('/get-productItems', [InterfaceController::class, 'getProductItems'])
        ->name('productItems.fetch'); // Refactor this along Livewire
    Route::get('/get-product-details/{id}', [InterfaceController::class, 'getProductDetails'])
        ->name('product.fetch'); // Refactor this along Livewire

    Route::get('/get-serviceItems', [InterfaceController::class, 'getServiceItems'])
        ->name('serviceItems.fetch'); // Refactor this along Livewire
    Route::get('/get-service-details/{id}', [InterfaceController::class, 'getServiceDetails'])
        ->name('service.fetch'); // Refactor this along Livewire

    Route::get('/get-project-details/{id}', [InterfaceController::class, 'getProject'])
        ->name('project.fetch'); // Used
    Route::get('/get-project-terms/{id}', [InterfaceController::class, 'getProjectTerms'])
        ->name('project.terms'); // Refactor this along Livewire

    Route::get('/get-term-amount/{id}', [InterfaceController::class, 'getTermAmount'])
        ->name('term.amount'); // Refactor this along Livewire

    Route::get('/funding/get-previous-balance/{id}/{date}/{code?}', [InterfaceController::class, 'getFundingPreviousBalance'])
        ->name('funding.previousBalance.fetch'); // Used

    Route::get('/check-customer-duplicate', [InterfaceController::class, 'checkCustomerDuplicate'])
        ->name('customer.duplicate-check'); // Used
    Route::get('/check-vendor-duplicate', [InterfaceController::class, 'checkVendorDuplicate'])
        ->name('vendor.duplicate-check'); // Used
});

Route::group([
    'prefix' => 'core',
    'middleware' => ['type:deepend', 'auth', 'verified'],
    'as' => 'core.',
], function () {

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

    Route::controller(OrgRoleManagementController::class)
        ->prefix('organization-roles')
        ->name('organization-roles.')
        ->group(function(){
            Route::get('/users/{organization}/{user}','getOrganizationUsers')->name('fetch');
            Route::patch('update/{user}/{organization}', 'update')->name('update');
            
            // Add Or Remove User to Organization
            Route::post('remove/organization/{organization}/{user}', 'removeOrganization')->name('removeOrganization');
            Route::post('add/organization/{user_cipher}', 'addOrganizationToUser')->name('addOrganizationToUser');
        });
    Route::post('/organization-roles/invite', [OrgRoleManagementController::class, 'add'])->name('organization-roles.add');
    Route::resource('/organization-roles', OrgRoleManagementController::class)->only(['index','show']);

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

    // Route::post('projects/ajaxStore', [ProjectController::class, 'ajaxStore'])->name('projects.ajaxStore');
    // Route::post('projects/ajaxUpdate', [ProjectController::class, 'ajaxUpdate'])->name('projects.ajaxUpdate');

    Route::post('/conversion-rates/batch-delete', [ConversionRateController::class, 'batchDelete'])->name('conversion-rates.batchDelete');
    Route::resource('/conversion-rates', ConversionRateController::class)->except(['create', 'show']);

    Route::post('/payment-terms/batch-delete', [PaymentTermController::class, 'batchDelete'])->name('payment-terms.batchDelete');
    Route::resource('/payment-terms', PaymentTermController::class)->except(['create', 'show']);
});
