<?php

namespace App\Services;

use App\Models\Deal;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\DealResource;

class DealService
{
    /**
     * Lista paginada com filtros
     */
    public function list(array $filters = [])
    {
        return Deal::query()
            ->where('tenant_id', Auth::user()->tenant_id)
            ->with(['entity', 'person', 'owner'])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where('title', 'like', "%$search%");
            })
            ->when($filters['stage'] ?? null, fn($q, $stage) => $q->where('stage', $stage))
            ->when($filters['entity_id'] ?? null, fn($q, $id) => $q->where('entity_id', $id))
            ->when($filters['owner_id'] ?? null, fn($q, $id) => $q->where('owner_id', $id))
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }

    /**
     * Criação de negócio
     */
    public function create(array $data): Deal
    {
        $data['tenant_id'] = Auth::user()->tenant_id;
        $data['owner_id']  = Auth::id();

        // probabilidade automática se não vier
        if (!isset($data['probability'])) {
            $data['probability'] = $this->defaultProbability($data['stage']);
        }

        return Deal::create($data);
    }

    /**
     * Atualização de negócio
     */
    public function update(Deal $deal, array $data): Deal
    {
        // probabilidade automática ao mudar de etapa
        if (isset($data['stage']) && !isset($data['probability'])) {
            $data['probability'] = $this->defaultProbability($data['stage']);
        }

        $deal->update($data);

        return $deal;
    }

    /**
     * Remoção de negócio
     */
    public function delete(Deal $deal): void
    {
        $deal->delete();
    }

    /**
     * Probabilidade padrão por etapa
     */
    private function defaultProbability(string $stage): int
    {
        return match ($stage) {
            'lead'        => 10,
            'proposta'    => 40,
            'negociacao'  => 70,
            'follow_up'   => 50,
            'ganho'       => 100,
            'perdido'     => 0,
            default       => 0,
        };
    }

    /**
     * Dados para o Kanban
     */
    public function kanban(array $filters = [])
    {
        $query = Deal::query()
            ->where('tenant_id', Auth::user()->tenant_id)
            ->with(['entity', 'person', 'owner'])
            ->when($filters['entity_id'] ?? null, fn($q, $id) => $q->where('entity_id', $id))
            ->when($filters['owner_id']  ?? null, fn($q, $id) => $q->where('owner_id', $id))
            ->when($filters['min_value'] ?? null, fn($q, $v)  => $q->where('value', '>=', $v))
            ->when($filters['max_value'] ?? null, fn($q, $v)  => $q->where('value', '<=', $v))
            ->when($filters['date_from'] ?? null, fn($q, $d)  => $q->whereDate('expected_close_date', '>=', $d))
            ->when($filters['date_to']   ?? null, fn($q, $d)  => $q->whereDate('expected_close_date', '<=', $d));

        $stages = ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'];

        $result = [];
        foreach ($stages as $stage) {
            $result[$stage] = (clone $query)
    ->where('stage', $stage)
    ->orderBy('created_at')
    ->get()
    ->map(fn($deal) => (new DealResource($deal))->toArray(request()));
        }

        return $result;
    }
}
