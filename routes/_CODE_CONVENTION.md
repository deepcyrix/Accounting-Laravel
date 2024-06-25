# Code Convention
Standardized code convention of all route files in the `PROJECT_DIR/routes` directory

- Routes are spaced by their **contexts**
```php
// web.php
Route::get('artisan-commands', [ArtisanController::class, 'index'])
        ->name('artisan-commands.index');
Route::post('artisan-exec', [ArtisanController::class, 'execute'])
    ->name('artisan-commands.execute');
// Spacing
Route::post('/modules/batch-delete', [ModuleController::class, 'batchDelete'])->name('modules.batchDelete');
Route::resource('modules', ModuleController::class)->except(['create', 'show']);
// Spacing
Route::post('/verbs/batch-delete', [VerbController::class, 'batchDelete'])->name('verbs.batchDelete');
Route::resource('verbs', VerbController::class)->except(['create', 'show', 'edit']);
```

- If the `Route::group(options: [])` are longer than 120 characters. Separated it by their configuration.
```php
// Before
Route::group(['prefix' => 'core', 'middleware' => ['type:clientend', 'auth', 'verified'], 'as' => 'core.'], function () { ...

// After
Route::group([
    'prefix' => 'portal/outflows',
    'middleware' => ['type:clientend', 'auth', 'verified'],
    'as' => 'portal.',
], function () { ...
```

- When ordering the route endpoints order it by:
1. All the routes other than the [Laravel Route Resources](https://laravel.com/docs/11.x/controllers#shallow-nesting)
2. Laravel Route Resources
```php
Route::post('/permissions/refresh', [PermissionController::class, 'refresh'])->name('permissions.refresh'); // Not a laravel resource
Route::post('/permissions/batch-delete', [PermissionController::class, 'batchDelete'])->name('permissions.batchDelete'); // Not a laravel resource
Route::post('/permissions/fetch', [PermissionController::class, 'fetch'])->name('permissions.fetch'); // Not a laravel resource
Route::resource('/permissions', PermissionController::class); // Laravel resource route
```

- If the non-resource route is **more than 5 endpoints** and it is all called in a **same controller**, use the `Route::controller()` method.
```php
Route::controller(PettyCashVoucherController::class)
    ->prefix('petty-cash-vouchers')
    ->name('petty-cash-vouchers.')
    ->group(function () {
        Route::post('batch-delete', 'batchDelete')->name('batchDelete');
        Route::post('{cipher}/upload', 'upload')->name('upload');
        Route::post('{cipher}/approve', 'approve')->name('approve');
        Route::post('{cipher}/submit', 'submit')->name('submit');

        Route::get('archives', 'archives')->name('archives');
        Route::delete('force-delete/{id}', 'forceDelete')->name('forceDelete');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::post('batch-force-delete', 'batchForceDelete')->name('batchForceDelete');
        Route::post('batch-restore', 'batchRestore')->name('batchRestore');
        Route::post('export', 'export')->name('export');
    });
Route::resource('petty-cash-vouchers', PettyCashVoucherController::class);
```

- Ensure consistency around all the route files.
