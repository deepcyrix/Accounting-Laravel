<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class SecurePassword implements Rule
{
    public function passes($attribute, $value)
    {
        // Check for at least one uppercase letter
        if (! preg_match('/[A-Z]/', $value)) {
            return false;
        }

        // Check for at least one lowercase letter
        if (! preg_match('/[a-z]/', $value)) {
            return false;
        }

        // Check for at least one special character
        if (! preg_match('/[^A-Za-z0-9]/', $value)) {
            return false;
        }

        // Check for at least one number
        if (! preg_match('/[0-9]/', $value)) {
            return false;
        }

        return true;
    }

    public function message()
    {
        return 'The :attribute must contain at least one uppercase letter, one lowercase letter, one special character, and one number.';
    }
}
