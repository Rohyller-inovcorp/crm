<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EventReminder;
use App\Jobs\SendEventReminder;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders';
    protected $description = 'Envia lembretes de eventos pendentes';

    public function handle()
    {
        EventReminder::where('sent', false)
            ->with(['event.owner'])
            ->orderBy('id')
            ->chunk(200, function ($reminders) {
                foreach ($reminders as $reminder) {
                    $event = $reminder->event;
                    if (!$event || !$event->start_at || !$event->owner) {
                        continue;
                    }

                    $dueAt = $event->start_at->copy()->subMinutes($reminder->minutes_before);
                    if ($dueAt->lte(now())) {
                        SendEventReminder::dispatchSync($reminder);
                    }
                }
            });

        return Command::SUCCESS;
    }
}
