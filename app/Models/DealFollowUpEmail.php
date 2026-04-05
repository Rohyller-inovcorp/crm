<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealFollowUpEmail extends Model
{
    protected $fillable = [
        'deal_follow_up_id',
        'to',
        'subject',
        'body',
        'template_key',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function followUp()
    {
        return $this->belongsTo(DealFollowUp::class, 'deal_follow_up_id');
    }
}
