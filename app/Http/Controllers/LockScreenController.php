<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LockScreenController extends Controller
{
    public function lock(Request $request)
    {
        $url = $request->input('url');
        \Session::put('locked', true);
        if ($url) {
            \Session::put('url.intended', $url);
        }
        if (!$url) {
            $url = route(userSide() . '.home');
        }
        //$url = url()->previous();
        return view('auth.lock-screen', compact('url'));
    }

    public function unlock(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'url' => 'required|string',
        ]);

        if (auth()->attempt(['email' => auth()->user()->email, 'password' => $request->password])) {
            \Session::forget('locked');
            //return redirect()->intended($request->input('url', route(userSide() . '.home')))->withSuccess('Screen unlocked!');
            return redirect()->intended(session()->pull('url.intended'))->withSuccess('Screen unlocked!');
        }

        return redirect()->back()->withErrors([
            'password' => 'Incorrect password',
        ]);
    }
}
