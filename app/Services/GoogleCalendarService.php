<?php

namespace App\Services;

use App\Models\CalendarEvent;
use App\Models\GoogleAccount;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event as GoogleEvent;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    public function upsertEventForOwner(CalendarEvent $event): void
    {
        $client = $this->clientForUser($event->owner_id);
        if (!$client) {
            return;
        }

        try {
            $service = new Calendar($client);

            $googleEvent = new GoogleEvent([
                'summary'     => $event->title,
                'description' => $event->description,
                'location'    => $event->location,
                'start'       => [
                    'dateTime' => $event->start_at?->toIso8601String(),
                    'timeZone' => config('app.timezone'),
                ],
                'end'         => [
                    'dateTime' => $event->end_at?->toIso8601String(),
                    'timeZone' => config('app.timezone'),
                ],
            ]);

            if ($event->google_event_id) {
                $service->events->update('primary', $event->google_event_id, $googleEvent);
                return;
            }

            $created = $service->events->insert('primary', $googleEvent);
            $event->google_event_id = $created->id;
            $event->saveQuietly();
        } catch (\Throwable $e) {
            Log::error('Google Calendar sync failed', [
                'event_id' => $event->id,
                'user_id' => $event->owner_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function deleteEventForOwner(CalendarEvent $event): void
    {
        if (!$event->google_event_id) {
            return;
        }

        $client = $this->clientForUser($event->owner_id);
        if (!$client) {
            return;
        }

        try {
            $service = new Calendar($client);
            $service->events->delete('primary', $event->google_event_id);
        } catch (\Throwable $e) {
            Log::warning('Google Calendar delete failed', [
                'event_id' => $event->id,
                'user_id' => $event->owner_id,
                'google_event_id' => $event->google_event_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function clientForUser(?int $userId): ?Client
    {
        if (!$userId) {
            return null;
        }

        $account = GoogleAccount::where('user_id', $userId)->first();
        if (!$account) {
            return null;
        }

        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Calendar::CALENDAR);
        // Dev only: evitar erro SSL local
        $client->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
        $client->setAccessToken([
            'access_token' => $account->access_token,
            'expires_in' => max(0, now()->diffInSeconds($account->expires_at, false)),
        ]);

        if ($account->expires_at && $account->expires_at->isPast()) {
            if (!$account->refresh_token) {
                return null;
            }

            $token = $client->fetchAccessTokenWithRefreshToken($account->refresh_token);
            if (!empty($token['access_token'])) {
                $account->update([
                    'access_token' => $token['access_token'],
                    'expires_at' => now()->addSeconds($token['expires_in'] ?? 3600),
                ]);
            }
        }

        return $client;
    }
}
