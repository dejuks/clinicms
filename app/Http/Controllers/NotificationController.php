<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | All notifications (filter: all / unread)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->when($request->filter === 'unread', fn ($q) => $q->where('is_read', 0))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $unreadTotal = Notification::where('user_id', auth()->id())->where('is_read', 0)->count();

        return view('notifications.index', compact('notifications', 'unreadTotal'));
    }

    /*
    |--------------------------------------------------------------------------
    | Open one notification: mark it read and go to its page
    |--------------------------------------------------------------------------
    */
    public function markRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);

        $notification->update(['is_read' => true]);

        // go straight to the record (lab result, patient, request...), not a list
        $target = \App\Support\NotificationLink::resolve($notification);

        if ($target) {
            return redirect($target);
        }

        return redirect()->route('notifications.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Mark all as read
    |--------------------------------------------------------------------------
    */
    public function markAllRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', 0)
            ->update(['is_read' => 1, 'updated_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete read notifications (clean up the list)
    |--------------------------------------------------------------------------
    */
    public function clearRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', 1)
            ->delete();

        return back()->with('success', 'Read notifications deleted.');
    }

    /*
    |--------------------------------------------------------------------------
    | Small JSON for the bell (auto refresh)
    |--------------------------------------------------------------------------
    */
    public function unreadCount(Request $request)
    {
        $userId = auth()->id();
        $after = (int) $request->query('after', 0);

        // notifications that arrived after the newest one this page already knew about
        $new = Notification::where('user_id', $userId)
            ->where('is_read', 0)
            ->where('id', '>', $after)
            ->latest('id')
            ->take(5)
            ->get();

        return response()->json([
            'count' => Notification::where('user_id', $userId)->where('is_read', 0)->count(),
            'latest_id' => (int) (Notification::where('user_id', $userId)->max('id') ?? 0),
            'new' => $new->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'text' => \App\Support\NotificationLink::text($n),
                'url' => route('notifications.read', $n->id),
            ])->values(),
        ]);
    }
}
