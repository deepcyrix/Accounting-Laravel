<?php

// Route::get('/login-deep', function () {
//     // Auth::login(\App\Models\User::factory()->create());
//     $user = \App\Models\User::find(1);
//     Auth::login($user);
// });

use App\Contracts\Compressable;
use App\Facades\Compressor;
use App\Mail\EmailUpdate;
use App\Mail\Enabled2FA;
use App\Mail\PasswordUpdate;
use App\Models\Permission;
use App\Policies\BankAccountPolicy;
use App\Policies\BankTransactionPolicy;
use App\Policies\CashPositionPolicy;
use App\Policies\CustodianPolicy;
use App\Policies\FundAccountPolicy;
use App\Policies\FundTransactionPolicy;
use App\Policies\RollingCashPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

Route::get('/login-deep', function () {
    $user = \App\Models\User::find(1);
    Auth::login($user);
});

Route::get('/login-portal', function () {
    $user = \App\Models\User::find(2);
    Auth::login($user);
});

Route::get('/policies', function () {
    $VERB_ALL = 0;
    $policies = [
        ['class' => BankAccountPolicy::class,       'module' => 'bankaccounts',         'verb' => $VERB_ALL],
        ['class' => BankTransactionPolicy::class,   'module' => 'banktransactions',     'verb' => $VERB_ALL],
        ['class' => CustodianPolicy::class,         'module' => 'custodians',           'verb' => $VERB_ALL],
        ['class' => FundAccountPolicy::class,       'module' => 'fundaccounts',         'verb' => $VERB_ALL],
        ['class' => FundTransactionPolicy::class,   'module' => 'fundtransactions',     'verb' => $VERB_ALL],
        ['class' => CashPositionPolicy::class,      'module' => 'cashpositions',        'verb' => $VERB_ALL],
        ['class' => RollingCashPolicy::class,       'module' => 'rollingcashforecasts', 'verb' => $VERB_ALL],
    ];

    $listedVerbs = [
        'list',
        'view',
        'create',
        'update',
        'delete',
        'restore',
        'permanent-delete',
        'import',
        'export',
        'batch-delete',
        'batch-restore',
        'batch-permanent-delete',
    ];

    $listedMethods = [
        'list' => 'viewAny',
        'view' => 'view',
        'create' => 'create',
        'update' => 'update',
        'delete' => 'delete',
        'restore' => 'restore',
        'permanent-delete' => 'forceDelete',
        'import' => 'import',
        'export' => 'export',
        'batch-delete' => 'deleteAny',
        'batch-restore' => 'restoreAny',
        'batch-permanent-delete' => 'forceDeleteAny',
    ];

    $hasError = false;
    foreach ($policies as $policy) {
        $module = $policy['module'];
        $class = $policy['class'];
        $verbs = $policy['verb'] ?: $listedVerbs;

        foreach ($verbs as $verb) {
            $permission = "{$verb} {$module}";

            if (!Permission::where('name', $permission)->exists()) {
                dump("{$permission} permission does not exist");
                $hasError = true;
            }

            if (!method_exists($class, $listedMethods[$verb])) {
                dump("{$class} does not have a method {$listedMethods[$verb]}");
            }
        }
    }

    if (!$hasError) {
        dump('All listed permissions exists');
    }
});

Route::get('compression', function () {
    $from = Storage::disk('attachments')->path('10mb.svg');

    Compressor::compress($from, $from . '.png');

    dump('done');
});

// class _testingx implements Compressable
// {
//     public function compress($from, $to = null): bool
//     {
//         Image::make($from)->save($to ?? $from, 60);

//         return true;
//     }
// }

Route::get('/mail', function () {
    return new Enabled2FA();
});
