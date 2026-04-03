<?php

namespace App\Services;

use App\Models\Person;
use Illuminate\Support\Collection;
class PersonService
{
    public function list(array $filters = [])
    {
        return Person::query()
            ->with('entity')
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            })
            ->when($filters['entity_id'] ?? null, fn($q, $id) => $q->where('entity_id', $id))
            ->orderBy('name')
            ->paginate(20);
    }

    public function create(array $data): Person
    {
        return Person::create($data);
    }

    public function update(Person $person, array $data): Person
    {
        $person->update($data);
        return $person;
    }

    public function delete(Person $person): void
    {
        $person->delete();
    }
    public function findDuplicates(): Collection
    {
        return Person::select('id', 'name', 'email', 'phone')
            ->get()
            ->groupBy(function ($person) {
                return strtolower(trim($person->email))
                    ?: strtolower(trim($person->phone))
                    ?: strtolower(trim($person->name));
            })
            ->filter(fn ($group) => $group->count() > 1);
    }
}
