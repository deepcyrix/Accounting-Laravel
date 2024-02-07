<?php

namespace App\Actions\Fortify;

use App\Rules\SecurePassword;
use Infinitypaul\LaravelPasswordHistoryValidation\Rules\NotFromPasswordHistory;
use Laravel\Fortify\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array
     */
    protected function passwordRules()
    {
        return [
            'required', 
            'string',
            new Password, 
            'confirmed',
            'min:8',
            new SecurePassword,
        ];
    }

    protected function passwordNoConfirmRules()
    {
        return [
            'required', 
            'string',
            new Password,
            'min:8',
            new SecurePassword,
        ];
    }

    protected function changePasswordRules($user)
    {
        return [
            'required',
            'string', 
            new Password, 
            new NotFromPasswordHistory($user), 
            'confirmed',
            new SecurePassword,
        ];
    }
}
