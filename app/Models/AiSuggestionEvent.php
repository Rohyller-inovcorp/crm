<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiSuggestionEvent extends Model
{
    protected $fillable = [
        'ai_suggestion_id',
        'user_id',
        'action',
    ];

    public function suggestion()
    {
        return $this->belongsTo(AiSuggestion::class, 'ai_suggestion_id');
    }
}
