<?php

namespace App\Services;

use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Models\Deal;
use App\Models\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Gemini;
use Illuminate\Support\Facades\Cache;
class CrmChatService
{
    public function handle(ChatSession $session, string $question): array
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        $system = $this->systemPrompt();
        $payload = $this->callGemini($system, $question);

        $intent = $payload['intent'] ?? 'unknown';
        $response = $this->executeIntent($intent, $payload, $tenantId, $user->id);

        return [
            'parsed' => $payload,
            'response' => $response,
        ];
    }


    private function callGemini(string $system, string $question): array
    {
        // Gerar uma chave única baseada na pergunta
        $cacheKey = 'chat_gemini_' . md5($system . $question);

        // Verificar se já tem em cache (válido por 24 horas)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            return [
                'intent' => 'error',
                'message' => 'GEMINI_API_KEY not configured',
            ];
        }

        $prompt = $system . "\n\nPergunta do utilizador: " . $question . "\n" .
            "Responde apenas com JSON valido.";

        $verify = (bool) config('services.gemini.verify', true);
        $httpClient = new \GuzzleHttp\Client(['verify' => $verify]);
        $client = Gemini::factory()
            ->withApiKey($apiKey)
            ->withHttpClient($httpClient)
            ->make();

        $result = $client->generativeModel(model: 'gemini-2.5-flash')->generateContent($prompt);
        $text = $result->text();

        $json = $this->extractJson($text);
        $payload = is_array($json) ? $json : [
            'intent' => 'unknown',
            'raw' => $text,
        ];

        // Guardar em cache por 24 horas
        Cache::put($cacheKey, $payload, now()->addHours(24));

        return $payload;
    }

    private function extractJson(?string $text): ?array
    {
        if (!$text) return null;
        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }
        $substr = substr($text, $start, $end - $start + 1);
        $json = json_decode($substr, true);
        return is_array($json) ? $json : null;
    }

    private function systemPrompt(): string
    {
        $stages = ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'];
        return "Tu es um assistente do CRM. Converte perguntas em intents estruturados JSON.\n" .
            "Tabelas principais: deals(id,title,value,stage,owner_id,person_id,entity_id,source,created_at), people(id,name,email,phone), entities(id,name,email,vat), calendar_events(id,title,start_at,end_at,owner_id,eventable_type,eventable_id).\n" .
            "Etapas validas: " . implode(', ', $stages) . ".\n" .
            "Responde com JSON no formato: {intent: string, params: object}.\n" .
            "Intents suportados: deal_volume_by_stage, deal_count_by_stage, deal_list_by_stage, person_phone, person_email, deal_owner, product_list, entity_vat, deals_by_owner, top_deals, next_activity_for_deal, agent_suggestions, unknown.\n" .
            "Exemplos: {intent:'deal_volume_by_stage', params:{stage:'negociacao'}}.\n" .
            "Para nomes usa 'name'. Para negocio usa 'title'. Nunca retornes SQL, apenas JSON.";
    }

    private function executeIntent(string $intent, array $payload, int $tenantId, int $userId): array
    {
        $params = $payload['params'] ?? [];

        return match ($intent) {
            'deal_volume_by_stage' => $this->dealVolumeByStage($params, $tenantId),
            'deal_count_by_stage' => $this->dealCountByStage($params, $tenantId),
            'deal_list_by_stage' => $this->dealListByStage($params, $tenantId),
            'person_phone' => $this->personPhone($params, $tenantId),
            'person_email' => $this->personEmail($params, $tenantId),
            'deal_owner' => $this->dealOwner($params, $tenantId),
            'product_list' => $this->productList($tenantId),
            'entity_vat' => $this->entityVat($params, $tenantId),
            'deals_by_owner' => $this->dealsByOwner($params, $tenantId),
            'top_deals' => $this->topDeals($tenantId),
            'next_activity_for_deal' => $this->nextActivityForDeal($params, $tenantId),
            'agent_suggestions' => $this->agentSuggestions($tenantId, $userId),
            'error' => [
                'text' => 'Chave Gemini nao configurada.',
                'items' => [],
                'actions' => [],
            ],
            default => [
                'text' => 'Nao consegui entender. Tenta algo como "Qual o volume de negocios em negociacao?"',
                'items' => [],
                'actions' => [],
            ],
        };
    }

    private function normalizeStage(?string $stage): ?string
    {
        if (!$stage) return null;
        $s = strtolower(trim($stage));
        $map = [
            'em negociacao' => 'negociacao',
            'negociacao' => 'negociacao',
            'proposta' => 'proposta',
            'lead' => 'lead',
            'follow up' => 'follow_up',
            'follow_up' => 'follow_up',
            'ganho' => 'ganho',
            'perdido' => 'perdido',
        ];
        return $map[$s] ?? $s;
    }

    private function dealVolumeByStage(array $params, int $tenantId): array
    {
        $stage = $this->normalizeStage($params['stage'] ?? null);
        if (!$stage) {
            return [
                'text' => 'Indica a etapa. Ex: negociacao, proposta, lead.',
                'items' => [],
                'actions' => [],
            ];
        }

        $sum = Deal::where('tenant_id', $tenantId)
            ->where('stage', $stage)
            ->sum('value');

        return [
            'text' => 'Volume total em ' . $stage . ': ' . number_format($sum, 2, ',', '.') . ' EUR',
            'items' => [],
            'actions' => [
                ['type' => 'open', 'label' => 'Ver negocios', 'url' => '/deals'],
            ],
        ];
    }

    private function dealCountByStage(array $params, int $tenantId): array
    {
        $stage = $this->normalizeStage($params['stage'] ?? null);
        if (!$stage) {
            return [
                'text' => 'Indica a etapa para contar.',
                'items' => [],
                'actions' => [],
            ];
        }

        $count = Deal::where('tenant_id', $tenantId)
            ->where('stage', $stage)
            ->count();

        return [
            'text' => 'Total de negocios em ' . $stage . ': ' . $count,
            'items' => [],
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir lista', 'url' => '/deals'],
            ],
        ];
    }

    private function dealListByStage(array $params, int $tenantId): array
    {
        $stage = $this->normalizeStage($params['stage'] ?? null);
        if (!$stage) {
            return [
                'text' => 'Indica a etapa para listar.',
                'items' => [],
                'actions' => [],
            ];
        }

        $deals = Deal::where('tenant_id', $tenantId)
            ->where('stage', $stage)
            ->orderByDesc('value')
            ->limit(8)
            ->get(['id', 'title', 'value']);

        $items = $deals->map(fn($d) => [
            'label' => $d->title,
            'value' => number_format($d->value, 2, ',', '.') . ' EUR',
            'url' => '/deals/' . $d->id,
        ])->toArray();

        $actions = [
            ['type' => 'open', 'label' => 'Abrir todos', 'url' => '/deals'],
        ];
        if ($deals->first()) {
            $actions[] = [
                'type' => 'create_activity',
                'label' => 'Criar atividade (1o negocio)',
                'deal_id' => $deals->first()->id,
                'title' => 'Follow up: ' . $deals->first()->title,
            ];
            $actions[] = [
                'type' => 'add_note',
                'label' => 'Adicionar nota (1o negocio)',
                'deal_id' => $deals->first()->id,
            ];
        }

        return [
            'text' => 'Negocios em ' . $stage . ':',
            'items' => $items,
            'actions' => $actions,
        ];
    }

    private function personPhone(array $params, int $tenantId): array
    {
        $name = trim((string)($params['name'] ?? ''));
        if (!$name) {
            return [
                'text' => 'Indica o nome da pessoa.',
                'items' => [],
                'actions' => [],
            ];
        }

        $person = Person::where('tenant_id', $tenantId)
            ->where('name', 'like', '%' . $name . '%')
            ->first();

        if (!$person) {
            return [
                'text' => 'Nao encontrei pessoa com esse nome.',
                'items' => [],
                'actions' => [],
            ];
        }

        return [
            'text' => 'Telefone de ' . $person->name . ': ' . ($person->phone ?: 'Nao definido'),
            'items' => [
                ['label' => $person->name, 'value' => $person->phone ?: '-', 'url' => '/people/' . $person->id],
            ],
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir pessoa', 'url' => '/people/' . $person->id],
            ],
        ];
    }

    private function personEmail(array $params, int $tenantId): array
    {
        $name = trim((string)($params['name'] ?? ''));
        if (!$name) {
            return [
                'text' => 'Indica o nome da pessoa.',
                'items' => [],
                'actions' => [],
            ];
        }

        $person = Person::where('tenant_id', $tenantId)
            ->where('name', 'like', '%' . $name . '%')
            ->first();

        if (!$person) {
            return [
                'text' => 'Nao encontrei pessoa com esse nome.',
                'items' => [],
                'actions' => [],
            ];
        }

        return [
            'text' => 'Email de ' . $person->name . ': ' . ($person->email ?: 'Nao definido'),
            'items' => [
                ['label' => $person->name, 'value' => $person->email ?: '-', 'url' => '/people/' . $person->id],
            ],
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir pessoa', 'url' => '/people/' . $person->id],
            ],
        ];
    }

    private function dealOwner(array $params, int $tenantId): array
    {
        $title = trim((string)($params['title'] ?? ''));
        if (!$title) {
            return [
                'text' => 'Indica o nome do negocio.',
                'items' => [],
                'actions' => [],
            ];
        }

        $deal = Deal::where('tenant_id', $tenantId)
            ->where('title', 'like', '%' . $title . '%')
            ->with('owner')
            ->first();

        if (!$deal) {
            return [
                'text' => 'Nao encontrei negocio com esse nome.',
                'items' => [],
                'actions' => [],
            ];
        }

        return [
            'text' => 'Responsavel por ' . $deal->title . ': ' . ($deal->owner?->name ?? 'Nao definido'),
            'items' => [
                ['label' => $deal->title, 'value' => $deal->owner?->name ?? '-', 'url' => '/deals/' . $deal->id],
            ],
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir negocio', 'url' => '/deals/' . $deal->id],
                ['type' => 'create_activity', 'label' => 'Criar atividade', 'deal_id' => $deal->id, 'title' => 'Follow up: ' . $deal->title],
                ['type' => 'add_note', 'label' => 'Adicionar nota', 'deal_id' => $deal->id],
            ],
        ];
    }

    private function productList(int $tenantId): array
    {
        $products = \App\Models\Product::where('tenant_id', $tenantId)
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name', 'price']);

        if ($products->isEmpty()) {
            return [
                'text' => 'Nao encontrei produtos cadastrados.',
                'items' => [],
                'actions' => [
                    ['type' => 'open', 'label' => 'Abrir produtos', 'url' => '/products'],
                ],
            ];
        }

        $items = $products->map(fn($p) => [
            'label' => $p->name,
            'value' => 'EUR ' . number_format($p->price ?? 0, 2, ',', '.'),
            'url' => '/products/' . $p->id,
        ])->toArray();

        return [
            'text' => 'Lista de produtos (top 10):',
            'items' => $items,
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir produtos', 'url' => '/products'],
            ],
        ];
    }

    private function entityVat(array $params, int $tenantId): array
    {
        $name = trim((string)($params['name'] ?? ''));
        if (!$name) {
            return [
                'text' => 'Indica o nome da entidade/empresa.',
                'items' => [],
                'actions' => [],
            ];
        }

        $entity = \App\Models\Entity::where('tenant_id', $tenantId)
            ->where('name', 'like', '%' . $name . '%')
            ->first();

        if (!$entity) {
            return [
                'text' => 'Nao encontrei entidade com esse nome.',
                'items' => [],
                'actions' => [],
            ];
        }

        return [
            'text' => 'VAT de ' . $entity->name . ': ' . ($entity->vat ?: 'Nao definido'),
            'items' => [
                ['label' => $entity->name, 'value' => $entity->vat ?: '-', 'url' => '/entities/' . $entity->id],
            ],
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir entidade', 'url' => '/entities/' . $entity->id],
            ],
        ];
    }

    private function dealsByOwner(array $params, int $tenantId): array
    {
        $name = trim((string)($params['name'] ?? ''));
        if (!$name) {
            return [
                'text' => 'Indica o nome do responsavel.',
                'items' => [],
                'actions' => [],
            ];
        }

        $owner = \App\Models\User::where('tenant_id', $tenantId)
            ->where('name', 'like', '%' . $name . '%')
            ->first();

        if (!$owner) {
            return [
                'text' => 'Nao encontrei utilizador com esse nome.',
                'items' => [],
                'actions' => [],
            ];
        }

        $deals = \App\Models\Deal::where('tenant_id', $tenantId)
            ->where('owner_id', $owner->id)
            ->orderByDesc('value')
            ->limit(8)
            ->get(['id', 'title', 'value']);

        $items = $deals->map(fn($d) => [
            'label' => $d->title,
            'value' => number_format($d->value, 2, ',', '.') . ' EUR',
            'url' => '/deals/' . $d->id,
        ])->toArray();

        return [
            'text' => 'Negocios do responsavel ' . $owner->name . ':',
            'items' => $items,
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir negocios', 'url' => '/deals'],
            ],
        ];
    }

    private function topDeals(int $tenantId): array
    {
        $deals = \App\Models\Deal::where('tenant_id', $tenantId)
            ->orderByDesc('value')
            ->limit(5)
            ->get(['id', 'title', 'value']);

        if ($deals->isEmpty()) {
            return [
                'text' => 'Nao encontrei negocios.',
                'items' => [],
                'actions' => [],
            ];
        }

        $items = $deals->map(fn($d) => [
            'label' => $d->title,
            'value' => number_format($d->value, 2, ',', '.') . ' EUR',
            'url' => '/deals/' . $d->id,
        ])->toArray();

        return [
            'text' => 'Top 5 negocios por valor:',
            'items' => $items,
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir negocios', 'url' => '/deals'],
            ],
        ];
    }

    private function nextActivityForDeal(array $params, int $tenantId): array
    {
        $title = trim((string)($params['title'] ?? ''));
        if (!$title) {
            return [
                'text' => 'Indica o nome do negocio.',
                'items' => [],
                'actions' => [],
            ];
        }

        $deal = \App\Models\Deal::where('tenant_id', $tenantId)
            ->where('title', 'like', '%' . $title . '%')
            ->first();

        if (!$deal) {
            return [
                'text' => 'Nao encontrei negocio com esse nome.',
                'items' => [],
                'actions' => [],
            ];
        }

        $event = \App\Models\CalendarEvent::where('eventable_type', \App\Models\Deal::class)
            ->where('eventable_id', $deal->id)
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->first();

        if (!$event) {
            return [
                'text' => 'Nao ha atividades futuras para ' . $deal->title . '.',
                'items' => [],
                'actions' => [
                    ['type' => 'create_activity', 'label' => 'Criar atividade', 'deal_id' => $deal->id, 'title' => 'Follow up: ' . $deal->title],
                ],
            ];
        }

        return [
            'text' => 'Proxima atividade de ' . $deal->title . ': ' . $event->title . ' em ' . $event->start_at->toDateTimeString(),
            'items' => [
                ['label' => $event->title, 'value' => $event->start_at->toDateTimeString(), 'url' => '/calendar'],
            ],
            'actions' => [
                ['type' => 'open', 'label' => 'Abrir negocio', 'url' => '/deals/' . $deal->id],
            ],
        ];
    }

    private function agentSuggestions(int $tenantId, int $userId): array
    {
        $suggestions = \App\Models\AiSuggestion::where('tenant_id', $tenantId)
            ->where('user_id', $userId)
            ->whereIn('status', ['new', 'snoozed'])
            ->orderByDesc('score')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        if ($suggestions->isEmpty()) {
            return [
                'text' => 'Nao ha sugestoes no momento.',
                'items' => [],
                'actions' => [],
            ];
        }

        $items = [];
        $actions = [];
        foreach ($suggestions as $s) {
            $items[] = [
                'label' => $s->title,
                'value' => $s->reason ?: 'Sugestao do agente',
                'url' => $s->deal_id ? '/deals/' . $s->deal_id : null,
            ];
            $actions[] = [
                'type' => 'accept_suggestion',
                'label' => 'Aceitar: ' . $s->title,
                'suggestion_id' => $s->id,
                'deal_id' => $s->deal_id,
            ];
            $actions[] = [
                'type' => 'snooze_suggestion',
                'label' => 'Adiar',
                'suggestion_id' => $s->id,
            ];
            $actions[] = [
                'type' => 'archive_suggestion',
                'label' => 'Arquivar',
                'suggestion_id' => $s->id,
            ];
        }

        return [
            'text' => 'Sugestoes do agente:',
            'items' => $items,
            'actions' => $actions,
        ];
    }
}
