<?php

namespace App\Http\Controllers\Account;

use Laravel\Fortify\Http\Controllers\UpdateEmailController as FortifyUpdateEmailController;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UpdateEmailController extends FortifyUpdateEmailController
{
    /**
     * Update the user's email address.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateEmail(Request $request)
    {
        $cooldownPeriodInHours = 8; // Set the cooldown period in hours

        $user = $request->user();

        // Check if the cooldown period has passed since the last email update
        if ($user->last_email_update && $user->last_email_update->diffInHours(Carbon::now()) < $cooldownPeriodInHours) {
            return redirect()->back()->withErrors('You can update your email only once every ' . $cooldownPeriodInHours . ' hours.');
        }

        // Call the parent updateEmail() method to handle the email update
        return parent::updateEmail($request);
    }
}

