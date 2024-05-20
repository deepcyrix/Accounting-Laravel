<?php

namespace App\Http\Middleware;

use Illuminate\Session\Middleware\StartSession;

class CustomStartSession extends StartSession
{
    protected function storeCurrentUrl($request, $session)
    {
        parent::storeCurrentUrl($request, $session);

        // Create a new Device entry
        // if (auth()->check()) {
        //     $device = \App\Models\Device::createFromRequest($request);
        //     // You can perform additional operations with the newly created Device entry if needed
        // }
    }
}
