<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CalendarEventAttendeeResource;
class CalendarEventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'eventable_type' => $this->eventable_type,
            'eventable_id'   => $this->eventable_id,
            'eventable'      => $this->whenLoaded('eventable'),

            'title'       => $this->title,
            'description' => $this->description,
            'start_at'    => $this->start_at,
            'end_at'      => $this->end_at,
            'location'    => $this->location,

            'owner_id'    => $this->owner_id,
            'owner'       => $this->whenLoaded('owner'),

            'attendees' => CalendarEventAttendeeResource::collection($this->whenLoaded('attendees')),

            'created_at'  => $this->created_at,
        ];
    }
}
