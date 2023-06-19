<?php

namespace App\Actions\Fortify;

use App\Jobs\SendEmailUpdate;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  mixed  $user
     * @param  array  $input
     * @return void
     */
    public function update($user, array $input)
    {
        Validator::make($input, [
            'first_name' => ['required', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'suffix' => ['nullable', 'string', 'max:10'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('mysql2.users')->ignore($user->id),
            ],
            'birthday' => ['nullable'],
            'phone' => ['nullable'],
            'bio' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'mimes:jpg,jpeg,png', 'max:800'],
        ])->validate();

        if ($input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            // $this->updateVerifiedUser($user, $input);
            // Implement additional security measures for email updates
            // $cooldownPeriodInMinutes = 60;
            // $lastUpdateTimestamp = $user->last_email_update_at;
            // $cooldownTimestamp = Carbon::parse($lastUpdateTimestamp)->addMinutes($cooldownPeriodInMinutes);
            // if ($cooldownTimestamp->isFuture()) {
            //     throw ValidationException::withMessages([
            //         'email' => 'You can update your email again after the cooldown period.',
            //     ]);
            // }

            // $emailUpdateLimit = 10;
            // $emailUpdatesCount = $user->email_updates_count;
            // if ($emailUpdatesCount >= $emailUpdateLimit) {
            //     throw ValidationException::withMessages([
            //         'email' => 'You have reached the maximum limit for email updates.',
            //     ]);
            // }

            $this->updateVerifiedUser($user, $input);
            $user->email_updates_count++;
            $user->save();
        } else {
            $user->forceFill([
                'first_name' => $input['first_name'],
                'middle_name' => $input['middle_name'],
                'last_name' => $input['last_name'],
                'suffix' => $input['suffix'],
                'email' => $input['email'],
                'birthday' => $input['birthday'],
                'phone' => $input['phone'],
                'bio' => $input['bio'],
                'avatar' => $user->avatar,
            ])->save();
            session()->flash('success', 'Successfully updated the profile!');
        }
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  mixed  $user
     * @param  array  $input
     * @return void
     */
    protected function updateVerifiedUser($user, array $input)
    {
        dispatch(new SendEmailUpdate($user->email, $input['email']));
        $user->forceFill([
            'first_name' => $input['first_name'],
            'middle_name' => $input['middle_name'],
            'last_name' => $input['last_name'],
            'suffix' => $input['suffix'],
            'email' => $input['email'],
            'birthday' => $input['birthday'],
            'phone' => $input['phone'],
            'bio' => $input['bio'],
            'avatar' => $user->avatar,
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
