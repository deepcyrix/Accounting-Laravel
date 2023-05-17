<?php

namespace App\Http\Controllers\Account;

use App\Models\Device;
use App\Http\Controllers\Controller;
use DB;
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

        return view('account.core.security-setting')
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
        Device::where('user_id', auth()->id())
            ->where('id', '!=', Session::getId())
            ->delete();

        return redirect()->route('account.devices.index')
            ->with('success', 'All other device sessions removed successfully!');
    }
}
