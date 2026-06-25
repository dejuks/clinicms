<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | show all notifications
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $notifications = Notification::where(
            'user_id',
            auth()->id()
        )
            ->latest()
            ->paginate(20);

        return view(
            'notifications.index',
            compact('notifications')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | mark as read
    |--------------------------------------------------------------------------
    */

    public function markRead($id)
    {
        $notification = Notification::where(
            'user_id',
            auth()->id()
        )->findOrFail($id);

        $notification->update([
            'is_read' => true
        ]);

        return back();
    }

}
