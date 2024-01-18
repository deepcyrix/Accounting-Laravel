<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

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
