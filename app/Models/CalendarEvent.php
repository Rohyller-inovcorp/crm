<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;
class CalendarEvent extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'eventable_type',
        'eventable_id',
        'title',
        'description',
        'start_at',
        'end_at',
        'location',
        'priority',
        'owner_id',
        'google_event_id',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
    ];

    // ─── Relations ───────────────────────────────────────────────

    public function eventable()
    {
        return $this->morphTo();
    }

    public function attendees()
    {
        return $this->hasMany(CalendarEventAttendee::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function person()
{
    return $this->belongsTo(Person::class);
}
public function reminders()
{
    return $this->hasMany(EventReminder::class);
}

}
