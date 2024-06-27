<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {

        $unread_notifications = auser()->notificationsOver()
            ->organizationWide()
            ->where('read_at', null)
            ->count();

        return view('pages.notifications', compact('unread_notifications'));
    }

    public function markRead(Request $request)
    {
        auth()->user()
            ->unreadNotifications
            ->when($request->id, function ($query) use ($request) {
                return $query->where('id', $request->id);
            })
            ->markAsRead();

        return response()->noContent();
    }
}
