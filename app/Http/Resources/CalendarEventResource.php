<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CalendarEventResource extends JsonResource
{
    // Invertir el morph map para enviar alias legibles al frontend
    private const TYPE_ALIAS = [
        'App\\Models\\Entity' => 'entity',
        'App\\Models\\Person' => 'person',
        'App\\Models\\Deal'   => 'deal',
    ];

    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'start'          => $this->start_at?->toIso8601String(), // FullCalendar usa 'start'
            'end'            => $this->end_at?->toIso8601String(),   // FullCalendar usa 'end'
            'location'       => $this->location,
            'eventable_type' => self::TYPE_ALIAS[$this->eventable_type] ?? $this->eventable_type,
            'eventable_id'   => $this->eventable_id,
            'owner_id'       => $this->owner_id,
            'owner'          => $this->whenLoaded('owner', fn() => [
                'id'   => $this->owner->id,
                'name' => $this->owner->name,
            ]),
            'eventable'      => $this->whenLoaded('eventable', fn() => [
                'id'   => $this->eventable?->id,
                'name' => $this->eventable?->name,
            ]),
            // Datos extras para el modal (extendedProps de FullCalendar)
            'extendedProps'  => [
                'fullData' => [
                    'id'             => $this->id,
                    'title'          => $this->title,
                    'description'    => $this->description,
                    'start_at'       => $this->start_at?->toIso8601String(),
                    'end_at'         => $this->end_at?->toIso8601String(),
                    'location'       => $this->location,
                    'eventable_type' => self::TYPE_ALIAS[$this->eventable_type] ?? $this->eventable_type,
                    'eventable_id'   => $this->eventable_id,
                ],
            ],
        ];
    }
}