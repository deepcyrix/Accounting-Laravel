<?php

use App\Http\Controllers\Account\DeviceController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\CacheController;
use App\Http\Controllers\Core\MediaController;
use App\Http\Controllers\Deep\InvitationController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', 'login');

Route::get('/reset-cache', [CacheController::class, 'resetCache'])
    ->name('cache.reset')
    ->middleware(['auth', 'verified']);

Route::get('new-email-confirm/{old}/{new}', [ProfileController::class, 'newEmailUpdate'])
    ->name('newEmail.confirm')->middleware(['auth']);
Route::get('new-email-verify/{new}', [ProfileController::class, 'newEmailVerify'])
    ->name('newEmail.verify')->middleware('auth');

Route::get('/email-received', [ForgotPasswordController::class, 'received'])->name('password.email-received');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
Route::get('/email-changed', [ForgotPasswordController::class, 'changed'])->name('password.changed');

Route::get('/two-factor-recovery', [ProfileController::class, 'recovery'])->name('twofactor.recovery');

Route::get('invitations/accept/{token}', [InvitationController::class, 'accept'])->name('invitations.accept');
Route::post('invitations/complete', [InvitationController::class, 'complete'])->name('invitations.complete');

Route::group(['prefix' => 'policies', 'as' => 'policies.'], function () {
    Route::view('data-privacy', 'pages.policies.data-privacy')->name('data-privacy');
    Route::view('terms-conditions', 'pages.policies.terms-conditions')->name('terms-conditions');
    Route::view('cookie-policy', 'pages.policies.cookie-policy')->name('cookie-policy');
    Route::view('data-retention-policy', 'pages.policies.data-retention-policy')->name('data-retention-policy');
    Route::view('security-policy', 'pages.policies.security-policy')->name('security-policy');
});

//account settings for both deepend and clientend
Route::group(['prefix' => 'account', 'as' => 'account.', 'middleware' => ['auth', 'verified']], function () {
    Route::get('/settings/profile', [ProfileController::class, 'profile'])
        ->middleware('guide:acc-settings/account-profile')
        ->name('profile');
    Route::prefix('security')
        ->middleware('guide:acc-settings/security')
        ->group(function(){
            Route::get('/settings/password-change', [ProfileController::class, 'passwordChange'])->name('password-change');
            Route::get('/settings/2fa', [ProfileController::class, 'twoFactorAuth'])->name('2fa');
            Route::get('devices/logged-in-devices', [DeviceController::class, 'index'])
                ->name('devices.index');
        });
    Route::get('/settings/smtp', [ProfileController::class, 'smtp'])->name('smtp');
    Route::post('/settings/avatar-upload', [ProfileController::class, 'uploadAvatar'])->name('uploadAvatar');
    Route::get('feedback', [ProfileController::class, 'feedback'])->name('feedback');
    Route::post('feedback', [ProfileController::class, 'feedbackStore'])->name('feedback.store');
    Route::put('feedback/{feedback}', [ProfileController::class, 'feedbackUpdate'])->name('feedback.update');

    //Activity Log
    Route::get('/settings/activity-logs', [ProfileController::class, 'activityLogs'])->name('activityLogs');
    Route::get('/logs/approved-entries', [ProfileController::class, 'approvedEntries'])->name('approvedEntries');
    Route::get('/logs/reviewed-entries', [ProfileController::class, 'reviewedEntries'])->name('reviewedEntries');

    // Export routes - ADD THESE
    Route::post('/logs/approved-entries/export', [ProfileController::class, 'exportApprovedEntries'])->name('approvedEntries.export');
    Route::post('/logs/reviewed-entries/export', [ProfileController::class, 'exportReviewedEntries'])->name('reviewedEntries.export');

    Route::post('devices/logout/all', [DeviceController::class, 'logoutAllDevices'])
        ->name('devices.logoutAll');
    Route::get('devices/logout/{device_id}', [DeviceController::class, 'logoutDevice'])
        ->name('devices.logoutDevice');

    // Notifications
    Route::post('/mark-read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications');
});

//Public link of the Media
Route::group(['prefix' => 'public', 'as' => 'public.'], function () {
    Route::controller(MediaController::class)
        ->prefix('/media-files')
        ->name('media-files.')
        ->group(function () {
            Route::get('/{uuid}/attachment', 'retrieve')->name('retrieve');
            Route::get('/{uuid}/attachment-img', 'retrieveImg')->name('retrieveImg');
        });
});

Route::view('/coming-soon', 'pages.coming-soon')->middleware('auth','verified')->name('coming-soon');
