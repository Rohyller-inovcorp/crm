<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Notifications\EventReminderNotification;

#[Signature('app:send-event-reminders')]
#[Description('Command description')]
class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders';
    protected $description = 'Envia lembretes de eventos pendentes';

    public function handle()
    {
        \App\Models\CalendarEvent::whereNotNull('reminder_at')
            ->where('reminder_at', '<=', now())
            ->where('reminder_sent', false)
            ->with('user') // ou owner
            ->chunk(100, function ($events) {
                foreach ($events as $event) {
                    $event->user?->notify(new EventReminderNotification($event));
                    $event->update(['reminder_sent' => true]);
                }
            });

        return Command::SUCCESS;
    }
}
