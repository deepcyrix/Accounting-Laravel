<?php

namespace App\Actions\Fortify;

use App\Jobs\SendWelcomeEmail;
use App\Models\Client;
use App\Models\Invitation;
use App\Models\User;
// use App\Notifications\NewUserNotification;
// use App\Notifications\WelcomeNotification;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */
    public function create(array $input)
    {
        Validator::make($input, [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
                Rule::exists('mysql2.invitations')->where(function ($query) use ($input) {
                    return $query->where('email', $input['email']);
                }),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        $invite = Invitation::where('email', $input['email'])->first();

        $user = User::create([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'organization_id' => $invite->organization_id,
            'confirmation_code' => md5(uniqid(mt_rand(), true)),
            'confirmed' => true,
        ]);

        $uuid = Str::uuid();
        $user->uuid = $uuid;
        $user->save();
        $user->assignRole($invite->role);

        if ($invite->organization_id) {
            $user->type = 'clientend';
            $user->save();
            // $client = Client::find($invite->client_id);
            // $client->users()->attach($user->id);
        }

        $invite->delete();

        // $recipients = User::role(['Administrator','CEO','Manager'])->get();
        // Notification::send($recipients, new NewUserNotification($user));

        //job
        // dispatch(new SendWelcomeEmail($user->email, $user));
        //Notif
        // Notification::send($user, new WelcomeNotification($user));

        return $user;
    }
}
