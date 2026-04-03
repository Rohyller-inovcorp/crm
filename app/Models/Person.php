<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\BelongsToTenant;
class Person extends Model
{
    use BelongsToTenant;
    protected $fillable = [
        'tenant_id',
        'entity_id',
        'name',
        'email',
        'phone',
        'position',
        'notes',
    ];

    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }
    public function calendarEvents()
{
    return $this->hasMany(CalendarEvent::class);
}
}
