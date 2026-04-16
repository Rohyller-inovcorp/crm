<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;

class Deal extends Model
{
    use BelongsToTenant;
    protected $fillable = [
        'tenant_id',
        'entity_id',
        'person_id',
        'lead_form_id',
        'source',
        'title',
        'value',
        'stage',
        'priority',
        'probability',
        'expected_close_date',
        'proposal_path',
        'owner_id',
        'notes'
    ];

    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function events()
    {
        return $this->morphMany(CalendarEvent::class, 'eventable');
    }
    public function owner()
    {
        return $this->belongsTo(\App\Models\User::class, 'owner_id');
    }
    public function proposal()
    {
        return $this->hasOne(DealProposal::class);
    }

    public function followUp()
    {
        return $this->hasOne(DealFollowUp::class);
    }

    public function dealProducts()
    {
        return $this->hasMany(DealProduct::class);
    }
}
