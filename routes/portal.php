<?php

use App\Http\Controllers\Portal\CompanyController;
use App\Http\Controllers\Portal\HomeController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/company', [CompanyController::class, 'index'])->name('company');
    Route::get('/company/{cipher}/activate', [CompanyController::class, 'activate'])->name('company.activate');
    Route::get('/company/{uuid}/logo', [CompanyController::class, 'retrieve'])->name('logo.retrieve');
    Route::get('/company/{uuid}/icon', [CompanyController::class, 'retrieveIcon'])->name('icon.retrieve');
});
