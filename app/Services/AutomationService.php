<?php

namespace App\Services;

use App\Models\AutomationRule;
use App\Models\AutomationState;
use App\Models\Deal;
use App\Models\CalendarEvent;
use App\Notifications\EventInternalNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AutomationService
{
    public function run(): void
    {
        $rules = AutomationRule::where('active', true)->get();

        foreach ($rules as $rule) {
            $this->processRule($rule);
        }
    }

    private function processRule(AutomationRule $rule): void
    {
        $deals = Deal::query()
            ->when($rule->stages, fn ($q) => $q->whereIn('stage', $rule->stages))
            ->when($rule->owners, fn ($q) => $q->whereIn('owner_id', $rule->owners))
            ->get();

        foreach ($deals as $deal) {
            $lastActivityAt = $this->lastActivityAt($deal);
            $dueAt = $lastActivityAt->copy()->addDays($rule->days_inactive);

            if ($dueAt->isFuture()) {
                continue;
            }

            $state = AutomationState::firstOrNew([
                'automation_rule_id' => $rule->id,
                'deal_id' => $deal->id,
            ]);

            if ($state->last_activity_at && $state->last_activity_at->greaterThanOrEqualTo($lastActivityAt)) {
                continue;
            }

            $this->triggerRule($rule, $deal);

            $state->last_activity_at = $lastActivityAt;
            $state->last_triggered_at = now();
            $state->save();
        }
    }

    private function triggerRule(AutomationRule $rule, Deal $deal): void
    {
        if (!$rule->create_calendar_event) {
            return;
        }

        $startAt = $this->nextWorkingTime(now()->addDays($rule->event_offset_days));
        $endAt = $startAt->copy()->addMinutes($rule->event_duration_minutes);

        $title = str_replace(
            ['{deal}'],
            [$deal->title],
            $rule->event_title_template
        );

        $event = CalendarEvent::create([
            'tenant_id' => $deal->tenant_id,
            'eventable_type' => Deal::class,
            'eventable_id' => $deal->id,
            'title' => $title,
            'description' => 'Atividade criada automaticamente por regra de inatividade.',
            'start_at' => $startAt,
            'end_at' => $endAt,
            'location' => null,
            'priority' => $deal->priority ?? $rule->event_priority,
            'owner_id' => $deal->owner_id,
        ]);

        app(ActivityLogService::class)->record(
            $deal,
            'automation_created_event',
            "Automação criou atividade: {$title}",
            null,
            $deal->owner_id
        );

        if ($rule->notify_internal && $deal->owner) {
            $deal->owner->notify(new EventInternalNotification($event));
        }
    }

    private function lastActivityAt(Deal $deal): Carbon
    {
        $last = DB::table('activity_logs')
            ->where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->where('action', '!=', 'automation_created_event')
            ->max('created_at');

        return $last ? Carbon::parse($last) : $deal->created_at;
    }

    private function nextWorkingTime(Carbon $base): Carbon
    {
        $dt = $base->copy();

        if ($dt->isWeekend()) {
            $dt = $dt->next(Carbon::MONDAY)->setTime(10, 0);
            return $dt;
        }

        if ($dt->hour < 9) {
            return $dt->setTime(10, 0);
        }

        if ($dt->hour >= 18) {
            $dt = $dt->addDay()->setTime(10, 0);
            if ($dt->isWeekend()) {
                $dt = $dt->next(Carbon::MONDAY)->setTime(10, 0);
            }
            return $dt;
        }

        return $dt->setTime(10, 0);
    }
}
