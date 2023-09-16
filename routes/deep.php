<?php

use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Deep\CompanyController;
use App\Http\Controllers\Deep\ExcelController;
use App\Http\Controllers\Deep\InvitationController;
use App\Http\Controllers\Deep\MediaController as DeepMediaController;
use App\Http\Controllers\Deep\OrganizationController;
use App\Http\Controllers\Deep\OrganizationProfileController;
use App\Http\Controllers\Deep\OrganizationRoleController;
use App\Http\Controllers\Deep\OrganizationUserController;
use App\Http\Controllers\Deep\PerspectiveController;
use App\Http\Controllers\Deep\PlatformController;
use App\Http\Controllers\Deep\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

//ADMIN GROUP
Route::group(['prefix'=>'deep', 'middleware'=> ['type:deepend', 'auth', 'verified', 'caffeinated'], 'as'=>'deep.'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/access-apps', [HomeController::class, 'access'])->name('access-apps');

    Route::get('/company', [CompanyController::class, 'index'])->name('company');
    Route::post('/company/refresh-permissions-cache', [CompanyController::class, 'refresh'])->name('company.refresh');
    Route::get('/company/{cipher}/activate', [CompanyController::class, 'activate'])->name('company.activate');
    Route::get('/company/{uuid}/logo', [CompanyController::class, 'retrieve'])->name('logo.retrieve');
    Route::get('/company/{uuid}/icon', [CompanyController::class, 'retrieveIcon'])->name('icon.retrieve');

    Route::resource('platforms', PlatformController::class)->except(['create'])->middleware(['auth', 'verified']);
    Route::get('/platform/{uuid}/logo', [PlatformController::class, 'retrieve'])->name('platforms.retrieve');

    Route::resource('media-files', DeepMediaController::class)->except(['create', 'edit']);

    Route::get('/organization/{uuid}/logo', [OrganizationController::class, 'retrieve'])->name('organizations.retrieve');
    Route::post('/organizations/batch-delete', [OrganizationController::class, 'batchDelete'])->name('organizations.batchDelete');
    Route::get('/organizations/{uuid}/sub-orgs', [OrganizationController::class, 'showSubOrgs'])->name('organizations.sub-orgs');
    Route::get('/organizations/{uuid}/subscribe-apps', [OrganizationController::class, 'showSubApps'])->name('organizations.sub-apps');
    Route::resource('organizations', OrganizationController::class)->except(['create'])->middleware(['auth', 'verified']);

    Route::resource('/organization/{uuid}/org-users', OrganizationUserController::class)->only(['index']);
    Route::resource('/organization/{uuid}/org-roles', OrganizationRoleController::class)->only(['index', 'create']);

    Route::resource('/organization/{uuid}/org-profile', OrganizationProfileController::class)->except(['index', 'create', 'show']);

    //USERS
    Route::get('/users/{uuid}/avatar', [UserController::class, 'retrieve'])->name('users.retrieve');
    Route::get('/users/archives', [UserController::class, 'archives'])->name('users.archives');
    Route::post('/users/{id}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::post('/users/{id}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::post('/users/batch-delete', [UserController::class, 'batchDelete'])->name('users.batchDelete');
    Route::post('/users/restore', [UserController::class, 'batchRestore'])->name('users.batchRestore');
    Route::post('/users/force-delete', [UserController::class, 'batchForceDelete'])->name('users.batchForceDelete');
    Route::post('/users/export', [UserController::class, 'batchExport'])->name('users.batchExport');
    Route::post('/users/export-pdf', [UserController::class, 'batchExportToPdf'])->name('users.batchExportToPdf');
    Route::delete('/users/force-delete/{id}', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::get('/users/restore/{id}', [UserController::class, 'restore'])->name('users.restore');
    Route::post('/users/recovery-code', [UserController::class, 'sendRecover'])->name('users.sendRecover');
    Route::resource('/users', UserController::class)->except(['create']);

    //Invitation System
    Route::resource('/invitations', InvitationController::class)->only(['index', 'destroy']);
    Route::post('/invitations/{token}', [InvitationController::class, 'resend'])->name('invitations.resend');
    Route::post('process-invitation', [InvitationController::class, 'process'])->name('invitations.process');
    Route::post('/invitations-resends', [InvitationController::class, 'resendAll'])->name('invitations.resendAll');
    Route::post('/invitations-bulk-resend', [InvitationController::class, 'bulkResend'])->name('invitations.bulkResend');

    //Excel Report
    Route::controller(ExcelController::class)->prefix('reports')
        ->name('reports.')->group(function () {
            Route::get('/reports/sales-xlsx', 'generateSalesOrders')->name('sales-xlsx');
            Route::get('/reports/invoices-xlsx', 'generateInvoicesVariantTwo')->name('invoices-xlsx');
            Route::get('/reports/receipts-xlsx', 'generateReceipts')->name('receipts-xlsx');
            Route::get('/reports/others-xlsx', 'generateOthers')->name('others-xlsx');

            Route::get('/reports/bank-trans-xlsx', 'generateBankTrans')->name('transactions-xlsx');
            Route::get('/reports/fund-trans-xlsx', 'generateFundTrans')->name('fund-transactions-xlsx');
            Route::get('/reports/bank-accounts-xlsx', 'generateBankAccounts')->name('bank-accounts-xlsx');
        });

    //Multiple Upload
    // Route::get('/media-files/{folder}/{model}/{id}', [MediaController::class, 'index'])->name('media-files.index');
    // Route::post('/media-files/multiple/store/{folder}/{model}/{id}', [MediaController::class, 'multipleStore'])->name('media-files.multipleStore');
    // Route::get('/media-files/{uuid}/attachment', [MediaController::class, 'retrieve'])->name('media-files.retrieve');
    // Route::get('/media-files/{uuid}/attachment-img', [MediaController::class, 'retrieveImg'])->name('media-files.retrieveImg');

    Route::group(['prefix'=>'settings', 'middleware'=> ['type:deepend', 'auth', 'verified', 'caffeinated'], 'as'=>'settings.'], function () {
        Route::resource('perspectives', PerspectiveController::class)->except(['show', 'destroy']);
    });

    // Categories Tagging
    Route::view('category-tagging', 'deep.categories-tagging.category-tagging')->name('categ-tagging');
    Route::view('index/tagging', 'deep.categories-tagging.tagging')->name('index.tagging');
    Route::view('tags-playground', 'deep.categories-tagging.tag-playground')->name('tag.playground');
    Route::view('prf-print', 'portal.outflows.payment-requests.print')->name('prf.print');
});
