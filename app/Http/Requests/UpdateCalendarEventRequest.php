<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use App\Models\CalendarEvent;

class UpdateCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El controller hace authorize() por Policy
    }

    public function rules(): array
    {
        return [
            'title'          => 'sometimes|required|string|max:255',
            'description'    => 'nullable|string',
            'start_at'       => 'sometimes|required|date',
            'end_at'         => 'sometimes|required|date|after_or_equal:start_at',
            'location'       => 'nullable|string|max:255',
            'eventable_type' => 'sometimes|required|string|in:entity,person,deal',
            'eventable_id'   => 'sometimes|required|integer|min:1',
        ];
    }
}