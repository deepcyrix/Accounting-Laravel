<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LockScreenController extends Controller
{
    public function lock(Request $request)
    {
        $url = $request->input('url');
        session()->put('locked', true);

        if ($url) {
            session()->put('url.intended', $url);
        }

        if (!$url) {
            $url = route(userSide() . '.home');
        }

        return view('auth.lock-screen', compact('url'));
    }

    public function unlock(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'url' => 'required|string',
        ]);

        if (auth()->attempt(['email' => auth()->user()->email, 'password' => $request->password])) {
            session()->forget('locked');

            return redirect()->intended(session()->pull('url.intended'));
        }

        return redirect()->back()->withErrors([
            'password' => 'Incorrect password',
        ]);
    }
}
