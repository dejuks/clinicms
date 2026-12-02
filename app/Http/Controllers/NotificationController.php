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

        // only follow links that point to this application
        $url = (string) $notification->url;
        $host = parse_url($url, PHP_URL_HOST);

        if ($url !== '' && ($host === null || $host === request()->getHost())) {
            $path = (parse_url($url, PHP_URL_PATH) ?: '/')
                . (parse_url($url, PHP_URL_QUERY) ? '?' . parse_url($url, PHP_URL_QUERY) : '');

            return redirect($path);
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
    public function unreadCount()
    {
        return response()->json([
            'count' => Notification::where('user_id', auth()->id())->where('is_read', 0)->count(),
        ]);
    }
}
