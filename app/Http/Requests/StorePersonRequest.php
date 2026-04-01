<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policies tratam permissões
    }

    public function rules(): array
    {
        return [
            'entity_id' => 'nullable|exists:entities,id',
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email',
            'phone'     => 'nullable|string|max:50',
            'position'  => 'nullable|string|max:100',
            'notes'     => 'nullable|string',
        ];
    }
}
