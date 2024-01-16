<?php

use App\Http\Controllers\Core\AddressController;
use App\Http\Controllers\Core\BankController;
use App\Http\Controllers\Core\CategoryController;
use App\Http\Controllers\Core\ConversionRateController;
use App\Http\Controllers\Core\CurrencyController;
use App\Http\Controllers\Core\CustomerController;
use App\Http\Controllers\Core\ExcelController;
use App\Http\Controllers\Core\InterfaceController;
use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Core\ModuleController;
use App\Http\Controllers\Core\OrgRoleManagementController;
use App\Http\Controllers\Core\PermissionController;
use App\Http\Controllers\Core\PerspectiveController;
use App\Http\Controllers\Core\ProjectController;
use App\Http\Controllers\Core\RoleController;
use App\Http\Controllers\Core\SignatoryController;
use App\Http\Controllers\Core\TaxCodeController;
use App\Http\Controllers\Core\TimezoneController;
use App\Http\Controllers\Core\UserController;
use App\Http\Controllers\Core\VendorController;
use App\Http\Controllers\Core\VerbController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'caffeinated'])->group(function () {
    Route::get('/get-customers', [InterfaceController::class, 'getCustomers'])
        ->name('customers.fetch');

    Route::get('/get-customer-details/{id}', [InterfaceController::class, 'getCustomer'])
        ->name('customer.fetch');

    Route::get('/get-vendors', [InterfaceController::class, 'getVendors'])
        ->name('vendors.fetch');

    Route::get('/get-vendor-details/{id}', [InterfaceController::class, 'getVendor'])
        ->name('vendor.fetch');

    Route::get('/get-signatories/{type}', [InterfaceController::class, 'getSignatories'])
        ->name('signatories.fetch');

    Route::get('/get-module-signatories/{type}/{entry}', [InterfaceController::class, 'getEntrySignatories'])->name('modules.signatories');

    Route::get('/save-signatories/{type}', [InterfaceController::class, 'saveSignatories'])
        ->name('signatories.store');

    Route::get('/get-projects/{customerId?}', [InterfaceController::class, 'getProjects'])
        ->name('customers.projects');
    Route::get('/vendor/get-projects/{vendorId?}', [InterfaceController::class, 'getVendorProjects'])
        ->name('vendors.projects');
    Route::get('/get-serviceItems', [InterfaceController::class, 'getServiceItems'])
        ->name('serviceItems.fetch');
    Route::get('/get-projectServiceItems/{projectId?}', [InterfaceController::class, 'getProjectServiceItems'])
        ->name('projects.serviceItems');

    Route::get('/get-project-details/{id}', [InterfaceController::class, 'getProject'])
        ->name('project.fetch');
    Route::get('/get-project-terms/{id}', [InterfaceController::class, 'getProjectTerms'])
        ->name('project.terms');
    Route::get('/get-contract-terms/{id}', [InterfaceController::class, 'getContractTerms'])
        ->name('contract.terms');
    Route::get('/get-service-details/{id}', [InterfaceController::class, 'getServiceDetails'])
        ->name('service.fetch');
    Route::get('/get-term-amount/{id}', [InterfaceController::class, 'getTermAmount'])
        ->name('term.amount');
    Route::get('/get-previous-balance/{id}/{date}/{code?}', [InterfaceController::class, 'getPreviousBalance'])
        ->name('previousBalance.fetch');
});

//ADMIN GROUP
Route::group(['prefix'=>'core', 'middleware'=> ['type:deepend', 'auth', 'verified', 'caffeinated'], 'as'=>'core.'], function () {
    // Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::post('/modules/batch-delete', [ModuleController::class, 'batchDelete'])->name('modules.batchDelete');
    Route::resource('modules', ModuleController::class)->except(['create', 'show'])->middleware(['auth', 'verified']);
    Route::post('/verbs/batch-delete', [VerbController::class, 'batchDelete'])->name('verbs.batchDelete');
    Route::resource('verbs', VerbController::class)->except(['create', 'show', 'edit'])->middleware(['auth', 'verified']);

    //USERS
    Route::get('/users/{uuid}/avatar', [UserController::class, 'retrieve'])->name('users.retrieve');
    Route::get('/users/archives', [UserController::class, 'archives'])->name('users.archives');
    Route::resource('/users', UserController::class);
    Route::post('/{id}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::post('/{id}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::post('/users/fetch', [UserController::class, 'fetch'])->name('users.fetch');
    Route::post('/user/filter', [UserController::class, 'filter'])->name('user.filter');
    Route::post('/users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulkDelete');
    Route::post('/users/restore', [UserController::class, 'bulkRestore'])->name('users.bulkRestore');
    Route::post('/users/force-delete', [UserController::class, 'bulkForceDelete'])->name('users.bulkForceDelete');
    Route::post('/users/export', [UserController::class, 'bulkExport'])->name('users.bulkExport');
    Route::post('/users/export-pdf', [UserController::class, 'bulkExportToPdf'])->name('users.bulkExportToPdf');
    Route::delete('/users/force-delete/{id}', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::get('/users/restore/{id}', [UserController::class, 'restore'])->name('users.restore');
    Route::post('/users/recovery-code', [UserController::class, 'sendRecover'])->name('users.sendRecover');

    //Permissions and Roles
    Route::post('/permissions/refresh', [PermissionController::class, 'refresh'])->name('permissions.refresh');
    Route::resource('/roles', RoleController::class);
    Route::post('/roles/batch-delete', [RoleController::class, 'batchDelete'])->name('roles.batchDelete');
    Route::resource('/permissions', PermissionController::class);
    Route::post('/permissions/batch-delete', [PermissionController::class, 'batchDelete'])->name('permissions.batchDelete');
    Route::post('/permissions/fetch', [PermissionController::class, 'fetch'])->name('permissions.fetch');

    Route::resource('/organization-roles', OrgRoleManagementController::class)->only(['index', 'edit', 'update']);

    //Timezone
    Route::resource('/timezones', TimezoneController::class)->except(['create', 'show', 'edit']);
    Route::post('/timezones/batch-delete', [TimezoneController::class, 'batchDelete'])->name('timezones.batchDelete');

    Route::resource('/banks', BankController::class)->except(['create', 'show', 'edit']);
    Route::post('/banks/batch-delete', [BankController::class, 'batchDelete'])->name('banks.batchDelete');

    Route::resource('/currencies', CurrencyController::class)->except(['create', 'show', 'edit']);
    Route::post('/currencies/batch-delete', [CurrencyController::class, 'batchDelete'])->name('currencies.batchDelete');

    Route::resource('/tax-codes', TaxCodeController::class)->except(['create', 'show', 'edit']);
    Route::post('/tax-codes/batch-delete', [TaxCodeController::class, 'batchDelete'])->name('tax-codes.batchDelete');

    Route::controller(CategoryController::class)->prefix('categories')
        ->name('categories.')->group(function () {
            Route::post('ajax/update/{id}', 'ajaxUpdate')->name('ajaxUpdate');
            Route::delete('ajax/destroy/{id}', 'ajaxDestroy')->name('ajaxDestroy');
            Route::post('ajax', 'ajaxStore')->name('ajaxStore');
            Route::get('fetch/data', 'fetch')->name('fetch');
        });
    Route::resource('/categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::post('/categories/batch-delete', [CategoryController::class, 'batchDelete'])->name('categories.batchDelete');

    Route::resource('/perspectives', PerspectiveController::class)->except(['create', 'show', 'edit']);
    Route::post('/perspectives/batch-delete', [PerspectiveController::class, 'batchDelete'])->name('perspectives.batchDelete');

    Route::resource('/projects', ProjectController::class)->except(['create', 'show']);
    Route::post('/projects/batch-delete', [ProjectController::class, 'batchDelete'])->name('projects.batchDelete');

    // Route::resource('/customers', CustomerController::class)->except(['create', 'show']);
    // Route::post('/customers/batch-delete', [CustomerController::class, 'batchDelete'])->name('customers.batchDelete');

    // Route::resource('/vendors', VendorController::class)->except(['create', 'show']);
    // Route::post('/vendors/batch-delete', [VendorController::class, 'batchDelete'])->name('vendors.batchDelete');

    //Excel Report
    Route::controller(ExcelController::class)->prefix('reports')
        ->name('reports.')->group(function () {
            Route::get('/reports/customers-xlsx', 'generateCustomers')->name('customers-xlsx');
            Route::get('/reports/vendors-xlsx', 'generateVendors')->name('vendors-xlsx');
        });
    Route::post('/customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::post('/vendors/import', [VendorController::class, 'import'])->name('vendors.import');

    Route::resource('/signatories', SignatoryController::class)->except(['create', 'show']);
    Route::post('/signatories/batch-delete', [SignatoryController::class, 'batchDelete'])->name('signatories.batchDelete');
});

Route::group(['prefix'=>'core', 'middleware'=> ['auth', 'verified', 'caffeinated'], 'as'=>'core.'], function () {
    //Multiple Upload
    Route::get('/media-files/{folder}/{model}/{id}', [MediaController::class, 'index'])->name('media-files.index');
    Route::post('/media-files/multiple/store/{folder}/{model}/{id}', [MediaController::class, 'multipleStore'])->name('media-files.multipleStore');
    Route::get('/media-files/{uuid}/attachment', [MediaController::class, 'retrieve'])->name('media-files.retrieve');
    Route::get('/media-files/{uuid}/attachment-img', [MediaController::class, 'retrieveImg'])->name('media-files.retrieveImg');

    Route::resource('/vendors', VendorController::class)->except(['create', 'show']);
    Route::post('/vendors/batch-delete', [VendorController::class, 'batchDelete'])->name('vendors.batchDelete');
    Route::get('/vendors/fetch', [VendorController::class, 'fetch'])->name('vendors.fetch');
    Route::post('/vendors/ajaxStore', [VendorController::class, 'ajaxStore'])->name('vendors.ajaxStore');
    Route::post('/vendors/ajaxUpdate', [VendorController::class, 'ajaxUpdate'])->name('vendors.ajaxUpdate');

    Route::resource('/customers', CustomerController::class)->except(['create', 'show']);
    Route::post('/customers/batch-delete', [CustomerController::class, 'batchDelete'])->name('customers.batchDelete');
    Route::get('/customers/fetch', [CustomerController::class, 'fetch'])->name('customers.fetch');
    Route::post('/customers/ajaxStore', [CustomerController::class, 'ajaxStore'])->name('customers.ajaxStore');
    Route::post('/customers/ajaxUpdate', [CustomerController::class, 'ajaxUpdate'])->name('customers.ajaxUpdate');

    Route::post('projects/ajaxStore', [ProjectController::class, 'ajaxStore'])->name('projects.ajaxStore');
    Route::post('projects/ajaxUpdate', [ProjectController::class, 'ajaxUpdate'])->name('projects.ajaxUpdate');

    Route::resource('/addresses', AddressController::class)->except(['create', 'show']);
    Route::resource('/conversion-rates', ConversionRateController::class)->except(['create', 'show']);
    Route::post('/conversion-rates/batch-delete', [ConversionRateController::class, 'batchDelete'])->name('conversion-rates.batchDelete');

    Route::controller(AddressController::class)->prefix('addresses')
        ->name('addresses.')->group(function () {
            Route::post('batch-delete', 'batchDelete')->name('batchDelete');
            //Address book
            Route::get('book/{model}/{id}', 'book')->name('book');
            Route::post('book/active/{model}/{id}', 'setActive')->name('setActive');
        });
});
