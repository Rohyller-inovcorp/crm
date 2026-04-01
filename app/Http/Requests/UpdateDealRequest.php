<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entity_id'            => 'sometimes|exists:entities,id',
            'person_id'            => 'nullable|exists:people,id',
            'title'                => 'sometimes|string|max:255',
            'value'                => 'sometimes|numeric|min:0',
            'stage'                => 'sometimes|string|in:Lead,Proposta,Negociação,Ganho,Perdido',
            'probability'          => 'nullable|integer|min:0|max:100',
            'expected_close_date'  => 'nullable|date',
        ];
    }
}
