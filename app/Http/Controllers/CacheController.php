<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CacheController extends Controller
{
    public function resetCache()
    {
        Cache::flush();
        return redirect()
            ->route(userSide().'.home')
            ->withSuccess('Cache has been reset.');
    }
}
