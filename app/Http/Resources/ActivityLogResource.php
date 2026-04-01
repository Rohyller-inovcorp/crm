<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'action'      => $this->action,
            'description' => $this->description,
            'changes'     => $this->changes,
            'user'        => $this->user->name,
            'created_at'  => $this->created_at->diffForHumans(),
            'created_at_date' => $this->created_at->format('d/m/Y')
        ];
    }
}
