<?php

namespace App\Services;

use App\Models\AiSuggestion;
use App\Models\Deal;
use App\Models\User;
use Gemini;

class AiSuggestionService
{
    public function generateDailyForUser(User $user): void
    {
        $deals = Deal::where('tenant_id', $user->tenant_id)
            ->where('owner_id', $user->id)
            ->get();

        foreach ($deals as $deal) {
            $this->generateForDeal($deal, $user, 'daily');
        }
    }

    public function generateForDeal(Deal $deal, User $user, string $trigger = 'event'): void
    {
        $context = $this->buildContext($deal);
        $suggestions = $this->suggestWithGemini($context);

        if (empty($suggestions)) {
            $suggestions = $this->fallbackSuggestions($deal);
        }

        foreach ($suggestions as $sug) {
            $type = $sug['type'] ?? 'follow_up';
            if ($this->existsRecentSuggestion($deal->id, $user->id, $type)) {
                continue;
            }

            $score = $this->scoreForPriority($sug['priority'] ?? 'medium');
            $dueAt = isset($sug['due_in_days']) ? now()->addDays((int) $sug['due_in_days']) : null;

            AiSuggestion::create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'deal_id' => $deal->id,
                'type' => $type,
                'title' => $sug['title'] ?? 'Sugestao de follow up',
                'reason' => $sug['reason'] ?? null,
                'status' => 'new',
                'score' => $score,
                'due_at' => $dueAt,
                'trigger' => $trigger,
                'payload' => $sug,
            ]);
        }
    }

    private function buildContext(Deal $deal): array
    {
        $lastLog = \DB::table('activity_logs')
            ->where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->whereNotIn('action', ['automation_created_event'])
            ->orderByDesc('created_at')
            ->first();

        $lastEvent = \App\Models\CalendarEvent::where('eventable_type', Deal::class)
            ->where('eventable_id', $deal->id)
            ->orderByDesc('start_at')
            ->first();

        $lastActivityAt = $lastEvent?->start_at ?? ($lastLog?->created_at ? \Carbon\Carbon::parse($lastLog->created_at) : $deal->created_at);
        $notes = $deal->notes ? substr($deal->notes, -500) : '';

        $recentLogs = \DB::table('activity_logs')
            ->where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['description', 'created_at'])
            ->toArray();

        return [
            'title' => $deal->title,
            'stage' => $deal->stage,
            'value' => $deal->value,
            'last_activity_at' => $lastActivityAt?->toDateTimeString(),
            'notes' => $notes,
            'recent_logs' => $recentLogs,
        ];
    }

    private function suggestWithGemini(array $context): array
    {
        $apiKey = config('services.gemini.key');
        if (!$apiKey) return [];

        $verify = (bool) config('services.gemini.verify', true);
        $httpClient = new \GuzzleHttp\Client(['verify' => $verify]);
        $client = Gemini::factory()
            ->withApiKey($apiKey)
            ->withHttpClient($httpClient)
            ->make();

        $prompt = "Tu es um agente comercial. Analisa o negocio e gera ate 2 sugestoes.\n" .
            "Devolve JSON array. Campos: type, title, reason, priority(low|medium|high), due_in_days.\n" .
            "Tipos: follow_up, call, schedule_meeting, send_proposal, request_docs.\n" .
            "Contexto: " . json_encode($context);

        try {
            $result = $client->generativeModel(model: 'gemini-2.5-flash')->generateContent($prompt);
            $text = $result->text();
            $json = $this->extractJsonArray($text);
            return is_array($json) ? $json : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function extractJsonArray(?string $text): ?array
    {
        if (!$text) return null;
        $start = strpos($text, '[');
        $end = strrpos($text, ']');
        if ($start === false || $end === false || $end <= $start) return null;
        $substr = substr($text, $start, $end - $start + 1);
        $json = json_decode($substr, true);
        return is_array($json) ? $json : null;
    }

    private function fallbackSuggestions(Deal $deal): array
    {
        $lastLog = \DB::table('activity_logs')
            ->where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->orderByDesc('created_at')
            ->first();

        $lastAt = $lastLog?->created_at ? \Carbon\Carbon::parse($lastLog->created_at) : $deal->created_at;
        $days = $lastAt ? $lastAt->diffInDays(now()) : 0;

        if ($days >= 7) {
            return [[
                'type' => 'call',
                'title' => 'Agendar chamada de follow up',
                'reason' => "Sem interacao nos ultimos {$days} dias.",
                'priority' => 'high',
                'due_in_days' => 1,
            ]];
        }

        if ($days >= 4) {
            return [[
                'type' => 'follow_up',
                'title' => 'Enviar follow up ao cliente',
                'reason' => "Cliente sem atualizacao nos ultimos {$days} dias.",
                'priority' => 'medium',
                'due_in_days' => 1,
            ]];
        }

        return [];
    }

    private function existsRecentSuggestion(int $dealId, int $userId, string $type): bool
    {
        return AiSuggestion::where('deal_id', $dealId)
            ->where('user_id', $userId)
            ->where('type', $type)
            ->whereIn('status', ['new', 'snoozed'])
            ->where('created_at', '>=', now()->subDays(7))
            ->exists();
    }

    private function scoreForPriority(string $priority): int
    {
        return match (strtolower($priority)) {
            'high' => 90,
            'low' => 30,
            default => 60,
        };
    }
}
