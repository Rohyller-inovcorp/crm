<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CalendarEvent;
use App\Models\Deal;
use App\Models\DealFollowUpEmail;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DealTimelineController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request, Deal $deal)
    {
        $this->authorize('view', $deal);

        $perPage = 20; // Items por página
        $page = (int) $request->get('page', 1);
        $skip = ($page - 1) * $perPage;

        $items = collect();
        $logSkip = ['event_created', 'event_updated', 'follow_up_sent'];

        $logs = ActivityLog::where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit($perPage)
            ->offset($skip)
            ->get();

        foreach ($logs as $log) {
            if (in_array($log->action, $logSkip, true)) {
                continue;
            }

            $type = $this->typeForLog($log->action, $log->changes ?? []);
            $email = $log->changes['email'] ?? null;
            $attachments = $email['attachments'] ?? ($log->changes['attachments'] ?? []);

            $items->push([
                'id' => 'log-' . $log->id,
                'type' => $type,
                'title' => $log->description ?? $this->labelForAction($log->action),
                'body' => $email['body'] ?? null,
                'meta' => [
                    'action' => $log->action,
                    'to' => $email['to'] ?? null,
                    'subject' => $email['subject'] ?? null,
                ],
                'changes' => $this->formatChanges($log->changes ?? []),
                'attachments' => $attachments,
                'user' => $log->user?->name,
                'occurred_at' => $log->created_at,
                '_occurred_at' => $log->created_at,
            ]);
        }

        $events = CalendarEvent::where('eventable_type', Deal::class)
            ->where('eventable_id', $deal->id)
            ->with('owner')
            ->orderBy('start_at', 'desc')
            ->limit($perPage)
            ->offset($skip)
            ->get();

        foreach ($events as $event) {
            $occurred = $event->start_at ?? $event->created_at;

            $items->push([
                'id' => 'event-' . $event->id,
                'type' => 'activity',
                'title' => $event->title,
                'body' => $event->description,
                'meta' => [
                    'start_at' => $event->start_at?->toIso8601String(),
                    'end_at' => $event->end_at?->toIso8601String(),
                    'owner' => $event->owner?->name,
                    'priority' => $event->priority,
                ],
                'attachments' => [],
                'user' => $event->owner?->name,
                'occurred_at' => $occurred,
                '_occurred_at' => $occurred,
            ]);
        }

        $followUpEmails = DealFollowUpEmail::whereHas('followUp', function ($q) use ($deal) {
            $q->where('deal_id', $deal->id);
        })
            ->orderBy('sent_at', 'desc')
            ->limit($perPage)
            ->offset($skip)
            ->get();

        foreach ($followUpEmails as $email) {
            $items->push([
                'id' => 'followup-' . $email->id,
                'type' => 'email',
                'title' => 'Follow up enviado',
                'body' => $email->body,
                'meta' => [
                    'to' => $email->to,
                    'subject' => $email->subject,
                    'template' => $email->template_key,
                ],
                'attachments' => [],
                'user' => $deal->owner?->name,
                'occurred_at' => $email->sent_at,
                '_occurred_at' => $email->sent_at,
            ]);
        }

        $sorted = $items->sortByDesc(function ($item) {
            return $item['_occurred_at'] ? $item['_occurred_at']->timestamp : 0;
        })->values();

        $payload = $sorted->map(function ($item) {
            $occurred = $item['occurred_at'];
            $item['occurred_at'] = $occurred?->toIso8601String();
            $item['occurred_at_human'] = $occurred?->diffForHumans();
            unset($item['_occurred_at']);
            return $item;
        });

        // Contar total de items
        $total = ActivityLog::where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->count() +
            CalendarEvent::where('eventable_type', Deal::class)
            ->where('eventable_id', $deal->id)
            ->count() +
            DealFollowUpEmail::whereHas('followUp', function ($q) use ($deal) {
                $q->where('deal_id', $deal->id);
            })->count();

        return response()->json([
            'items' => $payload,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'has_more' => ($skip + $perPage) < $total,
            ],
        ]);
    }

    private function typeForLog(string $action, array $changes): string
    {
        if (in_array($action, ['proposal_sent'], true)) {
            return 'email';
        }

        if ($action === 'note_updated' || array_key_exists('notes', $changes)) {
            return 'note';
        }

        return 'change';
    }

    private function labelForAction(string $action): string
    {
        return match ($action) {
            'created' => 'Negocio criado',
            'updated' => 'Negocio atualizado',
            'stage_changed' => 'Etapa alterada',
            'proposal_uploaded' => 'Proposta carregada',
            'proposal_sent' => 'Proposta enviada',
            default => 'Atualizacao do negocio',
        };
    }

    private function formatChanges(array $changes): array
    {
        if (isset($changes['email'])) {
            unset($changes['email']);
        }

        if (empty($changes)) {
            return [];
        }

        $out = [];
        foreach ($changes as $field => $value) {
            if (is_array($value) && array_key_exists('from', $value)) {
                $out[] = [
                    'field' => $field,
                    'from' => $value['from'],
                    'to' => $value['to'],
                ];
                continue;
            }

            $out[] = [
                'field' => $field,
                'from' => null,
                'to' => $value,
            ];
        }

        return $out;
    }
}
