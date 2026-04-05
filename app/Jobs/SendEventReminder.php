<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use App\Mail\EventReminderMail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\EventInternalNotification;
use App\Models\EventReminder;
use App\Notifications\EventPushNotification;
class SendEventReminder implements ShouldQueue
{
    use Dispatchable;
    public function __construct(public EventReminder $reminder) {}

    public function handle()
    {
        $event = $this->reminder->event;
        $user = $event->owner;

        if ($this->reminder->type === 'email') {
            Mail::to($user->email)->send(new EventReminderMail($event));
        }

        if ($this->reminder->type === 'push') {
            $user->notify(new EventPushNotification($event));
        }

        if ($this->reminder->type === 'internal') {
            Notification::send($user, new EventInternalNotification($event));
        }

        $this->reminder->update(['sent' => true]);
    }
    
}
