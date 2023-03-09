<?php

// Route::get('/login-deep', function () {
//     // Auth::login(\App\Models\User::factory()->create());
//     $user = \App\Models\User::find(1);
//     Auth::login($user);
// });

Route::get('/login', function () {
    $user = \App\Models\User::find(1);
    Auth::login($user);
});

Route::get('/create', function () {
    $modelClass = 'App\Models\\' . request('model');

    return $modelClass::factory()->create();
});
