<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entity_id' => 'nullable|exists:entities,id',
            'name'      => 'sometimes|string|max:255',
            'email'     => 'nullable|email',
            'phone'     => 'nullable|string|max:50',
            'position'  => 'nullable|string|max:100',
            'notes'     => 'nullable|string',
        ];
    }
}
