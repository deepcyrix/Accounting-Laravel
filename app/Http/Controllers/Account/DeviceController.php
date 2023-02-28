<?php

namespace App\Http\Controllers\Account;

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
        $devices = DB::table('sessions')
            ->where('user_id', auser()->id)
            ->get()->reverse();

        $destinations = [
            'deepend' => 'account.devices.deepend',
            'clientend' => 'account.devices.clientend',
        ];

        //return view($destinations[auser()->type])
        return view('account.core.security-setting')
            ->with('devices', $devices)
            ->with('current_session_id', Session::getId());
    }

    /**
     * Logout a session based on session id.
     *
     * @return \Illuminate\Http\Response
     */
    public function logoutDevice(Request $request, $device_id)
    {
        DB::table('sessions')
            ->where('id', $device_id)->delete();

        $routes = [
            'deepend' => 'deep.account.devices',
            'clientend' => 'portal.account.devices',
        ];

        //redirect()->route($routes[auser()->type])
        return redirect()->route('account.devices.index')
            ->with('Device session removed successfully!');
    }

    /**
     * Logouts a user from all other devices except the current one.
     *
     * @return \Illuminate\Http\Response
     */
    public function logoutAllDevices(Request $request)
    {
        DB::table('sessions')
            ->where('user_id', auser()->id)
            ->where('id', '!=', Session::getId())->delete();

        $routes = [
            'deepend' => 'deep.account.devices',
            'clientend' => 'portal.account.devices',
        ];

        //redirect()->route($routes[auser()->type])
        return redirect()->route('account.devices.index')
            ->with('All other device sessions removed successfully!');
    }
}
