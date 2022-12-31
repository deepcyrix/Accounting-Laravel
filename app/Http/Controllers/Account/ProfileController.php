<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function profile()
    {
        $destinations = [
            'deepend' => 'account.deep.profile',
            'clientend' => 'account.portal.profile',
        ];

        return view($destinations[auser()->type]);
    }

    public function passwordChange()
    {
        $destinations = [
            'deepend' => 'account.deep.password-change',
            'clientend' => 'account.portal.password-change',
        ];

        return view($destinations[auser()->type]);
    }

    public function twoFactorAuth()
    {
        $destinations = [
            'deepend' => 'account.deep.2fa',
            'clientend' => 'account.portal.2fa',
        ];

        return view($destinations[auser()->type]);
    }

    public function smtp()
    {
        return view('account.core.smtp');
    }
}
