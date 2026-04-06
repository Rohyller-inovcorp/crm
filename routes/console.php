<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Aqui adicionamos o scheduler
Schedule::command('events:send-reminders')->everyMinute();
Schedule::command('followups:send')->everyMinute();
Schedule::command('automations:run')->everyMinute();
Schedule::command('ai:suggestions')->dailyAt('08:00');
