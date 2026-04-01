<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PersonResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'entity_id' => $this->entity_id,
            'entity'    => $this->whenLoaded('entity'),
            'name'      => $this->name,
            'email'     => $this->email,
            'phone'     => $this->phone,
            'position'  => $this->position,
            'notes'     => $this->notes,
            'created_at'=> $this->created_at,
        ];
    }
}
