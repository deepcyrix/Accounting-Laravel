<?php

namespace App\Http\Responses;

use Illuminate\Http\Response;
use Laravel\Fortify\Contracts\PasswordResetResponse;

class CustomPasswordResetResponse implements PasswordResetResponse
{
    public function toResponse($request)
    {
        $email = $request->input('email');
        $url = route('password.changed', [
            'email' => $email
        ]);

        return redirect()->to($url);
    }
}