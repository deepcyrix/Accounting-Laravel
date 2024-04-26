<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications->filter(function ($notification) {
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        });

        $unread_notifications = auth()->user()->unreadNotifications->filter(function ($notification) {
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        });

        return view('pages.notifications', compact('notifications', 'unread_notifications'));
    }

    public function markRead(Request $request)
    {
        // auth()->user()
        // ->unreadNotifications
        // ->when($request->id, function ($query) use ($request) {
        //     return $query->where('id', $request->id);
        // })
        // ->markAsRead();

        // return response()->noContent();
    }
}
