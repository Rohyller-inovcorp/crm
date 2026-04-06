<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadSubmission extends Model
{
    protected $fillable = [
        'lead_form_id',
        'ip',
        'user_agent',
        'referer',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(LeadForm::class, 'lead_form_id');
    }
}
