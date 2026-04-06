<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;

class LeadForm extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'token',
        'active',
        'captcha_enabled',
        'fields',
        'success_message',
    ];

    protected $casts = [
        'active' => 'boolean',
        'captcha_enabled' => 'boolean',
        'fields' => 'array',
    ];

    public function submissions()
    {
        return $this->hasMany(LeadSubmission::class);
    }
}
