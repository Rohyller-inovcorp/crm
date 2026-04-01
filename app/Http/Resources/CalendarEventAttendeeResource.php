<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CalendarEventAttendeeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->id,
            'type'  => $this->attendee_type,
            'ref_id'=> $this->attendee_id,
        ];
    }
}
