<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;

class AiSuggestion extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'deal_id',
        'type',
        'title',
        'reason',
        'status',
        'score',
        'due_at',
        'trigger',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
        'due_at' => 'datetime',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
