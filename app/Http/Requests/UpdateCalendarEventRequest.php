<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'          => 'sometimes|string|max:255',
            'description'    => 'nullable|string',
            'start_at'       => 'sometimes|date',
            'end_at'         => 'nullable|date|after_or_equal:start_at',
            'location'       => 'nullable|string|max:255',

            'attendees'      => 'nullable|array',
            'attendees.*.type' => 'required_with:attendees|string|in:user,person',
            'attendees.*.id'   => 'required_with:attendees|integer',
        ];
    }
}
