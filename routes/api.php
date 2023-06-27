<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WorldController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('api/docs', function () {
    return view('vendor.l5-swagger.index');
});

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('auth:sanctum')
    ->get('/user', function (Request $request) {
        return $request->user();
    })
    ->name('api.user');

Route::name('api.')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);
        Route::apiResource('users', UserController::class);
    });

    Route::get('world', [WorldController::class, 'index'])->name('api.world');
Route::get('world/countries', [WorldController::class, 'countries'])->name('api.world.countries');
Route::get('world/countries/{country}/states', [WorldController::class, 'stateByCountry'])->name('api.world.states');
Route::get('word/countries/{country}/states/{state}/cities', [WorldController::class, 'cityByStateAndCountry'])->name('api.world.cities');
