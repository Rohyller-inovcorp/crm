<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationState extends Model
{
    protected $fillable = [
        'automation_rule_id',
        'deal_id',
        'last_triggered_at',
        'last_activity_at',
    ];

    protected $casts = [
        'last_triggered_at' => 'datetime',
        'last_activity_at' => 'datetime',
    ];
}
