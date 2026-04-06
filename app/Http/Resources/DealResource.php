<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                  => $this->id,
            'entity_id'           => $this->entity_id,
            'entity'              => $this->whenLoaded('entity'),
            'person_id'           => $this->person_id,
            'person'              => $this->whenLoaded('person'),
            'lead_form_id'        => $this->lead_form_id,
            'source'              => $this->source,
            'title'               => $this->title,
            'value'               => $this->value,
            'stage'               => $this->stage,
            'priority'            => $this->priority,
            'probability'         => $this->probability,
            'expected_close_date' => $this->expected_close_date,
            'owner_id'            => $this->owner_id,
            'owner'               => $this->whenLoaded('owner'),
            'proposal_path'       => $this->proposal_path,
            'proposal'            => $this->whenLoaded('proposal'),
            'follow_up'           => $this->whenLoaded('followUp'),
            'deal_products'       => $this->whenLoaded('dealProducts'),
            'created_at'          => $this->created_at,
        ];
    }
}
