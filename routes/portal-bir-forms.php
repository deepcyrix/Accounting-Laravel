<?php

use App\Http\Controllers\BirForms\BirForm2307Controller;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/bir-forms',
    'middleware' => ['type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::controller(BirForm2307Controller::class)
        ->name('bir-forms.')
        ->prefix('form-2307')
        ->group(function() {
            // GET METHOD
            Route::get('/', 'index')
                ->middleware('guide:bir-forms/bir-2307')
                ->name('form-2307');
            Route::get('consolidated', 'consolidatedTable')->name('consolidated');
            Route::get('generated', 'generatedTable')->name('generated');
            Route::get('filtered-ids', 'filteredIds')->name('filtered-ids');
            Route::get('generated-ids', 'generatedIds')->name('generated-ids');
            Route::get('generate/preview', 'generatePreview')->name('generate-preview');

            Route::post('move', 'moveVouchers')->name('move');
            Route::post('move-back', 'moveBackVouchers')->name('move-back');
            Route::post('generate', 'generate')->name('generate');
        });
});