<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeedbackRequest;
use App\Jobs\SendEmailVerify;
use App\Models\Approvable;
use App\Models\Feedback;
use App\Models\Platform;
use App\Models\User;
use App\Models\UserPosition;
use App\Notifications\ChangeEmailNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function profile()
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Settings'],
            ['name' => 'My Account'],
        ];

        $bio = UserPosition::organizationWide()
            ->where('user_id', auser()->id)
            ->first();

        return view('account.profile', compact('breadcrumbs', 'bio'));
    }

    public function passwordChange()
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Settings'],
            ['name' => 'Change Password'],
        ];

        return view('account.password-change', compact('breadcrumbs'));
    }

    public function twoFactorAuth()
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Settings'],
            ['name' => 'Two-Factor Authentication'],
        ];

        return view('account.2fa', compact('breadcrumbs'));
    }

    public function smtp()
    {
        return view('account.core.smtp');
    }

    public function activityLogs()
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Logs'],
            ['name' => 'Account Activities'],
        ];

        return view('account.activities', compact('breadcrumbs'));
    }

    public function approvedEntries()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Logs'],
            ['name' => 'Approved Entries'],
        ];

        $user = User::with('approvables')
            ->findOrFail(auser()->id);

        return view('account.approved_entries', compact(
            'breadcrumbs',
        ));
    }

    public function reviewedEntries()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Logs'],
            ['name' => 'Reviewed Entries'],
        ];

        $user = User::with('approvables')
            ->findOrFail(auser()->id);

        return view('account.reviewed_entries', compact(
            'breadcrumbs',
        ));
    }

    public function recovery()
    {
        return view('auth.two-factor-auth.recovery-code');
    }

    public function feedback()
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Settings'],
            ['name' => 'Feedback'],
        ];

        $platform = Platform::whereAlias(config('app.platform_alias'))->first();
        $feedbacks = Feedback::query()
            ->wherePlatformId($platform->id)
            ->whereUserId(auser()->id)
            ->get();

        return view('account.feedback', compact('breadcrumbs', 'platform', 'feedbacks'));
    }

    public function feedbackStore(FeedbackRequest $request)
    {
        $data = $request->only(['rating', 'reason']);
        $data['platform_id'] = $request->input('platform');
        $data['organization_id'] = auser()->active_organization_id;
        $data['user_id'] = auser()->id;

        Feedback::query()->create($data);

        return redirect()->route('account.feedback')->withSuccess('Feedback added successfully');
    }

    public function feedbackUpdate(FeedbackRequest $request, Feedback $feedback)
    {
        $this->authorize('update', $feedback);

        $data = $request->only(['rating', 'reason']);
        $data['platform_id'] = $request->input('platform');
        $data['organization_id'] = auser()->active_organization_id;
        $data['user_id'] = auser()->id;

        $feedback->update($data);

        return redirect()->route('account.feedback')->withSuccess('Feedback updated successfully');
    }

    public function newEmailUpdate($oldEmail, $newEmail)
    {
        $decryptedOldEmail = decrypt($oldEmail);
        $decryptedNewEmail = decrypt($newEmail);
        $user = auser();
        if ($user->email != $decryptedOldEmail) {
            abort(404);
        }

        // $user->sendEmailVerificationNotification();
        // dispatch(new SendEmailVerify($decryptedNewEmail, $user->first_name));
        SendEmailVerify::dispatch($decryptedNewEmail, $user->first_name)->onConnection('redis')->onQueue('auth');
        $user->email = $decryptedNewEmail;
        $user->email_verified_at = null;
        $user->last_email_update_at = Carbon::now();
        $user->save();

        Notification::send($user, new ChangeEmailNotification($decryptedOldEmail, $decryptedNewEmail));

        return redirect()->route('account.profile')
            ->withSuccess('Successfully updated the account email!');
    }

    public function newEmailVerify($newEmail)
    {
        $user = auser();
        if ($user->email != decrypt($newEmail)) {
            abort(404);
        }

        $user->email_verified_at = Carbon::now();
        // $cooldownPeriodInMinutes = 30;
        // $lastUpdateTimestamp = $user->last_email_update_at;
        // $cooldownTimestamp = Carbon::parse($lastUpdateTimestamp)->addMinutes($cooldownPeriodInMinutes);
        // if ($cooldownTimestamp->isFuture()) {
        //     throw ValidationException::withMessages([
        //         'email' => 'You can update your email again after 30 minutes.',
        //     ]);
        // }

        // $emailUpdateLimit = 10;
        // $emailUpdatesCount = $user->email_updates_count;
        // if ($emailUpdatesCount >= $emailUpdateLimit) {
        //     throw ValidationException::withMessages([
        //         'email' => 'You have reached the maximum limit for email updates.',
        //     ]);
        // }

        // $user->email_updates_count++;
        $user->save();
        session()->forget('await_email');

        return redirect()->route('account.profile')
            ->withSuccess('Successfully verified the new account email!');
    }

    public function uploadAvatar(Request $request)
    {
        $validatedData = $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        $user = auser();
        $uuid = Str::uuid();
        if ($user->uuid) {
            $uuid = $user->uuid;
        }
        if (request()->hasFile('avatar')) {
            if ($user->avatar) {
                deleteSftpFile($user->avatar);
            }
            $file = request()->file('avatar');
            $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
            $filename = 'avatars/'.$basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $user->avatar = $path;
        }
        $user->save();

        return response()
            ->json([
                'success' => true,
                'path' => getSftpStaticFile($path),
                'message' => 'File uploaded successfully',
            ]);
    }
}
