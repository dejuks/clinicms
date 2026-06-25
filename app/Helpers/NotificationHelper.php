<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationHelper
{
    /*
    |--------------------------------------------------------------------------
    | Send notification to role
    |--------------------------------------------------------------------------
    */
    public static function sendToRole($roleName, $title, $message, $url = null)
    {
        $users = User::whereHas('role', function ($query) use ($roleName) {
            $query->where('name', $roleName);
        })->pluck('id');

        if ($users->isEmpty()) {
            return;
        }

        $now = now();

        $data = $users->map(function ($userId) use ($title, $message, $url, $now) {
            return [
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'url' => $url,
                'is_read' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->toArray();

        Notification::insert($data);
    }

    /*
    |--------------------------------------------------------------------------
    | Send notification to single user
    |--------------------------------------------------------------------------
    */
    public static function sendToUser($userId, $title, $message, $url = null)
    {
        if (!$userId) return;

        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'is_read' => 0,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Mark notification as read
    |--------------------------------------------------------------------------
    */
    public static function markAsRead($id)
    {
        $userId = Auth::id();

        if (!$userId) {
            return false;
        }

        return Notification::where('id', $id)
            ->where('user_id', $userId)
            ->update([
                'is_read' => 1
            ]);
    }
}
