<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalendarEvent;
use App\Http\Resources\CalendarEventResource;
use App\Http\Requests\StoreCalendarEventRequest;
use App\Http\Requests\UpdateCalendarEventRequest;
use App\Services\CalendarEventService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CalendarEventController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private CalendarEventService $service) {}

    public function index()
    {
        return CalendarEventResource::collection(
            $this->service->list(request()->all())
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'start_at'        => 'required|date',
            'end_at'          => 'required|date|after_or_equal:start_at',
            'location'        => 'nullable|string',
            'eventable_type'  => 'required|string|in:entity,person,deal',
            'eventable_id'    => 'required|integer',
        ]);

        // Criar o evento
        $event = CalendarEvent::create($data);

        // 🔥 Registrar log
        app(\App\Services\ActivityLogService::class)->record(
            $event,
            'event_created',
            "Evento criado: {$event->title}"
        );

        return new CalendarEventResource($event);
    }


    public function show(CalendarEvent $calendarEvent)
    {
        $this->authorize('view', $calendarEvent);
        return new CalendarEventResource(
            $calendarEvent->load(['eventable', 'attendees', 'owner'])
        );
    }

    public function update(UpdateCalendarEventRequest $request, CalendarEvent $calendarEvent)
    {
        $this->authorize('update', $calendarEvent);
        $event = $this->service->update($calendarEvent, $request->validated());
        return new CalendarEventResource($event);
    }

    public function destroy(CalendarEvent $calendarEvent)
    {
        $this->authorize('delete', $calendarEvent);
        $this->service->delete($calendarEvent);
        return response()->noContent();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    public function calendar()
    {
        // opcional: authorize viewAny
        return CalendarEventResource::collection(
            $this->service->list(request()->all())
        );
    }
}
