<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealProposal extends Model
{
    protected $fillable = [
        'deal_id',
        'file_path',
        'file_name',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }
}
