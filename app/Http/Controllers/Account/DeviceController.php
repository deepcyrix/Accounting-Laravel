<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Session;

class DeviceController extends Controller
{
    /**
     * Display a listing of the currently logged in devices.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $devices = Device::where('user_id', auth()->id())->latest()->get();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Account Settings'],
            ['name' => 'Security Setting'],
        ];

        return view('account.core.security-setting', compact('breadcrumbs'))
            ->with('devices', $devices)
            ->with('current_session_id', Session::getId());
    }

    /**
     * Logout a session based on session id.
     *
     * @return \Illuminate\Http\Response
     */
    public function logoutDevice(Request $request, Device $device)
    {
        $device->delete();

        return redirect()->route('account.devices.index')
            ->with('success', 'Device session removed successfully!');
    }

    /**
     * Logouts a user from all other devices except the current one.
     *
     * @return \Illuminate\Http\Response
     */
    public function logoutAllDevices(Request $request)
    {
        $request->validate(['password' => 'required']);

        if (! Hash::check($request->input('password'), auth()->user()->getAuthPassword())) {
            return redirect()
                ->route('account.devices.index')
                ->withErrors('Password does not match');
        }

        $devices = Device::where('user_id', auth()->id())
            ->where('id', '!=', Session::getId())
            ->get();

        $devices->map(fn ($d) => $d->delete());

        Auth::logoutOtherDevices($request->input('password'));

        return redirect()->route('account.devices.index')
            ->with('success', 'All other device sessions removed successfully!');
    }
}
