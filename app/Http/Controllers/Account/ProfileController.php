<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Str;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('account.profile');
    }

    public function passwordChange()
    {
        return view('account.password-change');
    }

    public function twoFactorAuth()
    {
        return view('account.2fa');
    }

    public function smtp()
    {
        return view('account.core.smtp');
    }

    public function activityLogs()
    {
        return view('account.activities');
    }

    public function recovery()
    {
        return view('auth.two-factor-auth.recovery-code');
    }

    public function uploadAvatar(Request $request)
    {
        $validatedData = $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        // dd($request);

        $user = auser();
        $uuid = Str::uuid();
        if ($user->uuid) {
            $uuid = $user->uuid;
        }
        if (request()->hasFile('avatar')) {
            if ($user->avatar) {
                deleteLocalFile($user->avatar);
            }
            $file = request()->file('avatar');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('avatars', $path, 'public');
            $user->avatar = $path;
        }
        $user->save();

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }
}
