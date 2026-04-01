<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entity_id'            => 'required|exists:entities,id',
            'person_id'            => 'nullable|exists:people,id',
            'title'                => 'required|string|max:255',
            'value'                => 'required|numeric|min:0',
            'stage'                => 'required|string|in:Lead,Proposta,Negociação,Ganho,Perdido',
            'probability'          => 'nullable|integer|min:0|max:100',
            'expected_close_date'  => 'nullable|date',
        ];
    }
}
