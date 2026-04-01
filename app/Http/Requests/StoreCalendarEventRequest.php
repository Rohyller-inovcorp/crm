<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'eventable_type' => 'required|string|in:entity,person,deal',
            'eventable_id'   => 'required|integer',

            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'start_at'       => 'required|date',
            'end_at'         => 'nullable|date|after_or_equal:start_at',
            'location'       => 'nullable|string|max:255',

            'attendees'      => 'nullable|array',
            'attendees.*.type' => 'required_with:attendees|string|in:user,person',
            'attendees.*.id'   => 'required_with:attendees|integer',
        ];
    }
}
