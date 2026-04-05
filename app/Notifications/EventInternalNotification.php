<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\CalendarEvent;

class EventInternalNotification extends Notification
{
    use Queueable;

    public CalendarEvent $event;

    public function __construct(CalendarEvent $event)
    {
        $this->event = $event;
    }

    public function via($notifiable)
    {
        return ['database']; // salva no banco
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->event->title,
            'start_at' => $this->event->start_at,
            'id' => $this->event->id,
        ];
    }
}
