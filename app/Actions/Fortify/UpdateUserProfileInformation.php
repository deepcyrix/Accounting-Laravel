<?php

namespace App\Actions\Fortify;

use App\Jobs\SendEmailUpdate;
use App\Jobs\SendEmailUpdateConfirmation;
use App\Models\UserPosition;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  mixed  $user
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
            'bio' => ['nullable', 'string', 'max:60'],
        ])->validate();

        if ($input['email'] !== $user->email) {
            // dispatch(new SendEmailUpdateConfirmation($user->email, $input['email'], $user->first_name));
            SendEmailUpdateConfirmation::dispatch($user->email, $input['email'], $user->first_name)
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_auth');
            session(['await_email' => $input['email']]);
        }

        $fieldsToUpdate = [
            'first_name', 'middle_name', 'last_name', 'suffix',
            'birthday', 'phone',
        ];
        foreach ($fieldsToUpdate as $field) {
            if (isset($input[$field])) {
                $user->$field = $input[$field];
            }
        }
        $user->save();

        if ($input['bio']) {
            UserPosition::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'organization_id' => $user->active_organization_id,
                ],
            [
                'user_id' => $user->id,
                'organization_id' => $user->active_organization_id,
                'position' => $input['bio'],
            ]);
        }

        session()->flash('success', 'Successfully updated the profile!');
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  mixed  $user
     * @return void
     */
    protected function updateVerifiedUser($user, array $input)
    {
        // dispatch(new SendEmailUpdate($user->email, $input['email']));
        SendEmailUpdate::dispatch($user->email, $input['email'])
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_auth');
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
