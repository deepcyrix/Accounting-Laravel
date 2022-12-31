<?php

namespace App\Actions\Fortify;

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
        return ['required', 'string', new Password, 'confirmed'];
    }

    protected function changePasswordRules($user)
    {
        return ['required', 'string', new Password, new NotFromPasswordHistory($user), 'confirmed'];
    }
}
