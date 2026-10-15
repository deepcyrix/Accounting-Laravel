<?php

use App\Http\Controllers\BirForms\BirForm2307Controller;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'portal/bir-forms',
    'middleware' => ['type:deepend,clientend,backoffice', 'auth', 'verified'],
    'as' => 'portal.',
], function () {
    Route::get('form-2307', [BirForm2307Controller::class, 'index'])
        ->name('bir-forms.form-2307');
    Route::post('form-2307/move', [BirForm2307Controller::class, 'moveVouchers'])
        ->name('bir-forms.move');
    Route::post('form-2307/move-back', [BirForm2307Controller::class, 'moveBackVouchers'])
        ->name('bir-forms.move-back');
    Route::get('form-2307/consolidated', [BirForm2307Controller::class, 'consolidatedTable'])
        ->name('bir-forms.consolidated');
    Route::get('form-2307/generated', [BirForm2307Controller::class, 'generatedTable'])
        ->name('bir-forms.generated');
    Route::get('form-2307/filtered-ids', [BirForm2307Controller::class, 'filteredIds'])
        ->name('bir-forms.filtered-ids');
    Route::get('form-2307/generated-ids', [BirForm2307Controller::class, 'generatedIds'])
        ->name('bir-forms.generated-ids');
    Route::get('form-2307/generate/preview', [BirForm2307Controller::class, 'generatePreview'])
        ->name('bir-forms.generate-preview');
    Route::post('form-2307/generate', [BirForm2307Controller::class, 'generate'])
        ->name('bir-forms.generate');
});
