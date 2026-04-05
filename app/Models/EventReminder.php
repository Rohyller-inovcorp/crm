<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventReminder extends Model
{
    protected $table = 'calendar_event_reminders';

    protected $fillable = [
        'calendar_event_id',
        'minutes_before',
        'type',
        'sent',
    ];

    public function event()
    {
        return $this->belongsTo(CalendarEvent::class, 'calendar_event_id');
    }
}
