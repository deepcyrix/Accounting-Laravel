<?php

namespace App\Actions\Fortify;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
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
            'last_name' => ['required', 'string', 'max:50'],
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

        if (request()->hasFile('avatar')) {
            if ($user->avatar != null) {
                if (Storage::disk('avatars')->exists($user->avatar)) {
                    Storage::disk('avatars')->delete($user->avatar);
                }
            }
            $file = request()->file('avatar');
            $filename = str_replace(' ', '_', $user->uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->avatar->storeAs('avatars', $path);
            $user->avatar = $path;
        }

        if ($input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $user->forceFill([
                'first_name' => $input['first_name'],
                'last_name' => $input['last_name'],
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
        $user->forceFill([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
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
