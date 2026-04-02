<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalendarEvent;
use App\Http\Resources\CalendarEventResource;
use App\Http\Requests\StoreCalendarEventRequest;
use App\Http\Requests\UpdateCalendarEventRequest;
use App\Services\CalendarEventService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class CalendarEventController extends Controller
{
    use AuthorizesRequests;

    // Mapa de aliases que llegan del frontend → clase real de Laravel
    private const MORPH_MAP = [
        'entity' => \App\Models\Entity::class,
        'person' => \App\Models\Person::class,
        'deal'   => \App\Models\Deal::class,
    ];

    public function __construct(private CalendarEventService $service) {}

    // GET /api/calendar-events
    public function index()
    {
        return CalendarEventResource::collection(
            $this->service->list(request()->all())
        );
    }

    // GET /api/calendar-events-range?start=...&end=...
    public function range(Request $request)
    {
        // Usamos 'sometimes' o simplemente validamos que existan, 
        // ya que FullCalendar siempre los envía pero el formato ISO puede variar
        $request->validate([
            'start' => 'required',
            'end'   => 'required',
        ]);

        // Carbon (la librería de fechas de Laravel) entiende perfectamente el formato de FullCalendar
        // aunque la regla de validación 'date' a veces falle con los offsets.
        $events = CalendarEvent::with(['eventable', 'owner'])
            ->whereBetween('start_at', [
                \Carbon\Carbon::parse($request->start),
                \Carbon\Carbon::parse($request->end)
            ])
            ->get();

        return CalendarEventResource::collection($events);
    }

    // POST /api/calendar-events
    public function store(StoreCalendarEventRequest $request)
    {
        $data = $request->validated();

        // Mapear alias → FQCN para el morph
        $data['eventable_type'] = self::MORPH_MAP[$data['eventable_type']];
        $data['owner_id']       = Auth::user()->id;

        $event = CalendarEvent::create($data);

        app(\App\Services\ActivityLogService::class)->record(
            $event,
            'event_created',
            "Evento criado: {$event->title}"
        );

        return new CalendarEventResource($event->load(['eventable', 'owner']));
    }

    // GET /api/calendar-events/{calendarEvent}
    public function show(CalendarEvent $calendarEvent)
    {
        $this->authorize('view', $calendarEvent);

        return new CalendarEventResource(
            $calendarEvent->load(['eventable', 'attendees', 'owner'])
        );
    }

    // PUT /api/calendar-events/{calendarEvent}
    public function update(UpdateCalendarEventRequest $request, CalendarEvent $calendarEvent)
    {
        $this->authorize('update', $calendarEvent);

        $data = $request->validated();

        if (isset($data['eventable_type'])) {
            $data['eventable_type'] = self::MORPH_MAP[$data['eventable_type']];
        }

        $event = $this->service->update($calendarEvent, $data);

        return new CalendarEventResource($event->load(['eventable', 'owner']));
    }

    // DELETE /api/calendar-events/{calendarEvent}
    public function destroy(CalendarEvent $calendarEvent)
    {
        $this->authorize('delete', $calendarEvent);
        $this->service->delete($calendarEvent);

        return response()->noContent();
    }
}
