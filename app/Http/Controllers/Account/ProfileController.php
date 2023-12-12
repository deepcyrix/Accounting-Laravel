<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

    public function feedback()
    {
        return view('account.feedback');
    }

    public function uploadAvatar(Request $request)
    {
        $validatedData = $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        $user = auser();
        $uuid = Str::uuid();
        if ($user->uuid) {
            $uuid = $user->uuid;
        }
        if (request()->hasFile('avatar')) {
            if ($user->avatar) {
                deleteSftpFile($user->avatar);
            }
            $file = request()->file('avatar');
            $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
            $filename = 'avatars/' . $basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $user->avatar = $path;
        }
        $user->save();

        return response()
            ->json([
                'success' => true,
                'path' => getSftpFile($path),
                'message' => 'File uploaded successfully',
            ]);
    }
}
