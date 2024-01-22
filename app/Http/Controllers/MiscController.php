<?php

namespace App\Http\Controllers;

use App\Models\User;

class MiscController extends Controller
{
    public function mentionFeeds()
    {
        $users = User::all();

        return response()->json([
            'data' => $users,
        ]);
    }
}
