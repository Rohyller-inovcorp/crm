<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;
class CalendarEventAttendee extends Model
{
    use BelongsToTenant;
    protected $fillable = [
        'tenant_id',
        'calendar_event_id',
        'attendee_type',
        'attendee_id',
    ];

    public function event()
    {
        return $this->belongsTo(CalendarEvent::class);
    }

    public function attendee()
    {
        return $this->morphTo();
    }
}
