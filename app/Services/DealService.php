<?php

namespace App\Services;

use App\Models\Deal;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\DealResource;
class DealService
{
    public function list(array $filters = [])
    {
        return Deal::query()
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

    public function create(array $data): Deal
    {
        // owner_id sempre é o user autenticado
        $data['owner_id'] = Auth::user()->id;

        // probability automática se não vier
        if (!isset($data['probability'])) {
            $data['probability'] = $this->defaultProbability($data['stage']);
        }

        return Deal::create($data);
    }

    public function update(Deal $deal, array $data): Deal
    {
        if (isset($data['stage']) && !isset($data['probability'])) {
            $data['probability'] = $this->defaultProbability($data['stage']);
        }

        $deal->update($data);
        return $deal;
    }

    public function delete(Deal $deal): void
    {
        $deal->delete();
    }

    private function defaultProbability(string $stage): int
    {
        return match ($stage) {
            'Lead'        => 10,
            'Proposta'    => 40,
            'Negociação'  => 70,
            'Ganho'       => 100,
            'Perdido'     => 0,
            default       => 0,
        };
    }
    public function kanban(array $filters = [])
{
    $query = Deal::query()
        ->with(['entity', 'person', 'owner'])
        ->when($filters['entity_id'] ?? null, fn($q, $id) => $q->where('entity_id', $id))
        ->when($filters['owner_id'] ?? null, fn($q, $id) => $q->where('owner_id', $id));

    $stages = ['Lead', 'Proposta', 'Negociação', 'Ganho', 'Perdido'];

    $result = [];

    foreach ($stages as $stage) {
        $result[] = [
            'stage' => $stage,
            'deals' => DealResource::collection(
                (clone $query)->where('stage', $stage)->orderBy('created_at')->get()
            ),
        ];
    }

    return $result;
}


}
