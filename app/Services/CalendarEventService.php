<?php

namespace App\Services;

use App\Models\CalendarEvent;
use Illuminate\Support\Facades\Auth;

class CalendarEventService
{
    public function list(array $filters = [])
    {
        return CalendarEvent::query()
            ->with(['eventable', 'attendees', 'owner'])
            ->when($filters['start'] ?? null, fn($q, $start) => $q->whereDate('start_at', '>=', $start))
            ->when($filters['end'] ?? null, fn($q, $end) => $q->whereDate('end_at', '<=', $end))
            ->orderBy('start_at')
            ->get(); // FullCalendar normalmente quer lista, não paginação
    }


    public function create(array $data): CalendarEvent
    {
        $data['owner_id'] = Auth::user()->id;

        $event = CalendarEvent::create($data);

        if (isset($data['attendees'])) {
            $this->syncAttendees($event, $data['attendees']);
        }

        return $event;
    }

    public function update(CalendarEvent $event, array $data): CalendarEvent
    {
        $event->update($data);

        if (isset($data['attendees'])) {
            $this->syncAttendees($event, $data['attendees']);
        }

        return $event;
    }

    public function delete(CalendarEvent $event): void
    {
        $event->attendees()->delete();
        $event->delete();
    }

    private function syncAttendees(CalendarEvent $event, array $attendees)
    {
        $event->attendees()->delete();

        foreach ($attendees as $attendee) {
            $event->attendees()->create([
                'attendee_type' => $attendee['type'],
                'attendee_id'   => $attendee['id'],
            ]);
        }
    }
}
