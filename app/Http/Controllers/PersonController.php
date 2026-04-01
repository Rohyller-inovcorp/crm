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
        return PersonResource::collection(
            $this->service->list(request()->all())
        );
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


    public function show(Person $person)
    {
        $this->authorize('view', $person);
        return new PersonResource($person->load('entity'));
    }

    public function update(UpdatePersonRequest $request, Person $person)
    {
        $this->authorize('update', $person);

        // Capturar valores antigos antes da atualização
        $oldValues = $person->getOriginal();

        // Atualizar via service
        $person = $this->service->update($person, $request->validated());

        // Capturar apenas os campos que realmente mudaram
        $changes = $person->getChanges();

        // Registrar log somente se houve mudanças
        if (!empty($changes)) {
            app(ActivityLogService::class)->record(
                $person,
                'updated',
                "Pessoa atualizada",
                $changes
            );
        }

        return new PersonResource($person);
    }


    public function destroy(Person $person)
    {
        $this->authorize('delete', $person);
        $this->service->delete($person);
        return response()->noContent();
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(array $data)
    {
        $person = Person::create($data);

        app(\App\Services\ActivityLogService::class)->record(
            $person,
            'created',
            "Pessoa criada: {$person->name}"
        );

        return $person;
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
}
