<?php

use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\CompanyController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'portal', 'middleware'=> ['type:clientend',
'auth', 'verified', 'caffeinated', ], 'as'=>'portal.'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/company', [CompanyController::class, 'index'])->name('company');
});
