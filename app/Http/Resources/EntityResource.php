<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EntityResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'name'    => $this->name,
            'vat'     => $this->vat,
            'email'   => $this->email,
            'phone'   => $this->phone,
            'address' => $this->address,
            'status'  => $this->status,
            'created_at' => $this->created_at,
        ];
    }
}
