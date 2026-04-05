<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;

class AutomationRule extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'active',
        'days_inactive',
        'stages',
        'owners',
        'create_calendar_event',
        'notify_internal',
        'event_title_template',
        'event_priority',
        'event_offset_days',
        'event_duration_minutes',
    ];

    protected $casts = [
        'active' => 'boolean',
        'create_calendar_event' => 'boolean',
        'notify_internal' => 'boolean',
        'stages' => 'array',
        'owners' => 'array',
    ];
}
