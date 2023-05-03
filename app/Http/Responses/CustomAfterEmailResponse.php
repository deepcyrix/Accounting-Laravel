<?php

namespace App\Http\Responses;

use Illuminate\Http\Response;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;

class CustomAfterEmailResponse implements SuccessfulPasswordResetLinkRequestResponse
{
    public function toResponse($request)
    {
        //return redirect()->route('password.email-received');
        $email = $request->input('email');
        $url = route('password.email-received', [
            'email' => $email
        ]);

        return redirect()->to($url);
    }
}