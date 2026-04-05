<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealFollowUp extends Model
{
    protected $fillable = [
        'deal_id',
        'active',
        'next_send_at',
        'last_sent_at',
        'last_template_key',
        'stopped_at',
        'stopped_reason',
        'responded_at',
        'canceled_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'next_send_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'stopped_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    public function emails()
    {
        return $this->hasMany(DealFollowUpEmail::class)->orderByDesc('sent_at');
    }

    public function canceledByUser()
    {
        return $this->belongsTo(User::class, 'canceled_by');
    }
}
