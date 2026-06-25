<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrap();

        View::composer('*', function ($view) {

            if (auth()->check()) {

                $userId = auth()->id();

                /*
                |--------------------------------------------------------------------------
                | ONLY UNREAD NOTIFICATIONS (IMPORTANT FIX)
                |--------------------------------------------------------------------------
                */
                $notifications = Notification::where('user_id', $userId)
                    ->where('is_read', 0)
                    ->latest()
                    ->take(5)
                    ->get();

                /*
                |--------------------------------------------------------------------------
                | UNREAD COUNT
                |--------------------------------------------------------------------------
                */
                $unreadCount = Notification::where('user_id', $userId)
                    ->where('is_read', 0)
                    ->count();

                $view->with([
                    'headerNotifications' => $notifications,
                    'unreadNotifications' => $unreadCount,
                ]);
            }
        });
    }
}
