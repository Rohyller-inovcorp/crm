<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\CalendarEvent;

class EventReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public CalendarEvent $event;

    public function __construct(CalendarEvent $event)
    {
        $this->event = $event;
    }

    public function build()
    {
        return $this->subject('Recordatorio de evento')
            ->view('emails.event-reminder')
            ->with(['event' => $this->event]);
    }
}
