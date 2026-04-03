<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;
use App\Http\Resources\PersonResource;
use App\Http\Requests\StorePersonRequest;
use App\Http\Requests\UpdatePersonRequest;
use App\Services\PersonService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\ActivityLogService;

class PersonController extends Controller
{

    use AuthorizesRequests;

    public function __construct(private PersonService $service) {}

    public function index()
    {
        return inertia('People/Index', [
            'people' => PersonResource::collection(
                $this->service->list(request()->all())
            )
        ]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'entity_id' => 'required|exists:entities,id',
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email',
            'phone'     => 'nullable|string',
            'position'  => 'nullable|string',
            'notes'     => 'nullable|string',
        ]);

        $person = Person::create($data);

        // 🔥 Registrar log
        app(\App\Services\ActivityLogService::class)->record(
            $person,
            'created',
            "Pessoa criada: {$person->name}"
        );

        return redirect()->route('people.index');
    }
    public function create()
    {
        return inertia('People/Create', [
            'entities' => \App\Models\Entity::orderBy('name')->get()
        ]);
    }

    public function edit(Person $person)
    {
        $this->authorize('view', $person);

        return inertia('People/Edit', [
            'person'   => new PersonResource($person->load('entity')),
            'entities' => \App\Models\Entity::orderBy('name')->get()
        ]);
    }

    public function update(UpdatePersonRequest $request, Person $person)
    {
        $this->authorize('update', $person);

        $this->service->update($person, $request->validated());
        return redirect()->route('people.index'); // ← redirigir en vez de JSON
    }

    public function show(Person $person)
    {
        return inertia('People/Show', [
            'person' => $person,
            'deals' => $person->deals()
                ->with('owner', 'entity')
                ->orderBy('created_at', 'desc')
                ->get(),
            'events' => $person->calendarEvents()
                ->orderBy('start_at', 'desc')
                ->get(),
        ]);
    }



    public function destroy(Person $person)
    {
        $this->authorize('delete', $person);
        $this->service->delete($person);
        return response()->noContent();
    }
}
