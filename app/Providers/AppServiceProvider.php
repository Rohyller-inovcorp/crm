<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\Events\NotificationSent as WebPushNotificationSent;
use NotificationChannels\WebPush\Events\NotificationFailed as WebPushNotificationFailed;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Notification::extend('webpush', function ($app) {
            return $app->make(WebPushChannel::class);
        });

        Event::listen(WebPushNotificationSent::class, function ($event) {
            Log::info('WebPush sent', [
                'endpoint' => $event->report->getEndpoint(),
                'status' => $event->report->getResponse()?->getStatusCode(),
            ]);
        });

        Event::listen(WebPushNotificationFailed::class, function ($event) {
            Log::warning('WebPush failed', [
                'endpoint' => $event->report->getEndpoint(),
                'reason' => $event->report->getReason(),
                'status' => $event->report->getResponse()?->getStatusCode(),
            ]);
        });

        Vite::prefetch(concurrency: 3);

        Inertia::share([
            'auth' => fn() => [
                'user' => Auth::check()
                    ? [
                        'id' => Auth::user()->id,
                        'name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ]
                    : null,
            ],
        ]);
    }
}
