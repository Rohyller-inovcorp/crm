<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // policy controla tenant
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'vat' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
        ];
    }
}
