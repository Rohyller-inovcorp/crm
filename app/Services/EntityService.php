<?php

namespace App\Services;

use App\Models\Entity;
use Illuminate\Support\Facades\Auth;
class EntityService
{
    public function list(array $filters = [])
    {
        return Entity::query()
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('vat', 'like', "%$search%");
            })
            ->when($filters['status'] ?? null, fn($q, $status) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate(20);
    }

    public function create(array $data)
    {
        $data['tenant_id'] = Auth::user()->tenant_id;

        return Entity::create($data);
    }


    public function update(Entity $entity, array $data): Entity
    {
        $entity->update($data);
        return $entity;
    }

    public function delete(Entity $entity): void
    {
        $entity->delete();
    }
}
