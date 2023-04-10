<?php

namespace App\Http\Controllers;

use App\Models\Inflows\ServiceItem;
use App\Models\Timezone;
use App\Models\User;
use Illuminate\Http\Request;

class MiscController extends Controller
{
    public function addTimezone(Request $request)
    {
        $timezone = Timezone::find($request->timezone);
        $timezone->users()->sync(auth()->user()->id);

        session()->flash('success', 'Timezone of the Client has been added!');

        return redirect()->back();
    }

    public function removeTimezone(Request $request)
    {
        $timezone = Timezone::find($request->timezone);
        $timezone->users()->detach(auth()->user()->id);

        return response()->json(['success'=>true]);
    }

    public function mentionFeeds()
    {
        $users = User::all();

        return response()->json([
            'data' => $users,
        ]);
    }

    public function getServiceItems()
    {
        $serviceItems = ServiceItem::organizationWide()->incVat()->get();

        return response()->json($serviceItems);
    }
}
